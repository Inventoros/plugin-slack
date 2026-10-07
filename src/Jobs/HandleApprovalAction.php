<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Jobs;

use App\Exceptions\ApprovalException;
use App\Models\User;
use App\Services\ApprovalService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Models\RoutedEvent;
use Inventoros\Plugins\Slack\Notify\EventCatalog;
use Inventoros\Plugins\Slack\Notify\MessageContext;
use Inventoros\Plugins\Slack\Services\Interactions;
use Inventoros\Plugins\Slack\Slack\BlockKitFormatter;
use Inventoros\Plugins\Slack\Slack\SlackApi;
use Inventoros\Plugins\Slack\Support\Members;

/**
 * Approves or rejects a request clicked in Slack, as the Inventoros user the
 * clicking member is linked to, through the core ApprovalService: the same
 * permission (approve_*), warehouse access, self-approval and "decided once
 * under a row lock" rules as the web, API and MCP. Answers in Slack through
 * the click's response_url.
 */
final class HandleApprovalAction implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 1;

    public function __construct(
        public readonly int $connectionId,
        public readonly string $team,
        public readonly string $member,
        public readonly string $type,
        public readonly int $id,
        public readonly string $decision,
        public readonly ?string $notes,
        public readonly ?string $responseUrl,
    ) {}

    public function handle(ApprovalService $approvals, SlackApi $slack, BlockKitFormatter $formatter): void
    {
        $connection = Connection::query()->find($this->connectionId);
        if ($connection === null || ! $connection->acceptsInteractions()) {
            return;
        }

        $user = Interactions::userFor($connection, $this->team, $this->member);
        if ($user === null) {
            $slack->respond($this->responseUrl, self::ephemeral(__('slack::messages.interactive.not_linked', ['url' => self::accountUrl()])));

            return;
        }

        if (! in_array($this->type, ApprovalService::TYPES, true)) {
            return;
        }

        // A clone: signing in outside a web request puts that instance back
        // in its home organization, and $user must stay in the connection's.
        Auth::setUser(clone $user);

        try {
            // Inside the connection's organization: the linked user may be a
            // member whose home organization is another one.
            Members::runAs($user, (int) $connection->organization_id, fn (User $member) => $this->decision === 'approve'
                ? $approvals->approve($member, $this->type, $this->id, null)
                : $approvals->reject($member, $this->type, $this->id, (string) $this->notes));
        } catch (ApprovalException $e) {
            $slack->respond($this->responseUrl, self::ephemeral($e->getMessage()));

            return;
        } finally {
            Auth::forgetGuards();
        }

        $decided = $this->decision === 'approve' ? 'approved' : 'rejected';
        $stored = RoutedEvent::query()
            ->forOrganization($connection->organization_id)
            ->where('type', EventCatalog::APPROVAL_REQUESTED)
            ->where('dedupe_key', 'like', EventCatalog::APPROVAL_REQUESTED.':'.$this->type.':'.$this->id.':%')
            ->latest('id')
            ->first()
            ?? RoutedEvent::query()
                ->forOrganization($connection->organization_id)
                ->where('dedupe_key', EventCatalog::APPROVAL_REQUESTED.':'.$this->type.':'.$this->id)
                ->first();

        if ($stored === null) {
            $slack->respond($this->responseUrl, self::ephemeral(__('slack::messages.interactive.decided_'.$decided, ['name' => $user->name])));

            return;
        }

        $context = new MessageContext(
            organizationName: (string) ($user->organization?->name ?? ''),
            appUrl: rtrim((string) config('app.url'), '/'),
        );

        $slack->respond($this->responseUrl, $formatter->decided($stored->toEvent(), $context, $decided, $user->name));
    }

    /**
     * @return array<string, mixed>
     */
    public static function ephemeral(string $text): array
    {
        return ['response_type' => 'ephemeral', 'replace_original' => false, 'text' => $text];
    }

    public static function accountUrl(): string
    {
        try {
            return route('plg.slack.account');
        } catch (\Throwable) {
            return rtrim((string) config('app.url'), '/').'/p/slack/account';
        }
    }
}
