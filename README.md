# Slack for Inventoros

<img src="assets/icon.svg" alt="" width="64" height="64" align="right">

Send inventory notifications from Inventoros to Slack channels. Share low-stock events, orders, approvals and stock adjustments where your team already follows operational updates.

Set rules for the events you want to send and the channels that should receive them. Keep notification choices tied to the inventory work your team needs to follow.

An Inventoros Official plugin. Free and open source (AGPL-3.0-or-later).

![Channels and Slack apps](docs/screenshots/channels.png)

## Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Install](#install)
- [Set up Slack](#set-up-slack)
- [Permissions](#permissions)
- [Compatibility](#compatibility)
- [FAQ](#faq)
- [Develop and test](#develop-and-test)
- [License](#license)

## Features

- **Two ways to connect**: Slack incoming webhook URLs, a Slack app's bot token (`chat.postMessage`), or both. Tokens, signing secrets and webhook URLs are encrypted and never sent to the browser.
- **Rules**: route each event type to a channel. Events: low stock (product, variant and per warehouse), out of stock, stock adjustments, orders created, approved, shipped and cancelled, purchase orders sent and received, approval requests and decisions, returns requested, shipments delivered, imports finished.
- **Filters**: warehouse, category, minimum quantity and minimum value (for example, only adjustments of 50 units or 500 in value).
- **Quiet hours** and **digests**: hold messages overnight, or batch them into an hourly or daily summary, in each rule's time zone.
- **Block Kit messages** with the key facts and a button back to the record in Inventoros.
- **Approve and reject from Slack** (optional): signed Slack requests, account links confirmed by the Slack member, and the user's own Inventoros permissions.
- **Reliable delivery**: queued, never slowing Inventoros down; retries with backoff and Slack's `Retry-After`; a per-channel rate limit; a delivery log with a dead letter and resend.
- Test messages, channel health, and the 14 languages Inventoros ships.

## Screenshots

| Rules | Editing a rule |
|-------|----------------|
| ![Rules](docs/screenshots/rules.png) | ![Rule editor](docs/screenshots/edit-rule.png) |

| Delivery log | My Slack account |
|--------------|------------------|
| ![Delivery log](docs/screenshots/delivery-log.png) | ![Account linking](docs/screenshots/account.png) |

## Install

From the marketplace: **Plugins > Marketplace > Slack > Install**, then **Activate**.

From a release: download `slack-X.Y.Z.zip` from the [releases](https://github.com/Inventoros/plugin-slack/releases), upload it in **Plugins**, then activate it.

Activation creates the plugin's tables (`plg_slack_*`). Two scheduled commands run from the Inventoros scheduler: `slack:flush` every minute (digests, quiet hours, retries) and `slack:prune` daily. Messages are sent by the queue worker; with the `sync` queue driver they are sent after the page response.

Deleting the plugin drops its tables and removes its permissions from roles. Inventoros data is never touched.

## Set up Slack

The short version (the full guide, with the Slack app manifest, is in [docs/SETUP.md](docs/SETUP.md)):

1. **Webhook only**: in a Slack app, turn on Incoming Webhooks, add one to a channel and paste the URL in **Slack > Add channel**.
2. **Bot**: install a Slack app with the `chat:write` scope, add it in **Slack > Add Slack app** with its bot token, invite it to a channel and add a **Bot channel**.
3. Click **Send test** on the channel.
4. Open **Rules**, choose events, filters and timing.
5. **Approvals from Slack** (optional): add the app's signing secret, tick **Approve and reject from Slack**, paste the **Interactivity request URL** into the Slack app, and have each approver link their account under **My Slack account**.

## Permissions

| Permission | Allows |
|------------|--------|
| `slack.manage` (Manage Slack) | Apps, channels, rules, test messages, resending failed deliveries |
| `slack.view_log` (View the Slack delivery log) | The delivery log, read only |

Every signed-in user can link their own Slack account. Approving from Slack needs no plugin permission: it runs as the linked user through the core approvals service, so that user's `approve_*` permission, warehouse access and the self-approval rule apply exactly as on the web. On Inventoros versions without plugin permissions, both fall back to **Edit Settings**.

## Compatibility

- On cores with organization memberships (Inventoros#257) members who joined from another organization are included; older cores use the home organization only.
- Inventoros 2.0.0 or newer, PHP 8.4 or newer.
- Approval requests and decisions for purchase orders, stock adjustments and transfers, and finished imports, use the `approval_requested`, `approval_decided` and `import_finished` hooks added in [Inventoros#252](https://github.com/Inventoros/Inventoros/pull/252). On older cores the plugin installs and runs; those rules wait for the update and the pages say so. Sales order approvals and every other event work on all 2.0 cores.
- The [Notify layer](docs/NOTIFY.md) (rules, digests, quiet hours, delivery log, retries) is shared by design with the Microsoft Teams plugin.
- Routes follow the plugin route namespace: names `plg.slack.*`, pages and actions under `/p/slack/` (settings at `/p/slack`, rules at `/p/slack/rules`, the delivery log at `/p/slack/log`, your account link at `/p/slack/account`). Version 1.0.0 used `/slack/...`; buttons in Slack messages sent before the upgrade still point there, so open the page from the sidebar instead. The interactivity Request URL, `/webhooks/plugins/slack/interactions/{connection}`, is unchanged.
- The sidebar items are translated on cores that translate plugin menu items (`label_key`), and the pages ship all 14 languages in the browser bundle.

## FAQ

**Will a Slack outage slow Inventoros down?** No. Hooks only queue work; nothing waits for Slack, and failed messages retry in the background.

**The same alert fired twice. Will Slack get it twice?** No. Each event has a dedupe key; a repeated hook or a retried job routes it once.

**What happens to messages during quiet hours?** They are held and sent when quiet hours end: one held message as itself, several as one digest.

**A channel shows "failed in a row".** Open the delivery log for the reason (for example `no_service` when a webhook was removed in Slack). Fix the channel, then **Resend** or **Resend all failed**.

**Can someone approve as another user?** No. Requests must carry a valid Slack signature from the connected workspace, and a Slack member is linked to an Inventoros user only after that member confirms it in a direct message from the bot.

## Develop and test

```bash
cd ui && npm ci && npm run build && cd ..
cp -r . /path/to/inventoros/plugins/slack
cd /path/to/inventoros && composer install
vendor/bin/phpunit -c plugins/slack/phpunit.xml        # also phpunit.mysql.xml, phpunit.pgsql.xml
```

Slack is never called in tests: HTTP is faked. Browser tests and screenshots: see `e2e/playwright.config.ts`. Conventions: [docs/CONVENTIONS.md](docs/CONVENTIONS.md). Contributions: [CONTRIBUTING.md](CONTRIBUTING.md). Security: [SECURITY.md](SECURITY.md).

## License

AGPL-3.0-or-later. See [LICENSE](LICENSE).
