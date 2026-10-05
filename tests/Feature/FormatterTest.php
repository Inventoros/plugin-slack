<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Tests\Feature;

use Carbon\CarbonImmutable;
use Inventoros\Plugins\Slack\Notify\Event;
use Inventoros\Plugins\Slack\Notify\EventCatalog as E;
use Inventoros\Plugins\Slack\Notify\MessageContext;
use Inventoros\Plugins\Slack\Slack\BlockKitFormatter;
use Inventoros\Plugins\Slack\Tests\TestCase;

/**
 * The Block Kit output, compared against snapshots in tests/Fixtures, and
 * the escaping that keeps user-entered text from becoming Slack markup.
 */
final class FormatterTest extends TestCase
{
    private function formatter(): BlockKitFormatter
    {
        return app(BlockKitFormatter::class);
    }

    private function context(bool $interactive = false): MessageContext
    {
        return new MessageContext('Acme Hardware', 'https://inventory.example.com', $interactive, 'hourly', 'https://inventory.example.com/slack/log');
    }

    private function lowStock(): Event
    {
        return new Event(
            type: E::STOCK_LOW,
            organizationId: 1,
            dedupeKey: 'stock.low:product:12:4:1',
            title: 'Low stock: Hex bolt M8',
            summary: '4 on hand (minimum 10).',
            url: 'https://inventory.example.com/products/12',
            fields: ['sku' => 'HB-M8', 'on_hand' => '4', 'minimum' => '10', 'category' => 'Fasteners'],
            facts: ['category_id' => 3, 'quantity' => 4],
            occurredAt: CarbonImmutable::parse('2026-10-05 12:34:56', 'UTC'),
        );
    }

    private function approval(): Event
    {
        return new Event(
            type: E::APPROVAL_REQUESTED,
            organizationId: 1,
            dedupeKey: 'approval.requested:purchase_order:7:2026-10-05T12:00:00+00:00',
            title: 'Approval needed: purchase order PO-1007',
            summary: 'Bolt Supply, USD 5,000.00',
            url: 'https://inventory.example.com/purchase-orders/7',
            fields: ['requested_by' => 'Rae Requester', 'amount' => '5,000.00', 'reference' => 'PO-1007'],
            facts: ['value' => 5000.0],
            occurredAt: CarbonImmutable::parse('2026-10-05 12:00:00', 'UTC'),
            approval: ['type' => 'purchase_order', 'id' => 7],
        );
    }

    private function assertSnapshot(string $name, array $message): void
    {
        $file = dirname(__DIR__).'/Fixtures/snapshots/'.$name.'.json';
        $json = json_encode($message, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)."\n";

        if (! is_file($file) || getenv('SLACK_UPDATE_SNAPSHOTS') === '1') {
            @mkdir(dirname($file), 0777, true);
            file_put_contents($file, $json);
            $this->markTestIncomplete("Snapshot {$name} written; run again.");
        }

        $this->assertSame(file_get_contents($file), $json, "Block Kit output changed for {$name}. Review, then run with SLACK_UPDATE_SNAPSHOTS=1.");
    }

    public function test_low_stock_message_snapshot(): void
    {
        $this->assertSnapshot('low-stock', $this->formatter()->event($this->lowStock(), $this->context()));
    }

    public function test_approval_request_with_buttons_snapshot(): void
    {
        $this->assertSnapshot('approval-interactive', $this->formatter()->event($this->approval(), $this->context(true)));
    }

    public function test_digest_snapshot(): void
    {
        $this->assertSnapshot('digest', $this->formatter()->digest([$this->lowStock(), $this->approval()], $this->context()));
    }

    public function test_approval_buttons_need_an_interactive_connection(): void
    {
        $plain = json_encode($this->formatter()->event($this->approval(), $this->context(false)));

        $this->assertStringNotContainsString(BlockKitFormatter::APPROVE, $plain);
        $this->assertStringContainsString('inventoros_open', $plain);
    }

    public function test_user_text_cannot_mention_link_or_break_markup(): void
    {
        $event = new Event(
            E::STOCK_LOW, 1, 'k', 'Low stock: <!channel> & <https://evil.example|click>', 'Note: <@U123> *bold*',
            'https://inventory.example.com/products/1',
            ['category' => '<!here>'], [], CarbonImmutable::now(),
        );

        $message = $this->formatter()->event($event, $this->context());

        // Slack parses markup only in mrkdwn text (and the fallback text);
        // plain_text, used for the header, is shown literally.
        $mrkdwn = [$message['text']];
        array_walk_recursive($message['blocks'], function ($value, $key) use (&$mrkdwn): void {
            if ($key === 'text' && is_string($value)) {
                $mrkdwn[] = $value;
            }
        });
        $markup = implode("\n", array_filter($mrkdwn, fn ($text) => ! str_starts_with($text, ':warning:')));

        $this->assertSame('plain_text', $message['blocks'][0]['text']['type']);
        foreach (['<!channel>', '<!here>', '<@U123>', '<https://evil.example'] as $danger) {
            $this->assertStringNotContainsString($danger, $markup);
        }
        $this->assertStringContainsString('&lt;!channel&gt; &amp; &lt;https://evil.example|click&gt;', $message['text']);
    }

    public function test_long_digests_are_cut_with_a_pointer_to_the_log(): void
    {
        $events = array_fill(0, 45, $this->lowStock());

        $message = $this->formatter()->digest($events, $this->context());

        $this->assertLessThanOrEqual(50, count($message['blocks']), 'Slack allows 50 blocks');
        $this->assertStringContainsString('And 5 more in the delivery log', json_encode($message['blocks']));
    }

    public function test_the_decided_message_replaces_the_buttons_with_who_decided(): void
    {
        $message = $this->formatter()->decided($this->approval(), $this->context(true), 'approved', 'Abe Approver');
        $json = json_encode($message);

        $this->assertTrue($message['replace_original']);
        $this->assertStringNotContainsString(BlockKitFormatter::APPROVE, $json);
        $this->assertStringContainsString('Approved by Abe Approver from Slack.', $json);
    }
}
