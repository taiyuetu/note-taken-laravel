# Note Taken (Laravel)

A Laravel-based note-taking app with authentication, categories, rich-text editing, file attachments, public sharing, autosave, and dashboard search.

## Features
- User accounts with registration, login, logout, session auth
- Optional invite-code gated registration (`APP_INVITE_CODE`)
- Notes: create, edit, autosave, delete, quick-create
- Rich-text editor powered by Quill
- Syntax-highlighted code blocks with copy buttons on rendered notes
- Categories: create, rename, delete, note counts
- Inline category creation while saving a note
- File attachments (10 MB per file)
- Public/private note toggle
- Public sharing with:
  - Token URL: `/share?token=...`
  - Pretty slug URL: `/my-note-title`
- Share token regeneration
- Dashboard search across title, content, slug, token, and share URL patterns
- Category filtering and pagination
- Light/dark theme toggle (local storage)
- HTML cleaning for stored rich-text content

## Requirements
- PHP 8.2+
- MySQL or MariaDB
- PHP extensions: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `tokenizer`, `xml`

## Local Setup
1. `composer install`
2. Copy `.env.example` to `.env` and set:
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `APP_URL` (example: `http://localhost:8000`)
   - `APP_INVITE_CODE` (optional)
3. Run migrations:
   - `php artisan migrate`
4. Serve:
   - `php artisan serve`

## Deploy to SiteGround (Subdirectory)
1. Upload the project (keep the Laravel structure intact).
2. Point your subdirectory document root to `/public` (recommended).
3. Set `.env`:
   - `APP_URL=https://yourdomain.com/subdirectory`
   - DB credentials
   - `APP_INVITE_CODE` (optional)
4. Ensure these paths are writable:
   - `storage/`
   - `bootstrap/cache/`
5. Run migrations once:
   - `php artisan migrate --force`

## Sharing
- Token URL: `APP_URL/share?token=...`
- Pretty slug URL: `APP_URL/{slug}`
- If pretty URLs are blocked by the host, the token URL always works.

## Attachments
- Stored in `storage/app/attachments`.
- Private downloads require authentication.
- Public downloads are available when the note is public.

## Notes on APP_URL
If public share links point to the wrong domain, scheme, port, or subdirectory, fix `APP_URL` in `.env`.