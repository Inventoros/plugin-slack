<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Http\Controllers;

use App\Models\Inventory\ProductCategory;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\Validation\ValidationException;
use Inventoros\Plugins\Slack\Jobs\SendDelivery;
use Inventoros\Plugins\Slack\Jobs\SendLinkRequest;
use Inventoros\Plugins\Slack\Jobs\VerifyConnection;
use Inventoros\Plugins\Slack\Models\Channel;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Models\Delivery;
use Inventoros\Plugins\Slack\Models\Rule;
use Inventoros\Plugins\Slack\Models\UserLink;
use Inventoros\Plugins\Slack\Notify\EventCatalog;
use Inventoros\Plugins\Slack\Notify\QuietHours;
use Inventoros\Plugins\Slack\Notify\RuleIndex;
use Inventoros\Plugins\Slack\Notify\RuleSpec;
use Inventoros\Plugins\Slack\Notify\Sender;
use Inventoros\Plugins\Slack\Slack\WebhookUrl;
use Inventoros\Plugins\Slack\Support\Background;
use Inventoros\Plugins\Slack\Support\Permissions;

/**
 * Every write the plugin's pages make, under /p/slack/actions (web group:
 * session, CSRF, two-factor). Each action checks the permission on the
 * server and resolves records inside the user's organization only; a record
 * of another organization is a 404.
 *
 * Nothing here talks to Slack inline: verifying a token, test messages and
 * resends are queued.
 */
final class ActionsController extends Controller
{
    // ==================== CONNECTIONS ====================

    public function storeConnection(Request $request): RedirectResponse
    {
        $user = $this->manager($request);
        $data = $this->validateConnection($request, null);

        $connection = Connection::create([
            'organization_id' => $user->organization_id,
            'name' => $data['name'],
            'credentials' => array_filter([
                'bot_token' => $data['bot_token'] ?? null,
                'signing_secret' => $data['signing_secret'] ?? null,
            ]),
            'interactive' => (bool) ($data['interactive'] ?? false),
        ]);

        Background::dispatch(new VerifyConnection($connection->id));

        return back()->with('success', __('slack::messages.flash.connection_saved'));
    }

    public function updateConnection(Request $request, int $connection): RedirectResponse
    {
        $user = $this->manager($request);
        $model = Connection::query()->forOrganization((int) $user->organization_id)->findOrFail($connection);
        $data = $this->validateConnection($request, $model);

        $credentials = $model->credentials ?? [];
        foreach (['bot_token', 'signing_secret'] as $key) {
            if (! empty($data[$key])) {
                $credentials[$key] = $data[$key];
            }
            if ($request->boolean('clear_'.$key)) {
                unset($credentials[$key]);
            }
        }

        $model->fill(['name' => $data['name'], 'credentials' => $credentials, 'interactive' => (bool) ($data['interactive'] ?? false)])->save();

        Background::dispatch(new VerifyConnection($model->id));

        return back()->with('success', __('slack::messages.flash.connection_saved'));
    }

    public function destroyConnection(Request $request, int $connection): RedirectResponse
    {
        $user = $this->manager($request);
        Connection::query()->forOrganization((int) $user->organization_id)->findOrFail($connection)->delete();
        RuleIndex::forget((int) $user->organization_id);

        return back()->with('success', __('slack::messages.flash.connection_deleted'));
    }

    public function verifyConnection(Request $request, int $connection): RedirectResponse
    {
        $user = $this->manager($request);
        $model = Connection::query()->forOrganization((int) $user->organization_id)->findOrFail($connection);

        Background::dispatch(new VerifyConnection($model->id));

        return back()->with('success', __('slack::messages.flash.verify_queued'));
    }

    // ==================== CHANNELS ====================

    public function storeChannel(Request $request): RedirectResponse
    {
        $user = $this->manager($request);
        $data = $this->validateChannel($request, $user, null);

        Channel::create(['organization_id' => $user->organization_id] + $data);
        RuleIndex::forget((int) $user->organization_id);

        return back()->with('success', __('slack::messages.flash.channel_saved'));
    }

    public function updateChannel(Request $request, int $channel): RedirectResponse
    {
        $user = $this->manager($request);
        $model = Channel::query()->forOrganization((int) $user->organization_id)->findOrFail($channel);
        $data = $this->validateChannel($request, $user, $model);

        $model->fill($data)->save();
        RuleIndex::forget((int) $user->organization_id);

        return back()->with('success', __('slack::messages.flash.channel_saved'));
    }

    public function destroyChannel(Request $request, int $channel): RedirectResponse
    {
        $user = $this->manager($request);
        Channel::query()->forOrganization((int) $user->organization_id)->findOrFail($channel)->delete();
        RuleIndex::forget((int) $user->organization_id);

        return back()->with('success', __('slack::messages.flash.channel_deleted'));
    }

    public function testChannel(Request $request, int $channel): RedirectResponse
    {
        $user = $this->manager($request);
        $model = Channel::query()->forOrganization((int) $user->organization_id)->findOrFail($channel);

        $delivery = Delivery::create([
            'organization_id' => $user->organization_id,
            'channel_id' => $model->id,
            'kind' => Delivery::KIND_TEST,
            'status' => Delivery::PENDING,
            'summary' => __('slack::messages.test.title'),
        ]);

        Background::dispatch(new SendDelivery($delivery->id));

        return back()->with('success', __('slack::messages.flash.test_queued'));
    }

    // ==================== RULES ====================

    public function storeRule(Request $request): RedirectResponse
    {
        $user = $this->manager($request);

        Rule::create(['organization_id' => $user->organization_id] + $this->validateRule($request, $user));
        RuleIndex::forget((int) $user->organization_id);

        return back()->with('success', __('slack::messages.flash.rule_saved'));
    }

    public function updateRule(Request $request, int $rule): RedirectResponse
    {
        $user = $this->manager($request);
        $model = Rule::query()->forOrganization((int) $user->organization_id)->findOrFail($rule);

        $model->fill($this->validateRule($request, $user))->save();
        RuleIndex::forget((int) $user->organization_id);

        return back()->with('success', __('slack::messages.flash.rule_saved'));
    }

    public function destroyRule(Request $request, int $rule): RedirectResponse
    {
        $user = $this->manager($request);
        Rule::query()->forOrganization((int) $user->organization_id)->findOrFail($rule)->delete();
        RuleIndex::forget((int) $user->organization_id);

        return back()->with('success', __('slack::messages.flash.rule_deleted'));
    }

    // ==================== DELIVERIES ====================

    public function resend(Request $request, int $delivery): RedirectResponse
    {
        $user = $this->manager($request);
        $model = Delivery::query()->forOrganization((int) $user->organization_id)->findOrFail($delivery);

        if (! Sender::resend($model)) {
            return back()->with('error', __('slack::messages.flash.not_dead'));
        }

        Background::dispatch(new SendDelivery($model->id));

        return back()->with('success', __('slack::messages.flash.resend_queued'));
    }

    public function resendDead(Request $request): RedirectResponse
    {
        $user = $this->manager($request);
        $channelId = (int) $request->input('channel', 0);

        $dead = Delivery::query()
            ->forOrganization((int) $user->organization_id)
            ->where('status', Delivery::DEAD)
            ->when($channelId > 0, fn ($q) => $q->where('channel_id', $channelId))
            ->orderBy('id')
            ->limit(500)
            ->get();

        $count = 0;
        foreach ($dead as $delivery) {
            if (Sender::resend($delivery)) {
                Background::dispatch(new SendDelivery($delivery->id));
                $count++;
            }
        }

        return back()->with('success', trans_choice('slack::messages.flash.resent_many', $count, ['count' => $count]));
    }

    // ==================== ACCOUNT LINKS ====================

    /**
     * Any signed-in user may link their own Slack account; the link only
     * exists once the Slack member confirms it from the direct message.
     */
    public function requestLink(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $data = $request->validate([
            'connection_id' => ['required', 'integer'],
            'member' => ['required', 'string', 'regex:/^[UW][A-Z0-9]{2,30}$/'],
        ]);

        $connection = Connection::query()->forOrganization((int) $user->organization_id)->findOrFail((int) $data['connection_id']);
        if (! $connection->acceptsInteractions()) {
            throw ValidationException::withMessages(['connection_id' => __('slack::messages.validation.not_interactive')]);
        }

        Background::dispatch(new SendLinkRequest($connection->id, $user->id, $data['member']));

        return back()->with('success', __('slack::messages.flash.link_sent'));
    }

    public function destroyLink(Request $request, int $link): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $model = UserLink::query()->where('organization_id', $user->organization_id)->findOrFail($link);

        if ($model->user_id !== $user->id && ! Permissions::canManage($user)) {
            abort(403);
        }

        $model->delete();

        return back()->with('success', __('slack::messages.flash.link_removed'));
    }

    // ==================== HELPERS ====================

    private function manager(Request $request): User
    {
        $user = $request->user();

        if (! Permissions::canManage($user)) {
            abort(403);
        }

        return $user;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateConnection(Request $request, ?Connection $existing): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'bot_token' => [$existing ? 'nullable' : 'required', 'string', 'max:255', 'regex:/^xox[bp]-[A-Za-z0-9-]+$/'],
            'signing_secret' => ['nullable', 'string', 'regex:/^[A-Fa-f0-9]{32}$/'],
            'interactive' => ['nullable', 'boolean'],
        ]);

        $hasSecret = ! empty($data['signing_secret']) || ($existing?->signingSecret() !== null && ! $request->boolean('clear_signing_secret'));
        if (! empty($data['interactive']) && ! $hasSecret) {
            throw ValidationException::withMessages(['signing_secret' => __('slack::messages.validation.secret_required')]);
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateChannel(Request $request, User $user, ?Channel $existing): array
    {
        $org = (int) $user->organization_id;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'kind' => ['required', ValidationRule::in([Channel::KIND_WEBHOOK, Channel::KIND_BOT])],
            'connection_id' => ['nullable', 'integer', ValidationRule::exists('plg_slack_connections', 'id')->where('organization_id', $org)],
            'webhook_url' => ['nullable', 'string', 'max:500'],
            'slack_channel' => ['nullable', 'string', 'max:80', 'regex:/^[#@]?[A-Za-z0-9._-]{1,80}$/'],
            'rate_per_minute' => ['nullable', 'integer', 'min:1', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $out = [
            'name' => $data['name'],
            'kind' => $data['kind'],
            'connection_id' => $data['connection_id'] ?? null,
            'rate_per_minute' => (int) ($data['rate_per_minute'] ?? 20),
            'is_active' => $request->has('is_active') ? (bool) $data['is_active'] : ($existing?->is_active ?? true),
        ];

        if ($data['kind'] === Channel::KIND_WEBHOOK) {
            $url = trim((string) ($data['webhook_url'] ?? ''));

            if ($url === '' && ($existing === null || $existing->kind !== Channel::KIND_WEBHOOK || ! $existing->webhook_url)) {
                throw ValidationException::withMessages(['webhook_url' => __('slack::messages.validation.webhook_required')]);
            }
            if ($url !== '' && ! WebhookUrl::isValid($url)) {
                throw ValidationException::withMessages(['webhook_url' => __('slack::messages.validation.webhook_invalid')]);
            }
            if ($url !== '') {
                $out['webhook_url'] = $url;
            }
            $out['slack_channel'] = null;

            return $out;
        }

        $connection = isset($data['connection_id']) ? Connection::query()->forOrganization($org)->find((int) $data['connection_id']) : null;
        if ($connection === null || $connection->botToken() === null) {
            throw ValidationException::withMessages(['connection_id' => __('slack::messages.validation.bot_required')]);
        }
        if (empty($data['slack_channel'])) {
            throw ValidationException::withMessages(['slack_channel' => __('slack::messages.validation.channel_required')]);
        }

        $out['slack_channel'] = $data['slack_channel'];
        $out['webhook_url'] = null;

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateRule(Request $request, User $user): array
    {
        $org = (int) $user->organization_id;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'channel_id' => ['required', 'integer', ValidationRule::exists('plg_slack_channels', 'id')->where('organization_id', $org)],
            'events' => ['required', 'array', 'min:1'],
            'events.*' => ['string', ValidationRule::in(EventCatalog::types())],
            'filters' => ['nullable', 'array'],
            'filters.warehouse_ids' => ['nullable', 'array'],
            'filters.warehouse_ids.*' => ['integer'],
            'filters.category_ids' => ['nullable', 'array'],
            'filters.category_ids.*' => ['integer'],
            'filters.min_quantity' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'filters.min_value' => ['nullable', 'numeric', 'min:0', 'max:1000000000'],
            'quiet_start' => ['nullable', 'date_format:H:i', 'required_with:quiet_end'],
            'quiet_end' => ['nullable', 'date_format:H:i', 'required_with:quiet_start'],
            'timezone' => ['nullable', 'string', ValidationRule::in(timezone_identifiers_list())],
            'digest' => ['required', ValidationRule::in(RuleSpec::DIGESTS)],
            'digest_hour' => ['nullable', 'integer', 'min:0', 'max:23'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Filters may only name this organization's warehouses and categories.
        $warehouses = array_values(array_unique(array_map('intval', $data['filters']['warehouse_ids'] ?? [])));
        $categories = array_values(array_unique(array_map('intval', $data['filters']['category_ids'] ?? [])));

        if ($warehouses !== [] && Warehouse::query()->withoutGlobalScopes()->where('organization_id', $org)->whereIn('id', $warehouses)->count() !== count($warehouses)) {
            throw ValidationException::withMessages(['filters.warehouse_ids' => __('slack::messages.validation.unknown_warehouse')]);
        }
        if ($categories !== [] && ProductCategory::query()->withoutGlobalScopes()->where('organization_id', $org)->whereIn('id', $categories)->count() !== count($categories)) {
            throw ValidationException::withMessages(['filters.category_ids' => __('slack::messages.validation.unknown_category')]);
        }

        return [
            'name' => $data['name'],
            'channel_id' => (int) $data['channel_id'],
            'events' => array_values(array_unique($data['events'])),
            'filters' => [
                'warehouse_ids' => $warehouses,
                'category_ids' => $categories,
                'min_quantity' => isset($data['filters']['min_quantity']) ? (int) $data['filters']['min_quantity'] : null,
                'min_value' => isset($data['filters']['min_value']) ? (string) $data['filters']['min_value'] : null,
            ],
            'quiet_start' => $data['quiet_start'] ?? null,
            'quiet_end' => $data['quiet_end'] ?? null,
            'timezone' => QuietHours::validTimezone((string) ($data['timezone'] ?? $user->organization?->timezone ?? 'UTC')),
            'digest' => $data['digest'],
            'digest_hour' => (int) ($data['digest_hour'] ?? 8),
            'is_active' => $request->has('is_active') ? (bool) $data['is_active'] : true,
        ];
    }
}
