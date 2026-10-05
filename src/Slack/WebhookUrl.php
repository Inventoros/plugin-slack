<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Slack;

/**
 * Incoming webhook URLs are accepted only on Slack's own webhook hosts over
 * https, so a saved "webhook" can never point the server at an internal
 * address (SSRF). The same rule applies to response_url values Slack sends
 * with button clicks.
 */
final class WebhookUrl
{
    public const HOSTS = ['hooks.slack.com', 'hooks.slack-gov.com'];

    public static function isValid(?string $url): bool
    {
        if (! is_string($url) || strlen($url) > 500 || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts = parse_url($url);

        return ($parts['scheme'] ?? '') === 'https'
            && in_array(strtolower((string) ($parts['host'] ?? '')), self::HOSTS, true)
            && ! isset($parts['port'])
            && ! isset($parts['user'])
            && preg_match('#^/services/[A-Za-z0-9]+/[A-Za-z0-9]+/[A-Za-z0-9]+$#', (string) ($parts['path'] ?? '')) === 1;
    }

    public static function isResponseUrl(?string $url): bool
    {
        if (! is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts = parse_url($url);

        return ($parts['scheme'] ?? '') === 'https'
            && in_array(strtolower((string) ($parts['host'] ?? '')), self::HOSTS, true)
            && ! isset($parts['port'])
            && ! isset($parts['user']);
    }

    /**
     * For pages: the workspace and channel ids are shown, the token part is
     * not ("https://hooks.slack.com/services/T0001/B0001/****wxyz").
     */
    public static function mask(?string $url): ?string
    {
        if (! is_string($url) || $url === '') {
            return null;
        }

        if (preg_match('#^(https://[^/]+/services/[^/]+/[^/]+/)(.+)$#', $url, $m) === 1) {
            return $m[1].'****'.substr($m[2], -4);
        }

        return '****';
    }
}
