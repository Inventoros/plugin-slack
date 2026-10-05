<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Slack\SlackApi;

/**
 * Checks a connection's bot token with auth.test and records the workspace
 * it belongs to (interactive requests from any other workspace are refused).
 */
final class VerifyConnection implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 1;

    public function __construct(public readonly int $connectionId) {}

    public function handle(SlackApi $slack): void
    {
        $connection = Connection::query()->find($this->connectionId);
        $token = $connection?->botToken();

        if ($connection === null || $token === null) {
            return;
        }

        $result = $slack->authTest($token);

        $connection->forceFill($result['ok']
            ? ['team_id' => $result['team_id'], 'team_name' => $result['team'], 'verified_at' => now(), 'last_error' => null]
            : ['verified_at' => null, 'last_error' => (string) $result['error']])->save();
    }
}
