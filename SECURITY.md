# Security policy

## Supported versions

The latest 1.x release of the Slack plugin receives security fixes.

## Reporting a vulnerability

Please do not open a public issue. Email **security@inventoros.com** with a description, the steps to reproduce and the versions of the plugin and Inventoros you used. We acknowledge reports within three working days and tell you when a fix is released.

## What the plugin guards

- Bot tokens, signing secrets and webhook URLs are encrypted at rest, hidden from model serialization and never sent to the browser (pages get masked values). Errors in the delivery log carry Slack's error code, never a token or URL.
- Webhook URLs (and Slack `response_url` values) are accepted only over https on Slack's webhook hosts, so a saved channel cannot point the server elsewhere.
- Every page and write route checks `slack.manage` or `slack.view_log` on the server; every query is scoped to the user's organization.
- Slack interactivity requests are verified with the app's signing secret (HMAC-SHA256, constant-time compare, five-minute window) before the payload is read; replays and other workspaces are refused.
- A Slack member can act only as the Inventoros user they linked, and only after confirming the link in a direct message from the bot. Decisions go through the core approvals service as that user, with its permission, warehouse and self-approval checks.
- User-entered text is escaped in Slack messages, so it cannot mention `@channel`, link or change formatting.
- Hook callbacks never throw into the core request, and nothing waits for Slack inside a web request.
