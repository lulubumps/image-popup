# Security review — v1.0.0
Reference: https://github.com/cloudflare/security-audit-skill

## Scope and threat model
Anonymous frontend visitors; authenticated non-admins; trusted WordPress administrators; media attachments; post metadata; page targeting; asset rendering. No custom HTTP endpoints, raw SQL, external requests, embedded credentials, package dependencies or update mechanism. WordPress itself remains a dependency.

## Controls reviewed in source
- Admin capabilities explicitly restrict campaign CRUD to manage_options.
- Writes require a valid action nonce, capability check and non-autosave/non-revision context.
- Attachment type, status and MIME allowlist; actual upload validation is delegated to WordPress.
- Page IDs verified against published pages; scope and mode allowlisted; duration bounded.
- Contextual escaping, native attachment markup and DOM creation instead of dynamic HTML.
- Public CPT routes and REST exposure disabled; scripts only enqueued for eligible views.
- No visitor tracking or stored identifiers.

## Remaining verification
Runtime privilege/CSRF tests, malformed submissions, actual theme integration, page-cache invalidation, supported PHP/WordPress versions and cross-browser/mobile testing must be validated before production. Static review is not an independent audit or penetration test.
