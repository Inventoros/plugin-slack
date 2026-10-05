# Setting up Slack

This guide connects Inventoros to a Slack workspace. Pick the parts you need:

| You want | You need |
|----------|----------|
| Messages in one or two channels | An incoming webhook per channel |
| Messages in any channel the app is invited to | A Slack app with a bot token |
| Approve and reject buttons | A Slack app with a bot token, its signing secret, and interactivity |

## Contents

1. [Create the Slack app](#1-create-the-slack-app)
2. [Incoming webhooks](#2-incoming-webhooks)
3. [Bot channels](#3-bot-channels)
4. [Rules](#4-rules)
5. [Approve and reject from Slack](#5-approve-and-reject-from-slack)
6. [Delivery, retries and the log](#6-delivery-retries-and-the-log)
7. [Troubleshooting](#7-troubleshooting)

## 1. Create the Slack app

Go to <https://api.slack.com/apps>, **Create New App > From an app manifest**, pick the workspace and paste this manifest. Replace the request URL host with your Inventoros address and the number with the connection id Inventoros shows after step 3 (you can paste it later).

```yaml
display_information:
  name: Inventoros
  description: Inventory notifications from Inventoros
features:
  bot_user:
    display_name: Inventoros
    always_online: true
oauth_config:
  scopes:
    bot:
      - chat:write
      - chat:write.public
      - incoming-webhook
settings:
  interactivity:
    is_enabled: true
    request_url: https://inventory.example.com/webhooks/plugins/slack/interactions/1
  org_deploy_enabled: false
  socket_mode_enabled: false
  token_rotation_enabled: false
```

- `chat:write` lets the bot post to channels it was invited to, and send the account-link confirmation by direct message.
- `chat:write.public` lets it post to public channels without an invitation (optional).
- `incoming-webhook` gives you webhook URLs when installing (optional).

Install the app to the workspace (**Install App**).

## 2. Incoming webhooks

1. In the Slack app: **Incoming Webhooks > Add New Webhook to Workspace**, choose a channel, copy the URL (`https://hooks.slack.com/services/...`).
2. In Inventoros: **Slack > Add channel**, type **Incoming webhook**, paste the URL.
3. **Send test**. The result shows in the delivery log and in the channel's health.

Only `https://hooks.slack.com/services/...` (and `hooks.slack-gov.com`) URLs are accepted. The URL is stored encrypted and shown masked.

## 3. Bot channels

1. In the Slack app: **OAuth & Permissions**, copy the **Bot User OAuth Token** (`xoxb-...`).
2. In Inventoros: **Slack > Add Slack app**, paste the token. Inventoros checks it with `auth.test` in the background and shows the workspace name.
3. In Slack, invite the app to the channel (`/invite @Inventoros`) unless you granted `chat:write.public`.
4. In Inventoros: **Add channel**, type **Bot channel**, choose the app and type the channel ID (`C0123ABC`, from the channel's details) or name.
5. **Send test**.

## 4. Rules

**Slack > Rules > Add rule**:

- **Events**: any of the event types. One rule can cover several.
- **Filters**: warehouses, categories, minimum quantity, minimum value. A filter applies only to the events that carry that information; for example a minimum quantity limits stock adjustments and orders, not low-stock alerts. An event without a warehouse (a product-wide low-stock alert) does not pass a warehouse filter.
- **Send**: each event at once, an hourly digest (on the hour), or a daily digest at the hour you choose.
- **Quiet hours**: events in the window are held and sent when it ends. Windows may cross midnight.
- **Time zone**: digests and quiet hours follow the rule's time zone (the organization's by default).

Several rules can match one event; each sends its own message. The same event is never sent twice by one rule.

## 5. Approve and reject from Slack

1. In the Slack app: **Basic Information > App Credentials**, copy the **Signing Secret**.
2. In Inventoros: edit the Slack app, paste the signing secret, tick **Approve and reject from Slack**, save.
3. Copy the **Interactivity request URL** shown in the Slack apps table into the Slack app: **Interactivity & Shortcuts > Request URL**.
4. Route **Approval requested** to a channel of that app (a bot channel, or a webhook channel that names the app).
5. Each approver opens **Slack > My Slack account**, enters their Slack member ID (Slack profile > three dots > Copy member ID) and confirms the direct message the bot sends them.

How it stays safe:

- Every request from Slack must carry a valid signature for the app's signing secret, within five minutes; a replayed request is ignored; requests from another workspace are refused.
- A Slack member acts only as the Inventoros user they linked, and the link exists only after that member confirmed it in Slack. Typing someone else's member ID sends them a message they can ignore; nothing is linked.
- The decision runs through the core approvals service as that user: their `approve_*` permission, warehouse access, the self-approval rule and "decided once" apply. Rejecting asks for a reason, as the web does.
- Unlinked members, or members without permission, get a private message saying why, and nothing changes.

## 6. Delivery, retries and the log

- Hooks queue the work; Slack is called by the queue worker (after the response with the `sync` driver).
- Transient failures (429, 5xx, timeouts) retry after 30 s, 2 min, 8 min, 32 min and then hourly, six attempts in all. On 429 the plugin waits exactly as long as Slack's `Retry-After` asks.
- Permanent failures (`no_service`, `invalid_auth`, `channel_not_found`, `not_in_channel`, invalid payloads) stop at once.
- Failed deliveries stay in the log as **Failed**. Fix the cause, then **Resend** one or **Resend all failed**.
- Each channel has a messages-per-minute limit (Slack allows about one per second per channel); extra messages wait for the next slot without using an attempt.
- `slack:flush` (every minute) sends due digests and held messages and requeues stalled deliveries. `slack:prune` (daily) removes log rows older than 30 days (failed ones after 90).

## 7. Troubleshooting

| Log or health shows | Meaning and fix |
|---------------------|-----------------|
| `no_service`, `invalid_token` (webhook) | The webhook was removed or the app uninstalled. Create a new webhook and edit the channel. |
| `invalid_auth`, `token_revoked`, `account_inactive` | The bot token no longer works. Paste a new one in the Slack app row. |
| `not_in_channel` | Invite the app to the channel, or add `chat:write.public`. |
| `channel_not_found` | Use the channel ID from the channel's details. |
| `rate_limited` / HTTP 429 | Slack asked to slow down; the plugin waits and retries. Lower the channel's messages per minute, or use a digest. |
| Nothing arrives, no log rows | No active rule matches, the channel is off, or the queue worker and scheduler are not running. |
