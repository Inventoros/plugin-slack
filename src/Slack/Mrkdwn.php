<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Slack;

/**
 * Slack mrkdwn escaping. Product names, notes and customer names come from
 * users; escaping &, < and > means none of them can become a link, a user
 * or channel mention (<!channel>, <@U123>) or broken markup.
 */
final class Mrkdwn
{
    public static function escape(string $text): string
    {
        return str_replace(['&', '<', '>'], ['&amp;', '&lt;', '&gt;'], $text);
    }

    /**
     * A safe link: the URL must be http(s) and is stripped of the characters
     * that end a Slack link; the label is escaped.
     */
    public static function link(?string $url, string $label): string
    {
        if ($url === null || ! preg_match('#^https?://#i', $url)) {
            return self::escape($label);
        }

        return '<'.str_replace(['<', '>', '|', ' '], ['%3C', '%3E', '%7C', '%20'], $url).'|'.self::escape($label).'>';
    }

    public static function truncate(string $text, int $limit): string
    {
        return mb_strlen($text) <= $limit ? $text : mb_substr($text, 0, $limit - 1).'…';
    }
}
