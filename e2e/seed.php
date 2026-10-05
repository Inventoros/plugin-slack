<?php

/**
 * Seeds the README screenshots: run from the Inventoros root after
 * `php artisan db:seed --class=E2ETestSeeder` and activating the plugin.
 *
 *     php plugins/slack/e2e/seed.php
 *
 * Adds a Slack app, three channels, rules and a delivery log with every
 * status to the E2E organization. No request goes to Slack: the rows are
 * written directly. Safe to run again: it clears the plugin's own rows.
 */

declare(strict_types=1);

use App\Models\Auth\Organization;
use App\Models\Inventory\ProductCategory;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Contracts\Console\Kernel;
use Inventoros\Plugins\Slack\Models\Channel;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Models\Delivery;
use Inventoros\Plugins\Slack\Models\RoutedEvent;
use Inventoros\Plugins\Slack\Models\Rule;
use Inventoros\Plugins\Slack\Models\UserLink;
use Inventoros\Plugins\Slack\Notify\EventCatalog as E;

$root = getcwd();
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

App\Models\System\SystemSetting::set('installed', true, 'boolean');

$user = User::where('email', 'e2e-test@inventoros.test')->firstOrFail();
$organization = Organization::findOrFail($user->organization_id);
$org = $organization->id;

foreach ([UserLink::class, Delivery::class, RoutedEvent::class, Rule::class, Channel::class, Connection::class] as $model) {
    $model::query()->where('organization_id', $org)->delete();
}

$main = Warehouse::withoutGlobalScopes()->updateOrCreate(['organization_id' => $org, 'code' => 'TOR'], ['name' => 'Toronto DC', 'is_active' => true]);
$west = Warehouse::withoutGlobalScopes()->updateOrCreate(['organization_id' => $org, 'code' => 'VAN'], ['name' => 'Vancouver', 'is_active' => true]);
$fasteners = ProductCategory::withoutGlobalScopes()->updateOrCreate(['organization_id' => $org, 'slug' => 'fasteners'], ['name' => 'Fasteners', 'is_active' => true]);

$app = Connection::create([
    'organization_id' => $org,
    'name' => 'Inventoros bot',
    'credentials' => ['bot_token' => 'xoxb-2468-1357-demoTokenDemoToken9f3a', 'signing_secret' => 'a1b2c3d4e5f60718293a4b5c6d7e8f90'],
    'team_id' => 'T024BE7LD',
    'team_name' => 'Northwind Supply',
    'interactive' => true,
    'verified_at' => now()->subHours(3),
]);

$ops = Channel::create([
    'organization_id' => $org, 'name' => '#warehouse-ops', 'kind' => Channel::KIND_WEBHOOK,
    'webhook_url' => 'https://hooks.slack.com/services/T024BE7LD/B07OPS1234/demo0webhook0url0ops9k2', 'rate_per_minute' => 20,
    'is_active' => true, 'last_success_at' => now()->subMinutes(4),
]);
$approvals = Channel::create([
    'organization_id' => $org, 'connection_id' => $app->id, 'name' => '#approvals', 'kind' => Channel::KIND_BOT,
    'slack_channel' => 'C07APPROVE', 'rate_per_minute' => 30, 'is_active' => true, 'last_success_at' => now()->subMinutes(32),
]);
$buyers = Channel::create([
    'organization_id' => $org, 'name' => '#purchasing', 'kind' => Channel::KIND_WEBHOOK,
    'webhook_url' => 'https://hooks.slack.com/services/T024BE7LD/B07BUY5678/demo0webhook0url0buy4p1', 'rate_per_minute' => 10,
    'is_active' => true, 'last_failure_at' => now()->subMinutes(12), 'consecutive_failures' => 2, 'last_error' => 'rate_limited',
]);

$rules = [
    Rule::create(['organization_id' => $org, 'channel_id' => $ops->id, 'name' => 'Stock alerts, Toronto', 'events' => [E::STOCK_LOW, E::STOCK_WAREHOUSE_LOW, E::STOCK_OUT],
        'filters' => ['warehouse_ids' => [$main->id], 'category_ids' => [], 'min_quantity' => null, 'min_value' => null],
        'quiet_start' => '22:00', 'quiet_end' => '07:00', 'timezone' => 'America/Toronto', 'digest' => 'off', 'digest_hour' => 8, 'is_active' => true]),
    Rule::create(['organization_id' => $org, 'channel_id' => $ops->id, 'name' => 'Large adjustments', 'events' => [E::STOCK_ADJUSTED],
        'filters' => ['warehouse_ids' => [], 'category_ids' => [$fasteners->id], 'min_quantity' => 50, 'min_value' => '500'],
        'timezone' => 'America/Toronto', 'digest' => 'off', 'digest_hour' => 8, 'is_active' => true]),
    Rule::create(['organization_id' => $org, 'channel_id' => $approvals->id, 'name' => 'Approvals', 'events' => [E::APPROVAL_REQUESTED, E::APPROVAL_DECIDED],
        'filters' => [], 'timezone' => 'America/Toronto', 'digest' => 'off', 'digest_hour' => 8, 'is_active' => true]),
    Rule::create(['organization_id' => $org, 'channel_id' => $buyers->id, 'name' => 'Purchasing daily digest', 'events' => [E::PO_SENT, E::PO_RECEIVED, E::RETURN_REQUESTED],
        'filters' => ['warehouse_ids' => [], 'category_ids' => [], 'min_quantity' => null, 'min_value' => '1000'],
        'timezone' => 'America/Toronto', 'digest' => 'daily', 'digest_hour' => 8, 'is_active' => true]),
];

$log = [
    [$ops, $rules[0], 'Low stock: Hex bolt M8', Delivery::SENT, 1, null, null, 3],
    [$approvals, $rules[2], 'Approval needed: purchase order PO-20261005-0042', Delivery::SENT, 1, null, null, 9],
    [$ops, $rules[1], 'Stock adjusted: Wood screw 4x40 -120', Delivery::SENT, 1, null, null, 26],
    [$buyers, $rules[3], 'Purchase order PO-20261004-0038 received', Delivery::HELD, 0, null, null, 41],
    [$buyers, $rules[3], 'Purchase order PO-20261005-0041 sent', Delivery::RETRYING, 2, 429, 'rate_limited', 12],
    [$ops, $rules[0], 'Out of stock: Lock washer M6', Delivery::DEAD, 6, 404, 'no_service', 180],
    [$approvals, $rules[2], 'Rejected: stock adjustment request ADJ-REQ-17', Delivery::SENT, 1, null, null, 240],
];

Delivery::create([
    'organization_id' => $org, 'channel_id' => $approvals->id, 'kind' => Delivery::KIND_TEST, 'status' => Delivery::SENT,
    'summary' => 'Inventoros is connected', 'attempts' => 1, 'sent_at' => now()->subHours(5),
])->forceFill(['created_at' => now()->subHours(5)])->save();

foreach (array_reverse($log) as [$channel, $rule, $summary, $status, $attempts, $code, $error, $minutesAgo]) {
    (new Delivery)->forceFill([
        'organization_id' => $org, 'channel_id' => $channel->id, 'rule_id' => $rule->id, 'kind' => Delivery::KIND_EVENT,
        'status' => $status, 'summary' => $summary, 'attempts' => $attempts, 'last_status_code' => $code, 'last_error' => $error,
        'deliver_after' => $status === Delivery::HELD ? now()->addDay()->setTime(12, 0) : null,
        'next_attempt_at' => $status === Delivery::RETRYING ? now()->addMinutes(2) : null,
        'sent_at' => $status === Delivery::SENT ? now()->subMinutes($minutesAgo) : null,
        'created_at' => now()->subMinutes($minutesAgo), 'updated_at' => now()->subMinutes($minutesAgo),
    ])->save();
}

UserLink::create(['organization_id' => $org, 'connection_id' => $app->id, 'user_id' => $user->id, 'slack_team_id' => 'T024BE7LD', 'slack_user_id' => 'U07E2ETEST']);

echo json_encode(['ok' => true]);
