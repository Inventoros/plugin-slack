<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Tests\Feature;

use App\Models\Inventory\Supplier;
use App\Models\Purchasing\PurchaseOrder;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Inventoros\Plugins\Slack\Jobs\SendLinkRequest;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Models\UserLink;
use Inventoros\Plugins\Slack\Services\Interactions;
use Inventoros\Plugins\Slack\Slack\BlockKitFormatter;
use Inventoros\Plugins\Slack\Slack\SlackApi;
use Inventoros\Plugins\Slack\Slack\Signature;
use Inventoros\Plugins\Slack\Tests\Concerns\SlackWorld;
use Inventoros\Plugins\Slack\Tests\TestCase;

/**
 * Users who work in the connection's organization through a membership
 * (their home organization is another one) can link their Slack account and
 * act from Slack there; users of another organization without a membership
 * still cannot.
 */
final class OrganizationMembershipTest extends TestCase
{
    use SlackWorld;

    private const RESPONSE_URL = 'https://hooks.slack.com/actions/T0001/111/response';

    private const MEMBERSHIPS = 'App\\Services\\Organizations\\OrganizationMembershipService';

    private Connection $connection;

    private User $secondary;

    private User $outsider;

    protected function setUp(): void
    {
        parent::setUp();

        if (! class_exists(self::MEMBERSHIPS)) {
            $this->markTestSkipped('This core has no organization memberships.');
        }

        Http::fake([
            'hooks.slack.com/*' => Http::response('ok'),
            'slack.com/api/*' => Http::response(['ok' => true]),
        ]);
        $this->connection = $this->botConnection();

        $home = $this->makeOrganization('Globex');
        $this->secondary = $this->makeUser($home, 'admin');
        app(self::MEMBERSHIPS)->add($this->organization->fresh(), $this->secondary, 'admin');
        $this->outsider = $this->makeUser($home, 'admin');
    }

    public function test_a_member_from_another_organization_gets_the_link_direct_message(): void
    {
        (new SendLinkRequest($this->connection->id, $this->secondary->id, 'U0SECOND'))->handle(app(SlackApi::class));

        $dms = $this->slackPosts('chat.postMessage');
        $this->assertCount(1, $dms);
        $this->assertSame('U0SECOND', $dms[0]['channel']);
    }

    public function test_a_user_of_another_organization_without_a_membership_gets_no_link_message(): void
    {
        (new SendLinkRequest($this->connection->id, $this->outsider->id, 'U0OUT'))->handle(app(SlackApi::class));

        $this->assertSame([], $this->slackPosts('chat.postMessage'));
    }

    public function test_a_member_from_another_organization_can_confirm_a_link(): void
    {
        $token = Interactions::linkToken($this->connection, $this->secondary, 'U0SECOND');

        $user = Interactions::confirmLink($this->connection, $token, 'T0001', 'U0SECOND');

        $this->assertNotNull($user);
        $this->assertSame($this->secondary->id, $user->id);
        $this->assertSame($this->organization->id, (int) $user->organization_id, 'the linked user works in the connection organization');
        $this->assertSame($this->secondary->id, UserLink::sole()->user_id);
    }

    public function test_a_user_of_another_organization_without_a_membership_cannot_confirm_a_link(): void
    {
        $token = Interactions::linkToken($this->connection, $this->outsider, 'U0OUT');

        $this->assertNull(Interactions::confirmLink($this->connection, $token, 'T0001', 'U0OUT'));
        $this->assertSame(0, UserLink::count());
    }

    public function test_a_linked_member_from_another_organization_approves_from_slack(): void
    {
        $po = $this->pendingPurchaseOrder();
        $this->link($this->secondary, 'U0SECOND');

        $this->assertNotNull(Interactions::userFor($this->connection, 'T0001', 'U0SECOND'));

        $this->slack($this->click(BlockKitFormatter::APPROVE, json_encode(['t' => 'purchase_order', 'i' => $po->id]), 'U0SECOND'))->assertOk();

        $po->refresh();
        $this->assertSame(PurchaseOrder::APPROVAL_APPROVED, $po->approval_status);
        $this->assertSame($this->secondary->id, $po->approved_by);
        $this->assertNull(auth()->user(), 'the queue worker does not stay signed in');
    }

    public function test_a_linked_user_whose_membership_is_gone_cannot_decide_from_slack(): void
    {
        $po = $this->pendingPurchaseOrder();
        $this->link($this->outsider, 'U0OUT');

        $this->assertNull(Interactions::userFor($this->connection, 'T0001', 'U0OUT'));

        $this->slack($this->click(BlockKitFormatter::APPROVE, json_encode(['t' => 'purchase_order', 'i' => $po->id]), 'U0OUT'))->assertOk();

        $this->assertSame(PurchaseOrder::APPROVAL_PENDING, $po->fresh()->approval_status);
        $reply = $this->slackPosts('hooks.slack.com/actions')[0];
        $this->assertSame('ephemeral', $reply['response_type']);
        $this->assertStringContainsString('/p/slack/account', $reply['text']);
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

    private function link(User $user, string $member): void
    {
        UserLink::create([
            'organization_id' => $this->organization->id, 'connection_id' => $this->connection->id,
            'user_id' => $user->id, 'slack_team_id' => 'T0001', 'slack_user_id' => $member,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function slack(array $payload): TestResponse
    {
        $json = json_encode($payload);
        $body = 'payload='.rawurlencode($json);
        $timestamp = (string) time();

        return $this->call('POST', '/webhooks/plugins/slack/interactions/'.$this->connection->id, ['payload' => $json], [], [], [
            'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
            'HTTP_X_SLACK_REQUEST_TIMESTAMP' => $timestamp,
            'HTTP_X_SLACK_SIGNATURE' => Signature::compute(self::SIGNING_SECRET, $timestamp, $body),
        ], $body);
    }

    /**
     * @return array<string, mixed>
     */
    private function click(string $actionId, string $value, string $member): array
    {
        return [
            'type' => 'block_actions',
            'team' => ['id' => 'T0001'],
            'user' => ['id' => $member, 'team_id' => 'T0001'],
            'trigger_id' => 'trigger-123',
            'response_url' => self::RESPONSE_URL,
            'actions' => [['action_id' => $actionId, 'value' => $value]],
        ];
    }
}
