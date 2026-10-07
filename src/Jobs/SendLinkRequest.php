<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Services\Interactions;
use Inventoros\Plugins\Slack\Slack\SlackApi;
use Inventoros\Plugins\Slack\Support\Members;

/**
 * Sends the "confirm this link" direct message to a Slack member.
 */
final class SendLinkRequest implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 2;

    public function __construct(
        public readonly int $connectionId,
        public readonly int $userId,
        public readonly string $member,
    ) {}

    public function handle(SlackApi $slack): void
    {
        $connection = Connection::query()->find($this->connectionId);
        $user = $connection === null ? null : Members::userIn($this->userId, (int) $connection->organization_id);

        if ($connection === null || $user === null || $connection->botToken() === null) {
            return;
        }

        $slack->postMessage((string) $connection->botToken(), $this->member, Interactions::linkMessage($connection, $user, $this->member));
    }
}
