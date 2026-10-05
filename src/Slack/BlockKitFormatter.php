<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Slack;

use Inventoros\Plugins\Slack\Notify\Event;
use Inventoros\Plugins\Slack\Notify\EventCatalog;
use Inventoros\Plugins\Slack\Notify\Formatter;
use Inventoros\Plugins\Slack\Notify\MessageContext;

/**
 * Slack Block Kit messages: a header, the summary, up to ten fields, a
 * button back to the record in Inventoros (and approve / reject buttons on
 * approval requests when the connection is interactive), and a context line.
 *
 * Every user-entered string is escaped (Mrkdwn::escape) or sent as
 * plain_text, so a product called "<!channel>" is just text.
 */
final class BlockKitFormatter implements Formatter
{
    public const APPROVE = 'inventoros_approve';

    public const REJECT = 'inventoros_reject';

    private const DIGEST_LINES = 40;

    private const EMOJI = [
        EventCatalog::STOCK_LOW => ':warning:',
        EventCatalog::STOCK_WAREHOUSE_LOW => ':warning:',
        EventCatalog::STOCK_VARIANT_LOW => ':warning:',
        EventCatalog::STOCK_OUT => ':no_entry:',
        EventCatalog::STOCK_ADJUSTED => ':arrows_counterclockwise:',
        EventCatalog::ORDER_CREATED => ':shopping_trolley:',
        EventCatalog::ORDER_APPROVED => ':white_check_mark:',
        EventCatalog::ORDER_SHIPPED => ':truck:',
        EventCatalog::ORDER_CANCELLED => ':x:',
        EventCatalog::PO_SENT => ':outbox_tray:',
        EventCatalog::PO_RECEIVED => ':inbox_tray:',
        EventCatalog::APPROVAL_REQUESTED => ':raised_hand:',
        EventCatalog::APPROVAL_DECIDED => ':ballot_box_with_check:',
        EventCatalog::RETURN_REQUESTED => ':leftwards_arrow_with_hook:',
        EventCatalog::SHIPMENT_DELIVERED => ':package:',
        EventCatalog::IMPORT_FINISHED => ':file_folder:',
    ];

    public function event(Event $event, MessageContext $context): array
    {
        return [
            'text' => $this->fallback($event),
            'blocks' => $this->eventBlocks($event, $context, $context->interactive),
        ];
    }

    /**
     * The message that replaces an approval request once it is decided from
     * Slack: same content, no buttons, and who decided.
     *
     * @return array<string, mixed>
     */
    public function decided(Event $event, MessageContext $context, string $decision, string $by): array
    {
        $blocks = $this->eventBlocks($event, $context, false);
        $blocks[] = [
            'type' => 'context',
            'elements' => [[
                'type' => 'mrkdwn',
                'text' => Mrkdwn::escape(__('slack::messages.interactive.decided_'.($decision === 'approved' ? 'approved' : 'rejected'), ['name' => $by])),
            ]],
        ];

        return ['replace_original' => true, 'text' => $this->fallback($event), 'blocks' => $blocks];
    }

    public function digest(array $events, MessageContext $context): array
    {
        $count = count($events);
        $period = $context->digestPeriod === 'daily' ? 'daily' : 'hourly';
        $title = trans_choice('slack::messages.digest.title', $count, ['count' => $count]);

        $blocks = [
            ['type' => 'header', 'text' => ['type' => 'plain_text', 'text' => Mrkdwn::truncate(':newspaper: '.$title, 150), 'emoji' => true]],
            ['type' => 'context', 'elements' => [[
                'type' => 'mrkdwn',
                'text' => Mrkdwn::escape(__('slack::messages.digest.'.$period).' · '.$context->organizationName.' · '.$this->counts($events)),
            ]]],
            ['type' => 'divider'],
        ];

        foreach (array_slice($events, 0, self::DIGEST_LINES) as $event) {
            $line = (self::EMOJI[$event->type] ?? ':bell:').' *'.Mrkdwn::link($event->url, $event->title).'*';
            if ($event->summary !== '') {
                $line .= "\n".Mrkdwn::escape($event->summary);
            }

            $blocks[] = ['type' => 'section', 'text' => ['type' => 'mrkdwn', 'text' => Mrkdwn::truncate($line, 2900)]];
        }

        if ($count > self::DIGEST_LINES) {
            $more = __('slack::messages.digest.more', ['count' => $count - self::DIGEST_LINES]);
            $blocks[] = ['type' => 'context', 'elements' => [['type' => 'mrkdwn', 'text' => Mrkdwn::link($context->logUrl, $more)]]];
        }

        return ['text' => $title, 'blocks' => $blocks];
    }

    public function test(MessageContext $context): array
    {
        $title = __('slack::messages.test.title');

        return [
            'text' => $title,
            'blocks' => [
                ['type' => 'header', 'text' => ['type' => 'plain_text', 'text' => ':white_check_mark: '.$title, 'emoji' => true]],
                ['type' => 'section', 'text' => ['type' => 'mrkdwn', 'text' => Mrkdwn::escape(__('slack::messages.test.body', ['organization' => $context->organizationName]))]],
                ['type' => 'context', 'elements' => [['type' => 'mrkdwn', 'text' => Mrkdwn::link($context->appUrl, 'Inventoros')]]],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function eventBlocks(Event $event, MessageContext $context, bool $buttons): array
    {
        $blocks = [[
            'type' => 'header',
            'text' => ['type' => 'plain_text', 'text' => Mrkdwn::truncate((self::EMOJI[$event->type] ?? ':bell:').' '.$event->title, 150), 'emoji' => true],
        ]];

        if ($event->summary !== '') {
            $blocks[] = ['type' => 'section', 'text' => ['type' => 'mrkdwn', 'text' => Mrkdwn::truncate(Mrkdwn::escape($event->summary), 2900)]];
        }

        $fields = [];
        foreach (array_slice($event->fields, 0, 10, true) as $label => $value) {
            if ($value === '') {
                continue;
            }
            $fields[] = ['type' => 'mrkdwn', 'text' => Mrkdwn::truncate('*'.Mrkdwn::escape(__('slack::messages.fields.'.$label)).'*'."\n".Mrkdwn::escape($value), 2000)];
        }
        if ($fields !== []) {
            $blocks[] = ['type' => 'section', 'fields' => $fields];
        }

        $elements = [];
        if ($event->url !== null && preg_match('#^https?://#i', $event->url)) {
            $elements[] = [
                'type' => 'button',
                'action_id' => 'inventoros_open',
                'text' => ['type' => 'plain_text', 'text' => __('slack::messages.buttons.open')],
                'url' => $event->url,
            ];
        }

        if ($buttons && $event->approval !== null) {
            $value = json_encode(['t' => $event->approval['type'], 'i' => $event->approval['id']], JSON_THROW_ON_ERROR);
            $elements[] = [
                'type' => 'button',
                'action_id' => self::APPROVE,
                'style' => 'primary',
                'text' => ['type' => 'plain_text', 'text' => __('slack::messages.buttons.approve')],
                'value' => $value,
                'confirm' => [
                    'title' => ['type' => 'plain_text', 'text' => __('slack::messages.buttons.confirm_title')],
                    'text' => ['type' => 'plain_text', 'text' => Mrkdwn::truncate(__('slack::messages.buttons.confirm_text', ['title' => $event->title]), 300)],
                    'confirm' => ['type' => 'plain_text', 'text' => __('slack::messages.buttons.approve')],
                    'deny' => ['type' => 'plain_text', 'text' => __('slack::messages.buttons.cancel')],
                ],
            ];
            $elements[] = [
                'type' => 'button',
                'action_id' => self::REJECT,
                'style' => 'danger',
                'text' => ['type' => 'plain_text', 'text' => __('slack::messages.buttons.reject')],
                'value' => $value,
            ];
        }

        if ($elements !== []) {
            $blocks[] = ['type' => 'actions', 'elements' => $elements];
        }

        $timestamp = $event->occurredAt->getTimestamp();
        $blocks[] = ['type' => 'context', 'elements' => [[
            'type' => 'mrkdwn',
            'text' => Mrkdwn::escape($context->organizationName.' · '.__('slack::messages.events.'.$event->type))
                .' · <!date^'.$timestamp.'^{date_short_pretty} {time}|'.$event->occurredAt->utc()->format('Y-m-d H:i').' UTC>',
        ]]];

        return $blocks;
    }

    private function fallback(Event $event): string
    {
        return Mrkdwn::truncate(Mrkdwn::escape($event->title.($event->summary !== '' ? ': '.$event->summary : '')), 300);
    }

    /**
     * "3 Low stock, 1 Order created"
     *
     * @param  array<int, Event>  $events
     */
    private function counts(array $events): string
    {
        $counts = [];
        foreach ($events as $event) {
            $counts[$event->type] = ($counts[$event->type] ?? 0) + 1;
        }

        return implode(', ', array_map(
            fn (string $type, int $n): string => $n.' '.__('slack::messages.events.'.$type),
            array_keys($counts),
            $counts,
        ));
    }
}
