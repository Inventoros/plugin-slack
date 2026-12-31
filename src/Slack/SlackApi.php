<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Slack;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Inventoros\Plugins\Slack\Notify\DeliveryResult;
use Throwable;

/**
 * The Slack HTTP calls the plugin makes, through Laravel's Http client (so
 * tests fake them with Http::fake(); no test talks to Slack).
 *
 * Tokens and webhook URLs are never logged or put into error messages: an
 * error carries Slack's error code and the HTTP status only.
 */
final class SlackApi
{
    public const API = 'https://slack.com/api/';

    private const TIMEOUT = 10;

    /**
     * chat.postMessage errors worth retrying; every other error is permanent
     * (invalid_auth, token_revoked, channel_not_found, not_in_channel,
     * is_archived, missing_scope, invalid_blocks, msg_too_long, ...).
     */
    private const RETRYABLE = ['ratelimited', 'rate_limited', 'internal_error', 'fatal_error', 'service_unavailable', 'request_timeout'];

    /**
     * @param  array<string, mixed>  $message
     */
    public function postWebhook(string $url, array $message): DeliveryResult
    {
        if (! WebhookUrl::isValid($url)) {
            return DeliveryResult::permanent(null, 'invalid_webhook_url');
        }

        try {
            $response = Http::timeout(self::TIMEOUT)->acceptJson()->asJson()->post($url, $message);
        } catch (ConnectionException) {
            return DeliveryResult::retry(null, 'connection_failed');
        }

        if ($response->successful()) {
            return DeliveryResult::ok($response->status());
        }

        return $this->classifyHttp($response, trim(mb_substr((string) $response->body(), 0, 120)) ?: 'http_error');
    }

    /**
     * @param  array<string, mixed>  $message
     */
    public function postMessage(string $token, string $channel, array $message): DeliveryResult
    {
        try {
            $response = Http::timeout(self::TIMEOUT)
                ->withToken($token)
                ->acceptJson()
                ->asJson()
                ->post(self::API.'chat.postMessage', ['channel' => $channel] + $message);
        } catch (ConnectionException) {
            return DeliveryResult::retry(null, 'connection_failed');
        }

        if (! $response->successful()) {
            return $this->classifyHttp($response, (string) ($response->json('error') ?? 'http_error'));
        }

        if ($response->json('ok') === true) {
            return DeliveryResult::ok($response->status());
        }

        $error = (string) ($response->json('error') ?? 'unknown_error');

        return in_array($error, self::RETRYABLE, true)
            ? DeliveryResult::retry($response->status(), $error, $this->retryAfter($response))
            : DeliveryResult::permanent($response->status(), $error);
    }

    /**
     * auth.test: whether the token works, and which workspace it belongs to.
     *
     * @return array{ok: bool, team_id: ?string, team: ?string, error: ?string}
     */
    public function authTest(string $token): array
    {
        try {
            $response = Http::timeout(self::TIMEOUT)->withToken($token)->acceptJson()->asForm()->post(self::API.'auth.test');
        } catch (ConnectionException) {
            return ['ok' => false, 'team_id' => null, 'team' => null, 'error' => 'connection_failed'];
        }

        return [
            'ok' => $response->json('ok') === true,
            'team_id' => $response->json('team_id'),
            'team' => $response->json('team'),
            'error' => $response->json('ok') === true ? null : (string) ($response->json('error') ?? 'http_'.$response->status()),
        ];
    }

    /**
     * views.open: show a dialog to the member who clicked (needs the
     * trigger_id of that click, valid for three seconds).
     *
     * @param  array<string, mixed>  $view
     */
    public function openView(string $token, string $triggerId, array $view): bool
    {
        try {
            $response = Http::timeout(3)->withToken($token)->acceptJson()->asJson()
                ->post(self::API.'views.open', ['trigger_id' => $triggerId, 'view' => $view]);

            return $response->json('ok') === true;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Answer a click through its response_url (ephemeral notes, or replacing
     * the original message once a request is decided).
     *
     * @param  array<string, mixed>  $message
     */
    public function respond(?string $responseUrl, array $message): bool
    {
        if (! WebhookUrl::isResponseUrl($responseUrl)) {
            return false;
        }

        try {
            return Http::timeout(self::TIMEOUT)->asJson()->post((string) $responseUrl, $message)->successful();
        } catch (Throwable) {
            return false;
        }
    }

    private function classifyHttp(Response $response, string $error): DeliveryResult
    {
        $status = $response->status();

        if ($status === 429 || $status >= 500 || $status === 408) {
            return DeliveryResult::retry($status, $error, $this->retryAfter($response));
        }

        return DeliveryResult::permanent($status, $error);
    }

    private function retryAfter(Response $response): ?int
    {
        $header = trim((string) $response->header('Retry-After'));

        if ($header === '') {
            return null;
        }
        if (is_numeric($header)) {
            return max(1, (int) ceil((float) $header));
        }

        try {
            $at = CarbonImmutable::createFromFormat('D, d M Y H:i:s \G\M\T', $header, 'UTC');
        } catch (Throwable) {
            return null;
        }

        return $at === null ? null : max(1, (int) ceil(CarbonImmutable::now()->diffInSeconds($at, false)));
    }
}
