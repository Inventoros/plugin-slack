<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Tests\Feature;

use App\Models\Inventory\Supplier;
use App\Models\Purchasing\PurchaseOrder;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Models\UserLink;
use Inventoros\Plugins\Slack\Services\Interactions;
use Inventoros\Plugins\Slack\Slack\BlockKitFormatter;
use Inventoros\Plugins\Slack\Slack\Signature;
use Inventoros\Plugins\Slack\Tests\Concerns\SlackWorld;
use Inventoros\Plugins\Slack\Tests\TestCase;

/**
 * Approve and reject buttons: signed Slack requests only, the clicking
 * member must be linked (and confirmed by that member) to an Inventoros
 * user, and the decision runs as that user through the core ApprovalService
 * with its permission and self-approval rules.
 */
final class InteractionTest extends TestCase
{
    use SlackWorld;

    private const RESPONSE_URL = 'https://hooks.slack.com/actions/T0001/111/response';

    private Connection $connection;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            'hooks.slack.com/*' => Http::response('ok'),
            'slack.com/api/*' => Http::response(['ok' => true]),
        ]);
        $this->connection = $this->botConnection();
    }

    private function pendingPurchaseOrder(): PurchaseOrder
    {
        $supplier = Supplier::create(['organization_id' => $this->organization->id, 'name' => 'Bolt Supply', 'is_active' => true]);

        return PurchaseOrder::create([
            'organization_id' => $this->organization->id,
            'supplier_id' => $supplier->id,
            'created_by' => $this->member->id,
            'po_number' => 'PO-'.random_int(1000, 9999),
            'status' => PurchaseOrder::STATUS_DRAFT,
            'approval_status' => PurchaseOrder::APPROVAL_PENDING,
            'approval_requested_by' => $this->member->id,
            'approval_requested_at' => now(),
            'order_date' => now(),
            'subtotal' => 500, 'tax' => 0, 'shipping' => 0, 'total' => 500,
            'currency' => 'USD',
        ]);
    }

    private function link(User $user, string $member = 'U0ADMIN'): void
    {
        UserLink::create([
            'organization_id' => $this->organization->id, 'connection_id' => $this->connection->id,
            'user_id' => $user->id, 'slack_team_id' => 'T0001', 'slack_user_id' => $member,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function slack(array $payload, ?int $timestamp = null, ?string $secret = null, ?Connection $connection = null): TestResponse
    {
        $json = json_encode($payload);
        $body = 'payload='.rawurlencode($json);
        $timestamp = (string) ($timestamp ?? time());
        $signature = Signature::compute($secret ?? self::SIGNING_SECRET, $timestamp, $body);

        return $this->call('POST', '/webhooks/plugins/slack/interactions/'.($connection ?? $this->connection)->id, ['payload' => $json], [], [], [
            'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
            'HTTP_X_SLACK_REQUEST_TIMESTAMP' => $timestamp,
            'HTTP_X_SLACK_SIGNATURE' => $signature,
        ], $body);
    }

    /**
     * @return array<string, mixed>
     */
    private function click(string $actionId, string $value, string $member = 'U0ADMIN', string $team = 'T0001'): array
    {
        return [
            'type' => 'block_actions',
            'team' => ['id' => $team],
            'user' => ['id' => $member, 'team_id' => $team],
            'trigger_id' => 'trigger-123',
            'response_url' => self::RESPONSE_URL,
            'actions' => [['action_id' => $actionId, 'value' => $value]],
        ];
    }

    private function approveValue(PurchaseOrder $po): string
    {
        return json_encode(['t' => 'purchase_order', 'i' => $po->id]);
    }

    /**
     * @return array<int, Request>
     */
    private function responses(): array
    {
        return $this->slackPosts('hooks.slack.com/actions');
    }

    public function test_a_linked_approver_approves_from_slack_as_their_inventoros_user(): void
    {
        $po = $this->pendingPurchaseOrder();
        $this->link($this->admin);

        $this->slack($this->click(BlockKitFormatter::APPROVE, $this->approveValue($po)))->assertOk();

        $po->refresh();
        $this->assertSame(PurchaseOrder::APPROVAL_APPROVED, $po->approval_status);
        $this->assertSame($this->admin->id, $po->approved_by);
        $this->assertCount(1, $this->responses());
        $this->assertNull(auth()->user(), 'the queue worker does not stay signed in');
    }

    public function test_an_unlinked_member_is_told_to_link_and_nothing_is_decided(): void
    {
        $po = $this->pendingPurchaseOrder();

        $this->slack($this->click(BlockKitFormatter::APPROVE, $this->approveValue($po), 'U0STRANGER'))->assertOk();

        $this->assertSame(PurchaseOrder::APPROVAL_PENDING, $po->fresh()->approval_status);
        $reply = $this->responses()[0];
        $this->assertSame('ephemeral', $reply['response_type']);
        $this->assertStringContainsString('/p/slack/account', $reply['text']);
    }

    public function test_the_linked_users_own_permissions_apply(): void
    {
        $po = $this->pendingPurchaseOrder();
        $outsider = $this->makeUser($this->organization, 'member');
        $this->link($outsider, 'U0NOPERM');

        $this->slack($this->click(BlockKitFormatter::APPROVE, $this->approveValue($po), 'U0NOPERM'))->assertOk();

        $this->assertSame(PurchaseOrder::APPROVAL_PENDING, $po->fresh()->approval_status);
        $this->assertSame('ephemeral', $this->responses()[0]['response_type']);
    }

    public function test_the_requester_cannot_approve_their_own_request_from_slack(): void
    {
        $po = $this->pendingPurchaseOrder();
        $this->member->roles()->syncWithoutDetaching([
            \App\Models\Role::create(['slug' => 'po-approver', 'name' => 'PO approver', 'is_system' => false, 'organization_id' => $this->organization->id,
                'permissions' => ['view_purchase_orders', 'approve_purchase_orders']])->id,
        ]);
        $this->link($this->member, 'U0REQUESTER');

        $this->slack($this->click(BlockKitFormatter::APPROVE, $this->approveValue($po), 'U0REQUESTER'))->assertOk();

        $this->assertSame(PurchaseOrder::APPROVAL_PENDING, $po->fresh()->approval_status);
    }

    public function test_reject_asks_for_a_reason_then_rejects_with_it(): void
    {
        $po = $this->pendingPurchaseOrder();
        $this->link($this->admin);

        $this->slack($this->click(BlockKitFormatter::REJECT, $this->approveValue($po)))->assertOk();

        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'views.open') && $r['trigger_id'] === 'trigger-123');
        $this->assertSame(PurchaseOrder::APPROVAL_PENDING, $po->fresh()->approval_status);

        $submission = [
            'type' => 'view_submission',
            'team' => ['id' => 'T0001'],
            'user' => ['id' => 'U0ADMIN', 'team_id' => 'T0001'],
            'view' => [
                'callback_id' => 'inventoros_reject',
                'private_metadata' => json_encode(['t' => 'purchase_order', 'i' => $po->id, 'r' => self::RESPONSE_URL]),
                'state' => ['values' => ['reason' => ['reason' => ['value' => 'Supplier price is wrong']]]],
            ],
        ];
        $this->slack($submission)->assertOk();

        $po->refresh();
        $this->assertSame(PurchaseOrder::APPROVAL_REJECTED, $po->approval_status);
        $this->assertSame('Supplier price is wrong', $po->approval_notes);
    }

    public function test_requests_without_a_valid_signature_are_refused(): void
    {
        $po = $this->pendingPurchaseOrder();
        $this->link($this->admin);
        $click = $this->click(BlockKitFormatter::APPROVE, $this->approveValue($po));

        $this->slack($click, secret: 'ffffffffffffffffffffffffffffffff')->assertStatus(401);
        $this->slack($click, timestamp: time() - 600)->assertStatus(401);
        $this->call('POST', '/webhooks/plugins/slack/interactions/'.$this->connection->id, ['payload' => json_encode($click)])->assertStatus(401);

        $this->assertSame(PurchaseOrder::APPROVAL_PENDING, $po->fresh()->approval_status);
    }

    public function test_a_replayed_request_is_ignored(): void
    {
        $this->link($this->admin);
        $po = $this->pendingPurchaseOrder();
        $click = $this->click(BlockKitFormatter::APPROVE, $this->approveValue($po));
        $time = time();

        $this->slack($click, $time)->assertOk();
        $this->slack($click, $time)->assertOk();

        $this->assertCount(1, $this->responses());
    }

    public function test_requests_from_another_workspace_or_a_non_interactive_connection_are_refused(): void
    {
        $po = $this->pendingPurchaseOrder();
        $this->link($this->admin);

        $this->slack($this->click(BlockKitFormatter::APPROVE, $this->approveValue($po), 'U0ADMIN', 'T0OTHER'))->assertForbidden();

        $this->connection->update(['interactive' => false]);
        $this->slack($this->click(BlockKitFormatter::APPROVE, $this->approveValue($po)))->assertNotFound();

        $this->assertSame(PurchaseOrder::APPROVAL_PENDING, $po->fresh()->approval_status);
    }

    public function test_another_organizations_request_cannot_be_decided_through_this_connection(): void
    {
        $other = $this->makeOrganization('Globex');
        $supplier = Supplier::create(['organization_id' => $other->id, 'name' => 'Globex Supply', 'is_active' => true]);
        $theirs = PurchaseOrder::create([
            'organization_id' => $other->id, 'supplier_id' => $supplier->id, 'po_number' => 'PO-G1',
            'status' => PurchaseOrder::STATUS_DRAFT, 'approval_status' => PurchaseOrder::APPROVAL_PENDING,
            'order_date' => now(), 'subtotal' => 5, 'tax' => 0, 'shipping' => 0, 'total' => 5, 'currency' => 'USD',
        ]);
        $this->link($this->admin);

        $this->slack($this->click(BlockKitFormatter::APPROVE, $this->approveValue($theirs)))->assertOk();

        $this->assertSame(PurchaseOrder::APPROVAL_PENDING, $theirs->fresh()->approval_status);
    }

    public function test_linking_is_confirmed_by_the_slack_member_in_a_direct_message(): void
    {
        $this->actingAs($this->member)
            ->post('/p/slack/actions/links', ['connection_id' => $this->connection->id, 'member' => 'U0MEMBER'])
            ->assertSessionHas('success');

        $dm = collect(Http::recorded())->map(fn ($pair) => $pair[0])->first(fn (Request $r) => str_contains($r->url(), 'chat.postMessage'));
        $this->assertNotNull($dm);
        $this->assertSame('U0MEMBER', $dm['channel']);
        $token = collect($dm['blocks'])->firstWhere('type', 'actions')['elements'][0]['value'];
        $this->assertSame(0, UserLink::count(), 'nothing is linked before the member confirms');

        // Someone else clicking the same button links nothing.
        $this->slack($this->click(Interactions::LINK_CONFIRM, $token, 'U0ATTACKER'))->assertOk();
        $this->assertSame(0, UserLink::count());

        $this->slack($this->click(Interactions::LINK_CONFIRM, $token, 'U0MEMBER'))->assertOk();

        $link = UserLink::sole();
        $this->assertSame($this->member->id, $link->user_id);
        $this->assertSame('U0MEMBER', $link->slack_user_id);
        $this->assertSame('T0001', $link->slack_team_id);
    }

    public function test_a_link_token_for_another_connection_or_an_expired_one_links_nothing(): void
    {
        $other = $this->botConnection(attributes: ['name' => 'Second app']);
        $token = Interactions::linkToken($other, $this->member, 'U0MEMBER');

        $this->assertNull(Interactions::confirmLink($this->connection, $token, 'T0001', 'U0MEMBER'));
        $this->assertNull(Interactions::confirmLink($this->connection, 'garbage', 'T0001', 'U0MEMBER'));

        $expired = Interactions::linkToken($this->connection, $this->member, 'U0MEMBER');
        $this->travel(31)->minutes();
        $this->assertNull(Interactions::confirmLink($this->connection, $expired, 'T0001', 'U0MEMBER'));
    }

    public function test_users_can_unlink_only_their_own_link_unless_they_manage_slack(): void
    {
        $this->link($this->admin, 'U0ADMIN');
        $adminLink = UserLink::sole();

        $this->actingAs($this->member)->delete("/p/slack/actions/links/{$adminLink->id}")->assertForbidden();
        $this->assertNotNull($adminLink->fresh());

        $this->actingAs($this->admin)->delete("/p/slack/actions/links/{$adminLink->id}")->assertSessionHas('success');
        $this->assertNull($adminLink->fresh());
    }
}
