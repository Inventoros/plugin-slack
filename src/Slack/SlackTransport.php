<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Slack;

use Inventoros\Plugins\Slack\Models\Channel;
use Inventoros\Plugins\Slack\Notify\DeliveryResult;
use Inventoros\Plugins\Slack\Notify\Transport;

/**
 * Sends to an incoming webhook, or with the connection's bot token through
 * chat.postMessage.
 */
final class SlackTransport implements Transport
{
    public function __construct(private readonly SlackApi $api) {}

    public function send(Channel $channel, array $message): DeliveryResult
    {
        if ($channel->kind === Channel::KIND_WEBHOOK) {
            return $this->api->postWebhook((string) $channel->webhook_url, $message);
        }

        $token = $channel->connection?->botToken();

        if ($token === null || ! $channel->slack_channel) {
            return DeliveryResult::permanent(null, 'not_configured');
        }

        return $this->api->postMessage($token, (string) $channel->slack_channel, $message);
    }
}
