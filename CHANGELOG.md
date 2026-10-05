# Changelog

All notable changes to this plugin are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the plugin uses [semantic versioning](https://semver.org/).

## [Unreleased]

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
