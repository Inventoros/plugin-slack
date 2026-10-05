<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Slack;

/**
 * Slack request signing (v0): HMAC-SHA256 of "v0:{timestamp}:{raw body}"
 * with the app's signing secret, compared in constant time, and refused when
 * the timestamp is more than five minutes from now (replay window).
 */
final class Signature
{
    public const TOLERANCE_SECONDS = 300;

    public static function compute(string $secret, string $timestamp, string $body): string
    {
        return 'v0='.hash_hmac('sha256', 'v0:'.$timestamp.':'.$body, $secret);
    }

    public static function verify(string $secret, ?string $timestamp, string $body, ?string $signature, ?int $now = null): bool
    {
        if ($secret === '' || $timestamp === null || $signature === null || ! ctype_digit($timestamp)) {
            return false;
        }

        if (abs(($now ?? time()) - (int) $timestamp) > self::TOLERANCE_SECONDS) {
            return false;
        }

        return hash_equals(self::compute($secret, $timestamp, $body), $signature);
    }
}
