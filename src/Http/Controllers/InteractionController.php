<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Inventoros\Plugins\Slack\Jobs\HandleApprovalAction;
use Inventoros\Plugins\Slack\Jobs\RespondToSlack;
use Inventoros\Plugins\Slack\Models\Connection;
use Inventoros\Plugins\Slack\Services\Interactions;
use Inventoros\Plugins\Slack\Slack\BlockKitFormatter;
use Inventoros\Plugins\Slack\Slack\Signature;
use Inventoros\Plugins\Slack\Slack\SlackApi;
use Inventoros\Plugins\Slack\Slack\WebhookUrl;
use Inventoros\Plugins\Slack\Support\Background;

/**
 * POST /webhooks/plugins/slack/interactions/{connection}: Slack's
 * interactivity Request URL for one connection.
 *
 * Nothing is read from the payload before the request signature is checked
 * against that connection's signing secret (and the five-minute timestamp
 * window). A signature seen before is acknowledged and ignored. The
 * workspace must be the connection's. Decisions are queued
 * (HandleApprovalAction) so Slack gets its answer at once; only opening the
 * reject dialog happens inline, because Slack's trigger_id expires in three
 * seconds.
 */
final class InteractionController extends Controller
{
    public function __invoke(Request $request, int $connection, SlackApi $slack): Response|JsonResponse
    {
        $model = Connection::query()->find($connection);

        if ($model === null || ! $model->acceptsInteractions()) {
            return response('', 404);
        }

        $signature = $request->header('X-Slack-Signature');
        if (! Signature::verify((string) $model->signingSecret(), $request->header('X-Slack-Request-Timestamp'), $request->getContent(), $signature)) {
            return response('', 401);
        }

        if (! Cache::add('plg:slack:replay:'.sha1((string) $signature), 1, Signature::TOLERANCE_SECONDS * 2)) {
            return response('', 200);
        }

        $payload = json_decode((string) $request->input('payload', ''), true);
        if (! is_array($payload)) {
            return response('', 400);
        }

        $team = (string) ($payload['team']['id'] ?? $payload['user']['team_id'] ?? '');
        $member = (string) ($payload['user']['id'] ?? '');

        if ($team === '' || $member === '' || ($model->team_id !== null && $model->team_id !== $team)) {
            return response('', 403);
        }

        return match ($payload['type'] ?? null) {
            'block_actions' => $this->blockAction($model, $payload, $team, $member, $slack),
            'view_submission' => $this->viewSubmission($model, $payload, $team, $member),
            default => response('', 200),
        };
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function blockAction(Connection $connection, array $payload, string $team, string $member, SlackApi $slack): Response
    {
        $action = $payload['actions'][0] ?? [];
        $actionId = (string) ($action['action_id'] ?? '');
        $responseUrl = isset($payload['response_url']) && WebhookUrl::isResponseUrl($payload['response_url']) ? (string) $payload['response_url'] : null;

        if ($actionId === Interactions::LINK_CONFIRM) {
            $user = Interactions::confirmLink($connection, (string) ($action['value'] ?? ''), $team, $member);

            if ($responseUrl !== null) {
                Background::dispatch(new RespondToSlack($responseUrl, [
                    'replace_original' => true,
                    'text' => $user !== null
                        ? __('slack::messages.link.done', ['name' => $user->name])
                        : __('slack::messages.link.invalid'),
                ]));
            }

            return response('', 200);
        }

        if (! in_array($actionId, [BlockKitFormatter::APPROVE, BlockKitFormatter::REJECT], true)) {
            return response('', 200);
        }

        $value = json_decode((string) ($action['value'] ?? ''), true);
        $type = is_array($value) ? (string) ($value['t'] ?? '') : '';
        $id = is_array($value) ? (int) ($value['i'] ?? 0) : 0;

        if ($type === '' || $id <= 0) {
            return response('', 200);
        }

        if ($actionId === BlockKitFormatter::APPROVE) {
            Background::dispatch(new HandleApprovalAction($connection->id, $team, $member, $type, $id, 'approve', null, $responseUrl));

            return response('', 200);
        }

        if (Interactions::userFor($connection, $team, $member) === null) {
            if ($responseUrl !== null) {
                Background::dispatch(new RespondToSlack($responseUrl, HandleApprovalAction::ephemeral(
                    __('slack::messages.interactive.not_linked', ['url' => HandleApprovalAction::accountUrl()])
                )));
            }

            return response('', 200);
        }

        $slack->openView((string) $connection->botToken(), (string) ($payload['trigger_id'] ?? ''), Interactions::rejectView($type, $id, $responseUrl));

        return response('', 200);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function viewSubmission(Connection $connection, array $payload, string $team, string $member): Response|JsonResponse
    {
        $view = (array) ($payload['view'] ?? []);

        if (($view['callback_id'] ?? null) !== 'inventoros_reject') {
            return response('', 200);
        }

        $meta = json_decode((string) ($view['private_metadata'] ?? ''), true);
        $reason = trim((string) ($view['state']['values']['reason']['reason']['value'] ?? ''));

        if ($reason === '') {
            return response()->json(['response_action' => 'errors', 'errors' => ['reason' => __('slack::messages.interactive.reason_required')]]);
        }

        if (is_array($meta) && isset($meta['t'], $meta['i'])) {
            $responseUrl = isset($meta['r']) && WebhookUrl::isResponseUrl($meta['r']) ? (string) $meta['r'] : null;
            Background::dispatch(new HandleApprovalAction($connection->id, $team, $member, (string) $meta['t'], (int) $meta['i'], 'reject', mb_substr($reason, 0, 1000), $responseUrl));
        }

        return response('', 200);
    }
}
