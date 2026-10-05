<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Support;

use App\Models\User;
use App\Services\PluginUIService;

/**
 * The plugin's permissions.
 *
 *  - slack.manage    connections, channels, rules, test messages, resending
 *  - slack.view_log  the delivery log (read only)
 *
 * Plugin permissions are named "{slug}.{ability}" (the ability may use
 * letters, digits and underscores). When the running Inventoros cannot
 * register plugin permissions (no register_permission()), both fall back to
 * the core edit_settings permission, so the plugin never grants more than
 * core already does.
 *
 * Approving or rejecting from Slack needs no plugin permission: it runs as
 * the linked Inventoros user through the core ApprovalService, which checks
 * that user's own approve_* permission, warehouse access and the
 * self-approval rule.
 */
final class Permissions
{
    public const MANAGE = 'slack.manage';

    public const VIEW_LOG = 'slack.view_log';

    public const FALLBACK = 'edit_settings';

    public static function canRegister(): bool
    {
        return function_exists('register_permission');
    }

    /**
     * @return array<string, array{0: string, 1: string}> name => [label, description]
     */
    public static function definitions(): array
    {
        return [
            self::MANAGE => ['Manage Slack', 'Connect Slack, choose channels and routing rules, send test messages and resend failed deliveries'],
            self::VIEW_LOG => ['View the Slack delivery log', 'See which notifications were sent to Slack and why any failed'],
        ];
    }

    public static function manage(): string
    {
        return self::canRegister() ? self::MANAGE : self::FALLBACK;
    }

    public static function viewLog(): string|array
    {
        return self::canRegister() ? [self::VIEW_LOG, self::MANAGE] : self::FALLBACK;
    }

    public static function canManage(?User $user): bool
    {
        return $user !== null && PluginUIService::allows($user, self::manage());
    }

    public static function canViewLog(?User $user): bool
    {
        return $user !== null && PluginUIService::allows($user, self::viewLog());
    }
}
