# Changelog

All notable changes to this plugin are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the plugin uses [semantic versioning](https://semver.org/).

## [Unreleased]

### Fixed

- Delivery retries honour HTTP dates and round fractional Retry-After delays up to a whole second.

- Overnight quiet hours ending in the skipped spring hour no longer delay the following night's messages by an extra hour.

- Daily digests return to the selected local hour on the day after a spring clock change.

## [1.0.2] - 2026-10-07

### Fixed

- Linking a Slack account, the link confirmation message and approving or rejecting from Slack now work for users who belong to the organization through a membership rather than as their home organization (Multi-Company, 3PL operator staff). The decision runs inside the connection's organization. Users who are not members are still refused.

## [1.0.1] - 2026-10-05

### Changed

- Route names are now `plg.slack.*`, and the pages and write actions sit under `/p/slack/` (settings move from `/slack` to `/p/slack`). Newer cores reserve unprefixed URIs for the application and refuse plugins that use them; update bookmarks after upgrading. Buttons in Slack messages sent by 1.0.0 still point at the old addresses. The interactivity Request URL, `/webhooks/plugins/slack/interactions/{connection}`, is unchanged.
- The sidebar items are translated in all 14 languages on cores that translate plugin menu items.

### Fixed

- The pages stayed in English whatever language the user chose: the browser bundle shipped only the English messages. It now ships all 14.
- CI installs the core's dependencies before placing the plugin in `plugins/`, so composer no longer warns about the plugin's classes.

## [1.0.0] - 2026-10-05

### Added

- Slack connections by incoming webhook URL, by bot token (`chat.postMessage`), or both; credentials encrypted and masked; token check with `auth.test`; test messages; channel health.
- Routing rules from event types to channels: low stock (product, variant, warehouse), out of stock, stock adjustments, orders created, approved, shipped and cancelled, purchase orders sent and received, approval requests and decisions, returns requested, shipments delivered, imports finished.
- Filters by warehouse, category, minimum quantity and minimum value; quiet hours; hourly and daily digests, in each rule's time zone.
- Block Kit messages with deep links back to Inventoros; user text escaped.
- Queued delivery that never blocks Inventoros, with exponential backoff, Slack `Retry-After` on 429, a per-channel rate limit, a dead letter, resend and resend all, and a delivery log.
- Duplicate events (a hook fired twice, a retried job) are routed and sent once.
- Optional approve and reject buttons: signed Slack requests, account links confirmed by the Slack member, decisions through the core approvals service as the linked user.
- Permissions `slack.manage` and `slack.view_log`, with an Edit Settings fallback on older cores.
- `slack:flush` (every minute) and `slack:prune` (daily).
- Translations in the 14 languages Inventoros ships.
- Tests on SQLite, PostgreSQL and MySQL, browser tests of the pages, and the install-from-ZIP check.
