# OMESG360 platform v0.1 — development specification

Status: design, not deployed. Production main and Hostinger untouched.

## Public website
Preserve the current hero, philosophy, navigation style, Neoptimize chaos, Leadership 360, about, and contact. Add a results-first section after the philosophy; only published results appear. Add a practice/catalog section with only explicitly published resources. Do not advertise unfinished VSM or PDTV as available. Preserve existing routes and languages. Add LT/EN navigation to new sections when content exists.

## Content administration
Proposed /admin/ for the site owner, independent of PDTV and other tool accounts. First deliver results/case studies; reuse typed content records for tools, methods, forms and standards later. One case record supplies both summary card and detail page. Each record has stable ID, category/type, LT and EN text, ordering, featured flag, optional public resource URL, draft version, published snapshot, timestamps and archive/unpublish. Editing a draft does not change public content; publication explicitly replaces the published snapshot. Public endpoints return only published fields. Missing translations are not presented as complete translations.
Case fields: title, result highlight (optional), summary, initial situation, personal contribution, actual changes, measured result, measurement period and basis (where applicable), sustainability, optional approved public visual. Distinguish observed issue, proposal, implemented change and verified result; never imply identified loss was recovered. Require manual factual and confidentiality approval before publishing. Do not publish real customer/employer information or source evidence by default.
Media uploads, private evidence and reusable document library are later increments, not prerequisites for first text-only editor.

## 2rasi Praktika
Keep canonical https://2rasi.com/praktika/ and the existing repository, Worker/D1 and WebAuthn RP unchanged. Its own architecture uses discoverable passkeys scoped to 2rasi.com, server-verified progression, a versioned scenario engine and LT pilot. Do not duplicate or migrate accounts, progress, scenarios or databases. OMESG360 can describe and link to the external training tool (once approved for publication). Link specific exercises only when stable deep links exist; no iframe or cross-domain credential sharing. Keep pilot noindex status and visibility until the owner authorizes launch. Production/operations scenarios can complement OMESG360 methods without moving the simulator. Leadership 360 stays in its current place.

## Security and deployment
Use separate MySQL schema/database and scoped user for site content; never reuse PDTV credentials or store secrets in Git. Secure server-side authenticated admin, password hashing, session rotation, CSRF, rate limiting, output escaping, private backups, no public draft/media access. Avoid building a global identity system prematurely.
Keep Hostinger root auto-deploy disabled (previous full-root overwrite incident). Develop on omesg360-platform, isolated staging with independent data. Before production: compare live managed files with Git, approved explicit file manifest, backup of exactly those files (and database for schema changes), no recursive mirror/delete of public_html, post-deploy verification and rollback. Preserve PDTV, VSM, Leadership 360 and other existing paths. Do not change production configuration or enable deploy until authorized.
Staging access and safe file-level Hostinger deployment capability are not yet verified.

## Acceptance
1. Existing layout/links and LT/EN preserved.
2. Owner can add, edit, preview, publish, reorder and unpublish a case without editing HTML.
3. Anonymous visitors cannot see drafts, admin endpoints or private evidence.
4. Editing a published record leaves old public snapshot until explicit republish.
5. Result cards and details are generated from the same record; empty sections remain hidden.
6. 2rasi account and learning flow remain unchanged.
7. Only approved paths are changed at deployment, restore tested.
