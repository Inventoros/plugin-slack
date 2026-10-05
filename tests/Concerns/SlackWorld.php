<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Tests\Concerns;

use App\Models\Auth\Organization;
use App\Models\Inventory\Product;
use App\Models\Inventory\ProductCategory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inventoros\Plugins\Slack\Models\Channel;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Models\Rule;
use Inventoros\Plugins\Slack\Notify\RuleIndex;

/**
 * Builders for channels, connections, rules and products, and a recorder
 * for the (faked) Slack HTTP calls. No test talks to Slack.
 */
trait SlackWorld
{
    public const WEBHOOK = 'https://hooks.slack.com/services/T0001/B0001/abcdefghijklmnopqrstuvwx';

    public const BOT_TOKEN = 'xoxb-1111-2222-abcdefghijklmnop';

    public const SIGNING_SECRET = '0123456789abcdef0123456789abcdef';

    protected function fakeSlackOk(): void
    {
        Http::fake([
            'hooks.slack.com/*' => Http::response('ok', 200),
            'slack.com/api/chat.postMessage' => Http::response(['ok' => true, 'ts' => '1.2']),
            'slack.com/api/auth.test' => Http::response(['ok' => true, 'team_id' => 'T0001', 'team' => 'Acme Workspace']),
            'slack.com/api/views.open' => Http::response(['ok' => true]),
        ]);
    }

    /**
     * @return array<int, Request>
     */
    protected function slackPosts(string $hostOrPath = 'hooks.slack.com'): array
    {
        return Http::recorded(fn (Request $request) => str_contains($request->url(), $hostOrPath))
            ->map(fn (array $pair) => $pair[0])
            ->values()
            ->all();
    }

    protected function webhookChannel(?Organization $organization = null, array $attributes = []): Channel
    {
        return Channel::create($attributes + [
            'organization_id' => ($organization ?? $this->organization)->id,
            'name' => 'Warehouse alerts',
            'kind' => Channel::KIND_WEBHOOK,
            'webhook_url' => self::WEBHOOK,
            'rate_per_minute' => 20,
            'is_active' => true,
        ]);
    }

    protected function botConnection(?Organization $organization = null, array $attributes = []): Connection
    {
        return Connection::create($attributes + [
            'organization_id' => ($organization ?? $this->organization)->id,
            'name' => 'Acme Slack',
            'credentials' => ['bot_token' => self::BOT_TOKEN, 'signing_secret' => self::SIGNING_SECRET],
            'team_id' => 'T0001',
            'team_name' => 'Acme Workspace',
            'interactive' => true,
        ]);
    }

    protected function botChannel(Connection $connection, array $attributes = []): Channel
    {
        return Channel::create($attributes + [
            'organization_id' => $connection->organization_id,
            'connection_id' => $connection->id,
            'name' => 'Approvals',
            'kind' => Channel::KIND_BOT,
            'slack_channel' => 'C0APPROVE',
            'rate_per_minute' => 20,
            'is_active' => true,
        ]);
    }

    /**
     * @param  array<int, string>  $events
     */
    protected function rule(Channel $channel, array $events, array $attributes = []): Rule
    {
        $rule = Rule::create($attributes + [
            'organization_id' => $channel->organization_id,
            'channel_id' => $channel->id,
            'name' => 'Rule '.implode(', ', $events),
            'events' => $events,
            'filters' => [],
            'timezone' => 'UTC',
            'digest' => 'off',
            'digest_hour' => 8,
            'is_active' => true,
        ]);

        RuleIndex::forget($channel->organization_id);

        return $rule;
    }

    protected function product(?Organization $organization = null, array $attributes = []): Product
    {
        return Product::create($attributes + [
            'organization_id' => ($organization ?? $this->organization)->id,
            'sku' => 'SKU-'.bin2hex(random_bytes(3)),
            'name' => 'Bolt',
            'price' => 4,
            'purchase_price' => 2,
            'currency' => 'USD',
            'stock' => 100,
            'min_stock' => 10,
            'is_active' => true,
        ]);
    }

    protected function category(?Organization $organization = null, string $name = 'Fasteners'): ProductCategory
    {
        return ProductCategory::create([
            'organization_id' => ($organization ?? $this->organization)->id,
            'name' => $name,
            'slug' => strtolower($name).'-'.bin2hex(random_bytes(2)),
            'is_active' => true,
        ]);
    }
}
