<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Inventoros\Plugins\Slack\Slack\SlackApi;

/**
 * Posts a reply to a click's response_url outside the request Slack is
 * waiting on (Slack wants its answer within three seconds).
 */
final class RespondToSlack implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 2;

    /**
     * @param  array<string, mixed>  $message
     */
    public function __construct(public readonly string $responseUrl, public readonly array $message) {}

    public function handle(SlackApi $slack): void
    {
        $slack->respond($this->responseUrl, $this->message);
    }
}
