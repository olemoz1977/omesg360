# v0.1 candidate — explicit file list (not approved for live deployment)
- index.html (existing; backup and compare live)
- assets/portfolio.js (new)
- assets/portfolio.css (new)
- portfolio/index.html (new)
- portfolio/common.php (new)
- portfolio/public.php (new)
- admin/index.php (new)
- admin/style.css (new)

Before staging, confirm paths are unused and protect staging with access control. Create a separate database/user and run docs/portfolio-schema.sql once against it. Put omesg360-content-config.php **outside** document root (parent of actual DOCUMENT_ROOT), permissions restricted; return a PHP array with dsn (mysql:host=...;dbname=...;charset=utf8mb4), user, password, admin_hash (generate with password_hash using PHP CLI or trusted local mechanism; never commit secrets). HTTPS and PHP 8.1+ with PDO MySQL and mbstring required. No web installer. Use distinct database and password for staging. The owner login is one account, password hash in server configuration. No real data in test.
Do not deploy docs, Git metadata or config via public file list. No public_html mirroring, deletion, or root autodispatch. Backup existing target files and database before release; new files tracked explicitly for rollback. Test anonymous API, login, rate limit, CSRF, draft/save, preview, publication, unpublication, archive/restore, concurrent edit conflict, LT/EN and empty state; test existing routes independently. Isolated CI workflow runs a disposable MySQL service and loopback web server; check actual run result before claiming a pass. No Hostinger acceptance test or live deployment performed. Staging configuration must be outside **all** web document roots (including parent site's root).

## Staging release
Build only through the isolated QA workflow. Artifact includes the exact eight deploy paths, checksum manifest and separate INSTALL-ONLY documentation/schema; extract only listed paths to staging, never the entire ZIP into production. See PORTFOLIO_STAGING_HANDOFF.md. Browser images and integration results must be checked before approval. Production requires separate approval and a live inventory.
