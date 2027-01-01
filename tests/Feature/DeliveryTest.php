<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Inventoros\Plugins\Slack\Models\Channel;
use Inventoros\Plugins\Slack\Models\Delivery;
use Inventoros\Plugins\Slack\Models\Rule;
use Inventoros\Plugins\Slack\Notify\Backoff;
use Inventoros\Plugins\Slack\Notify\Event;
use Inventoros\Plugins\Slack\Notify\EventCatalog as E;
use Inventoros\Plugins\Slack\Notify\Flusher;
use Inventoros\Plugins\Slack\Notify\Router;
use Inventoros\Plugins\Slack\Notify\Sender;
use Inventoros\Plugins\Slack\Tests\Concerns\SlackWorld;
use Inventoros\Plugins\Slack\Tests\TestCase;

/**
 * Retries with backoff, Retry-After on 429, permanent failures, the dead
 * letter and resending, the per-channel rate limit, and that a delivery is
 * claimed by one sender only.
 */
final class DeliveryTest extends TestCase
{
    use SlackWorld;

    private function pendingDelivery(?Channel $channel = null): Delivery
    {
        $channel ??= $this->webhookChannel();
        if (! $channel->rules()->exists()) {
            $this->rule($channel, [E::STOCK_LOW]);
        }

        $event = new Event(E::STOCK_LOW, $this->organization->id, 'k:'.bin2hex(random_bytes(4)), 'Low stock: Bolt', '5 on hand', null, [], [], CarbonImmutable::now());
        [$id] = app(Router::class)->route($event);

        return Delivery::findOrFail($id);
    }

    private function send(Delivery $delivery): ?int
    {
        return app(Sender::class)->send($delivery->id);
    }

    public function test_a_server_error_is_retried_with_exponential_backoff(): void
    {
        Http::fake(['hooks.slack.com/*' => Http::response('oops', 503)]);
        $delivery = $this->pendingDelivery();

        $this->assertSame(30, $this->send($delivery));
        $delivery->refresh();
        $this->assertSame(Delivery::RETRYING, $delivery->status);
        $this->assertSame(1, $delivery->attempts);
        $this->assertSame(503, $delivery->last_status_code);
        $this->assertEqualsWithDelta(now()->addSeconds(30)->timestamp, $delivery->next_attempt_at->timestamp, 2);

        $this->assertSame(120, $this->send($delivery));
        $this->assertSame(480, $this->send($delivery));
        $this->assertSame(1, $delivery->channel->fresh()->consecutive_failures > 0 ? 1 : 0);
    }

    public function test_a_retry_after_given_as_a_date_is_honoured(): void
    {
        $this->freezeTime();
        Http::fake(['hooks.slack.com/*' => Http::response('', 429, ['Retry-After' => now()->addSeconds(90)->toRfc7231String()])]);

        $this->assertSame(90, $this->send($this->pendingDelivery()));
    }

    public function test_a_fractional_delay_is_rounded_up(): void
    {
        Http::fake(['hooks.slack.com/*' => Http::response('', 429, ['Retry-After' => '2.8'])]);

        $this->assertSame(3, $this->send($this->pendingDelivery()));
    }

    public function test_a_429_waits_exactly_as_long_as_slack_asks(): void
    {
        Http::fake(['hooks.slack.com/*' => Http::response('rate_limited', 429, ['Retry-After' => '17'])]);
        $delivery = $this->pendingDelivery();

        $this->assertSame(17, $this->send($delivery));
        $this->assertSame(Delivery::RETRYING, $delivery->fresh()->status);
        $this->assertSame(429, $delivery->fresh()->last_status_code);
    }

    public function test_bot_api_rate_limits_and_retryable_errors_are_retried(): void
    {
        Http::fake(['slack.com/api/chat.postMessage' => Http::sequence()
            ->push(['ok' => false, 'error' => 'ratelimited'], 429, ['Retry-After' => '5'])
            ->push(['ok' => false, 'error' => 'internal_error'], 200)
            ->push(['ok' => true], 200)]);
        $delivery = $this->pendingDelivery($this->botChannel($this->botConnection()));

        $this->assertSame(5, $this->send($delivery));
        $this->assertSame(Backoff::delay(2), $this->send($delivery));
        $this->assertNull($this->send($delivery));
        $this->assertSame(Delivery::SENT, $delivery->fresh()->status);
        $this->assertSame(3, $delivery->fresh()->attempts);

        Http::assertSent(fn (Request $r) => $r->hasHeader('Authorization', 'Bearer '.self::BOT_TOKEN) && $r['channel'] === 'C0APPROVE');
    }

    public function test_a_permanent_failure_goes_straight_to_the_dead_letter(): void
    {
        Http::fake(['hooks.slack.com/*' => Http::response('no_service', 404)]);
        $delivery = $this->pendingDelivery();

        $this->assertNull($this->send($delivery));

        $delivery->refresh();
        $this->assertSame(Delivery::DEAD, $delivery->status);
        $this->assertSame(1, $delivery->attempts);
        $this->assertSame('no_service', $delivery->last_error);
    }

    public function test_an_invalid_bot_token_is_permanent(): void
    {
        Http::fake(['slack.com/api/chat.postMessage' => Http::response(['ok' => false, 'error' => 'invalid_auth'])]);
        $delivery = $this->pendingDelivery($this->botChannel($this->botConnection()));

        $this->send($delivery);

        $this->assertSame(Delivery::DEAD, $delivery->fresh()->status);
        $this->assertSame('invalid_auth', $delivery->fresh()->last_error);
    }

    public function test_after_the_last_attempt_a_delivery_is_dead_and_can_be_resent(): void
    {
        Http::fake(['hooks.slack.com/*' => Http::sequence()
            ->push('', 500)->push('', 500)->push('', 500)->push('', 500)->push('', 500)->push('', 500)
            ->push('ok', 200)]);
        $delivery = $this->pendingDelivery();

        for ($i = 1; $i < Backoff::MAX_ATTEMPTS; $i++) {
            $this->assertNotNull($this->send($delivery));
        }
        $this->assertNull($this->send($delivery));
        $this->assertSame(Delivery::DEAD, $delivery->fresh()->status);
        $this->assertSame(Backoff::MAX_ATTEMPTS, $delivery->fresh()->attempts);

        $this->assertTrue(Sender::resend($delivery->fresh()));
        $this->assertSame(Delivery::PENDING, $delivery->fresh()->status);
        $this->assertSame(0, $delivery->fresh()->attempts);

        $this->assertNull($this->send($delivery));
        $this->assertSame(Delivery::SENT, $delivery->fresh()->status);
    }

    public function test_only_dead_deliveries_can_be_resent_and_a_sent_one_is_never_sent_again(): void
    {
        $this->fakeSlackOk();
        $delivery = $this->pendingDelivery();
        $this->send($delivery);

        $this->assertFalse(Sender::resend($delivery->fresh()));
        $this->assertNull($this->send($delivery));
        $this->assertCount(1, $this->slackPosts());
    }

    public function test_the_channel_rate_limit_defers_without_spending_an_attempt(): void
    {
        $this->fakeSlackOk();
        $channel = $this->webhookChannel(attributes: ['rate_per_minute' => 2]);
        $deliveries = [$this->pendingDelivery($channel), $this->pendingDelivery($channel), $this->pendingDelivery($channel)];

        $this->assertNull($this->send($deliveries[0]));
        $this->assertNull($this->send($deliveries[1]));
        $wait = $this->send($deliveries[2]);

        $this->assertNotNull($wait);
        $this->assertGreaterThan(0, $wait);
        $this->assertSame(Delivery::RETRYING, $deliveries[2]->fresh()->status);
        $this->assertSame(0, $deliveries[2]->fresh()->attempts);
        $this->assertCount(2, $this->slackPosts());

        RateLimiter::clear('plg:slack:rate:'.$channel->id);
        $this->assertNull($this->send($deliveries[2]));
        $this->assertCount(3, $this->slackPosts());
    }

    public function test_the_scheduler_safety_net_requeues_due_retries_and_stalled_sends(): void
    {
        Http::fake(['hooks.slack.com/*' => Http::response('', 500)]);
        $retrying = $this->pendingDelivery();
        $this->send($retrying);
        $stalled = $this->pendingDelivery();
        Delivery::whereKey($stalled->id)->update(['status' => Delivery::SENDING, 'updated_at' => now()->subMinutes(20)]);

        $later = CarbonImmutable::now()->addMinutes(5);
        $first = app(Flusher::class)->flush($later);
        $this->assertContains($retrying->id, $first);
        $this->assertSame(Delivery::RETRYING, $stalled->fresh()->status);

        $second = app(Flusher::class)->flush($later->addMinutes(2));
        $this->assertContains($stalled->id, $second);
    }

    public function test_a_disabled_channel_kills_its_queued_deliveries(): void
    {
        $this->fakeSlackOk();
        $delivery = $this->pendingDelivery();
        Channel::whereKey($delivery->channel_id)->update(['is_active' => false]);

        $this->send($delivery);

        $this->assertSame(Delivery::DEAD, $delivery->fresh()->status);
        Http::assertNothingSent();
    }

    public function test_deleting_a_rule_keeps_its_log_rows(): void
    {
        $this->fakeSlackOk();
        $delivery = $this->pendingDelivery();
        $this->send($delivery);

        Rule::query()->delete();

        $this->assertNull($delivery->fresh()->rule_id);
        $this->assertSame(Delivery::SENT, $delivery->fresh()->status);
    }
}
