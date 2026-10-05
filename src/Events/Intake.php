<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Events;

use Illuminate\Support\Facades\Cache;
use Inventoros\Plugins\Slack\Jobs\RouteEvent;
use Inventoros\Plugins\Slack\Notify\RuleIndex;
use Inventoros\Plugins\Slack\Support\Background;
use Throwable;

/**
 * The only thing a core hook callback does: decide cheaply whether anyone
 * wants this event and queue the real work.
 *
 *  - No rule for the type in the organization: one cache read, nothing
 *    queued.
 *  - $window: alerts that core may fire twice for one change (a product's
 *    low_stock_alert from both the product and a variant observer) are
 *    suppressed for that many seconds with an atomic Cache::add. The
 *    event's dedupe key and its unique index are the hard guarantee.
 *  - With the sync queue driver inside a web request the job runs after
 *    the response is sent, so a slow Slack never slows Inventoros down.
 *  - Never throws: a notification problem must not break the core action
 *    that fired the hook.
 */
final class Intake
{
    /**
     * @param  array<string, mixed>  $facts
     */
    public static function capture(string $type, int $organizationId, string $dedupeKey, array $facts, ?int $window = null): void
    {
        try {
            if ($organizationId <= 0 || ! RuleIndex::wants($organizationId, $type)) {
                return;
            }

            if ($window !== null && ! Cache::add('plg:slack:seen:'.$organizationId.':'.sha1($type.'|'.($facts['window_key'] ?? $dedupeKey)), 1, $window)) {
                return;
            }

            Background::dispatch(new RouteEvent($type, $organizationId, $dedupeKey, $facts, now()->toIso8601String()));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
