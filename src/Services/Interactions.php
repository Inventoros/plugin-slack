<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Services;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Models\UserLink;
use Inventoros\Plugins\Slack\Slack\Mrkdwn;
use Inventoros\Plugins\Slack\Support\Members;
use Throwable;

/**
 * Account links between Slack members and Inventoros users.
 *
 * A link is proven from both sides: the signed-in Inventoros user asks for
 * it (choosing a Slack member id), the bot sends that member a direct
 * message with a confirm button carrying an encrypted, 30-minute token
 * (Inventoros user, connection, member), and only a signed click by that
 * same member in that workspace creates the link. Forwarding a link or
 * typing someone else's member id therefore never lets anyone act as
 * another user.
 */
final class Interactions
{
    public const LINK_CONFIRM = 'inventoros_link_confirm';

    public const LINK_TTL_SECONDS = 1800;

    public static function linkToken(Connection $connection, User $user, string $member): string
    {
        return Crypt::encryptString(json_encode([
            'c' => $connection->id,
            'u' => $user->id,
            'm' => $member,
            'x' => now()->timestamp + self::LINK_TTL_SECONDS,
        ], JSON_THROW_ON_ERROR));
    }

    /**
     * Confirm a link from a signed click. Returns the linked user, or null
     * when the token is invalid, expired, for another connection or member,
     * or names a user who is not a member of the connection's organization.
     * The user returned works in that organization.
     */
    public static function confirmLink(Connection $connection, string $token, string $team, string $member): ?User
    {
        try {
            $data = json_decode(Crypt::decryptString($token), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return null;
        }

        if (! is_array($data)
            || (int) ($data['c'] ?? 0) !== $connection->id
            || ($data['m'] ?? null) !== $member
            || (int) ($data['x'] ?? 0) < now()->timestamp) {
            return null;
        }

        $user = Members::userIn((int) ($data['u'] ?? 0), (int) $connection->organization_id);
        if ($user === null) {
            return null;
        }

        DB::transaction(function () use ($connection, $user, $team, $member): void {
            UserLink::query()
                ->where('connection_id', $connection->id)
                ->where(fn ($q) => $q->where('user_id', $user->id)->orWhere(fn ($m) => $m->where('slack_team_id', $team)->where('slack_user_id', $member)))
                ->delete();

            UserLink::create([
                'organization_id' => $connection->organization_id,
                'connection_id' => $connection->id,
                'user_id' => $user->id,
                'slack_team_id' => $team,
                'slack_user_id' => $member,
            ]);
        });

        return $user;
    }

    /**
     * The Inventoros user a Slack member is linked to on this connection,
     * working in the connection's organization, or null when they are no
     * longer a member of it.
     */
    public static function userFor(Connection $connection, string $team, string $member): ?User
    {
        $link = UserLink::query()
            ->where('connection_id', $connection->id)
            ->where('slack_team_id', $team)
            ->where('slack_user_id', $member)
            ->first();

        if ($link === null) {
            return null;
        }

        return Members::userIn((int) $link->user_id, (int) $connection->organization_id);
    }

    /**
     * The direct message asking a member to confirm a link.
     *
     * @return array<string, mixed>
     */
    public static function linkMessage(Connection $connection, User $user, string $member): array
    {
        $text = __('slack::messages.link.dm', ['name' => $user->name, 'email' => $user->email]);

        return [
            'text' => $text,
            'blocks' => [
                ['type' => 'section', 'text' => ['type' => 'mrkdwn', 'text' => Mrkdwn::escape($text)]],
                ['type' => 'actions', 'elements' => [[
                    'type' => 'button',
                    'action_id' => self::LINK_CONFIRM,
                    'style' => 'primary',
                    'text' => ['type' => 'plain_text', 'text' => __('slack::messages.link.confirm')],
                    'value' => self::linkToken($connection, $user, $member),
                ]]],
                ['type' => 'context', 'elements' => [['type' => 'mrkdwn', 'text' => Mrkdwn::escape(__('slack::messages.link.ignore'))]]],
            ],
        ];
    }

    /**
     * The dialog that asks why a request is rejected (core requires a
     * reason to reject).
     *
     * @return array<string, mixed>
     */
    public static function rejectView(string $type, int $id, ?string $responseUrl): array
    {
        return [
            'type' => 'modal',
            'callback_id' => 'inventoros_reject',
            'private_metadata' => json_encode(['t' => $type, 'i' => $id, 'r' => $responseUrl], JSON_THROW_ON_ERROR),
            'title' => ['type' => 'plain_text', 'text' => Mrkdwn::truncate(__('slack::messages.interactive.reject_title'), 24)],
            'submit' => ['type' => 'plain_text', 'text' => __('slack::messages.buttons.reject')],
            'close' => ['type' => 'plain_text', 'text' => __('slack::messages.buttons.cancel')],
            'blocks' => [[
                'type' => 'input',
                'block_id' => 'reason',
                'label' => ['type' => 'plain_text', 'text' => __('slack::messages.interactive.reason')],
                'element' => ['type' => 'plain_text_input', 'action_id' => 'reason', 'multiline' => true, 'min_length' => 3, 'max_length' => 1000],
            ]],
        ];
    }
}
