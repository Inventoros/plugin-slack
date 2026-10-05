<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Tests\Feature;

use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inventoros\Plugins\Slack\Models\Channel;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Models\Delivery;
use Inventoros\Plugins\Slack\Models\Rule;
use Inventoros\Plugins\Slack\Notify\EventCatalog as E;
use Inventoros\Plugins\Slack\Support\Permissions;
use Inventoros\Plugins\Slack\Tests\Concerns\SlackWorld;
use Inventoros\Plugins\Slack\Tests\TestCase;

/**
 * Pages and write routes: permissions, secrets kept on the server, input
 * validation (webhook hosts only), and tenant isolation of every record.
 */
final class PagesAndSettingsTest extends TestCase
{
    use SlackWorld;

    public function test_pages_need_the_plugin_permissions(): void
    {
        foreach (['/p/slack', '/p/slack/rules', '/p/slack/log', '/p/slack/account'] as $uri) {
            $this->get($uri)->assertRedirect();
        }

        foreach (['/p/slack', '/p/slack/rules', '/p/slack/log'] as $uri) {
            $this->actingAs($this->member)->get($uri)->assertForbidden();
            $this->actingAs($this->admin)->get($uri)->assertOk();
        }

        $this->grantToMembers(Permissions::VIEW_LOG);
        $this->actingAs($this->member)->get('/p/slack/log')->assertOk();
        $this->actingAs($this->member)->get('/p/slack')->assertForbidden();

        $this->grantToMembers(Permissions::MANAGE);
        $this->actingAs($this->member)->get('/p/slack')->assertOk();
        $this->actingAs($this->member)->get('/p/slack/rules')->assertOk();
    }

    public function test_every_signed_in_user_can_open_their_own_account_page(): void
    {
        $this->actingAs($this->member)->get('/p/slack/account')->assertOk();
    }

    public function test_writes_need_slack_manage(): void
    {
        $channel = $this->webhookChannel();

        $this->actingAs($this->member)->post('/p/slack/actions/channels', ['name' => 'X', 'kind' => 'webhook', 'webhook_url' => self::WEBHOOK])->assertForbidden();
        $this->actingAs($this->member)->post("/p/slack/actions/channels/{$channel->id}/test")->assertForbidden();
        $this->actingAs($this->member)->delete("/p/slack/actions/channels/{$channel->id}")->assertForbidden();
        $this->actingAs($this->member)->post('/p/slack/actions/connections', ['name' => 'X', 'bot_token' => self::BOT_TOKEN])->assertForbidden();

        $this->grantToMembers(Permissions::VIEW_LOG);
        $this->actingAs($this->member)->post('/p/slack/actions/deliveries/resend-dead')->assertForbidden();

        $this->assertSame(1, Channel::count());
    }

    public function test_secrets_never_reach_the_browser(): void
    {
        $this->botChannel($this->botConnection());
        $this->webhookChannel();

        $html = $this->actingAs($this->admin)->get('/p/slack')->assertOk()->getContent();

        $this->assertStringNotContainsString(self::BOT_TOKEN, $html);
        $this->assertStringNotContainsString(self::SIGNING_SECRET, $html);
        $this->assertStringNotContainsString('abcdefghijklmnopqrstuvwx', $html, 'the webhook token part');
        $this->assertStringContainsString('xoxb-****mnop', $html);
        $this->assertStringContainsString('hooks.slack.com/services/T0001/B0001/****uvwx', str_replace('\/', '/', $html));

        foreach (['/p/slack/rules', '/p/slack/log', '/p/slack/account'] as $uri) {
            $page = $this->actingAs($this->admin)->get($uri)->getContent();
            $this->assertStringNotContainsString(self::BOT_TOKEN, $page);
            $this->assertStringNotContainsString(self::SIGNING_SECRET, $page);
        }

        $this->assertArrayNotHasKey('credentials', Connection::first()->toArray());
        $this->assertArrayNotHasKey('webhook_url', Channel::first()->toArray());
    }

    public function test_credentials_are_encrypted_at_rest(): void
    {
        $this->botChannel($this->botConnection());
        $this->webhookChannel();

        $this->assertStringNotContainsString(self::BOT_TOKEN, (string) DB::table('plg_slack_connections')->value('credentials'));
        $this->assertStringNotContainsString('hooks.slack.com', (string) DB::table('plg_slack_channels')->whereNotNull('webhook_url')->value('webhook_url'));
    }

    public function test_only_slack_webhook_urls_are_accepted(): void
    {
        foreach ([
            'http://hooks.slack.com/services/T1/B1/abc',
            'https://hooks.slack.com.evil.example/services/T1/B1/abc',
            'https://169.254.169.254/services/T1/B1/abc',
            'https://localhost/services/T1/B1/abc',
            'https://hooks.slack.com:8443/services/T1/B1/abc',
            'https://hooks.slack.com/api/other',
        ] as $url) {
            $this->actingAs($this->admin)
                ->post('/p/slack/actions/channels', ['name' => 'X', 'kind' => 'webhook', 'webhook_url' => $url])
                ->assertSessionHasErrors('webhook_url');
        }

        $this->actingAs($this->admin)
            ->post('/p/slack/actions/channels', ['name' => 'Ops', 'kind' => 'webhook', 'webhook_url' => self::WEBHOOK])
            ->assertSessionHasNoErrors();

        $this->assertSame(self::WEBHOOK, Channel::sole()->webhook_url);
    }

    public function test_saving_a_connection_checks_the_token_in_the_background(): void
    {
        $this->fakeSlackOk();

        $this->actingAs($this->admin)->post('/p/slack/actions/connections', [
            'name' => 'Acme', 'bot_token' => self::BOT_TOKEN, 'signing_secret' => self::SIGNING_SECRET, 'interactive' => true,
        ])->assertSessionHasNoErrors();

        $connection = Connection::sole();
        $this->assertSame(self::BOT_TOKEN, $connection->botToken());
        $this->assertSame('T0001', $connection->team_id);
        $this->assertSame('Acme Workspace', $connection->team_name);
        $this->assertNotNull($connection->verified_at);
        $this->assertTrue($connection->acceptsInteractions());
    }

    public function test_editing_a_connection_keeps_secrets_left_blank(): void
    {
        $this->fakeSlackOk();
        $connection = $this->botConnection();

        $this->actingAs($this->admin)->put("/p/slack/actions/connections/{$connection->id}", ['name' => 'Renamed', 'bot_token' => '', 'signing_secret' => '', 'interactive' => true])
            ->assertSessionHasNoErrors();

        $connection->refresh();
        $this->assertSame('Renamed', $connection->name);
        $this->assertSame(self::BOT_TOKEN, $connection->botToken());
        $this->assertSame(self::SIGNING_SECRET, $connection->signingSecret());
    }

    public function test_interactive_buttons_need_a_signing_secret(): void
    {
        $this->actingAs($this->admin)->post('/p/slack/actions/connections', ['name' => 'Acme', 'bot_token' => self::BOT_TOKEN, 'interactive' => true])
            ->assertSessionHasErrors('signing_secret');
    }

    public function test_a_test_message_is_sent_and_logged(): void
    {
        $this->fakeSlackOk();
        $channel = $this->webhookChannel();

        $this->actingAs($this->admin)->post("/p/slack/actions/channels/{$channel->id}/test")->assertSessionHas('success');

        $delivery = Delivery::sole();
        $this->assertSame(Delivery::KIND_TEST, $delivery->kind);
        $this->assertSame(Delivery::SENT, $delivery->status);
        $this->assertSame('Inventoros is connected', $this->slackPosts()[0]['text']);
    }

    public function test_rules_are_validated_and_saved(): void
    {
        $channel = $this->webhookChannel();
        $warehouse = Warehouse::create(['organization_id' => $this->organization->id, 'name' => 'Main', 'code' => 'MAIN']);

        $this->actingAs($this->admin)->post('/p/slack/actions/rules', [
            'name' => 'Big adjustments', 'channel_id' => $channel->id, 'events' => [E::STOCK_ADJUSTED],
            'filters' => ['warehouse_ids' => [$warehouse->id], 'min_quantity' => 50, 'min_value' => '250.00'],
            'quiet_start' => '22:00', 'quiet_end' => '07:00', 'timezone' => 'Europe/London', 'digest' => 'off',
        ])->assertSessionHasNoErrors();

        $rule = Rule::sole();
        $this->assertSame([E::STOCK_ADJUSTED], $rule->events);
        $this->assertSame([$warehouse->id], $rule->filters['warehouse_ids']);
        $this->assertSame(50, $rule->filters['min_quantity']);
        $this->assertSame('Europe/London', $rule->timezone);

        $this->actingAs($this->admin)->post('/p/slack/actions/rules', ['name' => 'Bad', 'channel_id' => $channel->id, 'events' => ['stock.exploded'], 'digest' => 'off'])
            ->assertSessionHasErrors('events.0');
        $this->actingAs($this->admin)->post('/p/slack/actions/rules', ['name' => 'Bad', 'channel_id' => $channel->id, 'events' => [E::STOCK_LOW], 'digest' => 'off', 'quiet_start' => '22:00'])
            ->assertSessionHasErrors('quiet_end');
    }

    public function test_another_organizations_records_are_invisible_and_untouchable(): void
    {
        $other = $this->makeOrganization('Globex');
        $theirChannel = $this->webhookChannel($other, ['name' => 'Globex secret channel']);
        $theirRule = $this->rule($theirChannel, [E::STOCK_LOW], ['name' => 'Globex rule']);
        $theirConnection = $this->botConnection($other, ['name' => 'Globex app']);
        $theirWarehouse = Warehouse::create(['organization_id' => $other->id, 'name' => 'Globex WH', 'code' => 'GWH']);
        $theirDelivery = Delivery::create([
            'organization_id' => $other->id, 'channel_id' => $theirChannel->id, 'kind' => 'test', 'status' => Delivery::DEAD, 'summary' => 'Globex delivery',
        ]);
        $mine = $this->webhookChannel();

        foreach (['/p/slack', '/p/slack/rules', '/p/slack/log'] as $uri) {
            $page = $this->actingAs($this->admin)->get($uri)->getContent();
            foreach (['Globex secret channel', 'Globex rule', 'Globex app', 'Globex delivery', 'Globex WH'] as $name) {
                $this->assertStringNotContainsString($name, $page);
            }
        }

        $this->actingAs($this->admin)->put("/p/slack/actions/channels/{$theirChannel->id}", ['name' => 'Mine', 'kind' => 'webhook'])->assertNotFound();
        $this->actingAs($this->admin)->delete("/p/slack/actions/rules/{$theirRule->id}")->assertNotFound();
        $this->actingAs($this->admin)->delete("/p/slack/actions/connections/{$theirConnection->id}")->assertNotFound();
        $this->actingAs($this->admin)->post("/p/slack/actions/channels/{$theirChannel->id}/test")->assertNotFound();
        $this->actingAs($this->admin)->post("/p/slack/actions/deliveries/{$theirDelivery->id}/resend")->assertNotFound();

        // A rule cannot point at their channel or filter on their warehouse.
        $this->actingAs($this->admin)->post('/p/slack/actions/rules', ['name' => 'X', 'channel_id' => $theirChannel->id, 'events' => [E::STOCK_LOW], 'digest' => 'off'])
            ->assertSessionHasErrors('channel_id');
        $this->actingAs($this->admin)->post('/p/slack/actions/rules', [
            'name' => 'X', 'channel_id' => $mine->id, 'events' => [E::STOCK_WAREHOUSE_LOW], 'digest' => 'off', 'filters' => ['warehouse_ids' => [$theirWarehouse->id]],
        ])->assertSessionHasErrors('filters.warehouse_ids');
        // A bot channel cannot use their connection.
        $this->actingAs($this->admin)->post('/p/slack/actions/channels', ['name' => 'X', 'kind' => 'bot', 'connection_id' => $theirConnection->id, 'slack_channel' => 'C1'])
            ->assertSessionHasErrors('connection_id');

        $this->assertSame('Globex secret channel', $theirChannel->fresh()->name);
        $this->assertNotNull($theirRule->fresh());
        $this->assertSame(Delivery::DEAD, $theirDelivery->fresh()->status);
        Http::assertNothingSent();
    }

    public function test_resending_failed_deliveries_from_the_log(): void
    {
        $this->fakeSlackOk();
        $channel = $this->webhookChannel();
        $dead = collect(range(1, 3))->map(fn () => Delivery::create([
            'organization_id' => $this->organization->id, 'channel_id' => $channel->id, 'kind' => 'test', 'status' => Delivery::DEAD, 'attempts' => 6,
        ]));

        $this->actingAs($this->admin)->post("/p/slack/actions/deliveries/{$dead[0]->id}/resend")->assertSessionHas('success');
        $this->assertSame(Delivery::SENT, $dead[0]->fresh()->status);

        $this->actingAs($this->admin)->post("/p/slack/actions/deliveries/{$dead[0]->id}/resend")->assertSessionHas('error');

        $this->actingAs($this->admin)->post('/p/slack/actions/deliveries/resend-dead')->assertSessionHas('success');
        $this->assertSame(0, Delivery::where('status', Delivery::DEAD)->count());
        $this->assertCount(3, $this->slackPosts());
    }
}
