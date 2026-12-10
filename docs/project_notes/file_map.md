# File map — nityanand.dev (personal branding site)

PHP 8.1+, no database (JSON storage), no framework. Repo: github.com/nk9278/nityanand.dev, branch `main` = source of truth; Hostinger Git deploy → public_html.

## Root
- `index.php` → the whole public site (single file, ~230 lines). Sections by line:
  - 1–15: setup (private storage path, session, helpers h/readj/writej/csrf/logged — duplicated from bootstrap.php)
  - ~16–35: `$projects` array — 19 portfolio entries [name, slug, url, type, summary, tech, year]
  - ~36–40: `$services` array (4 services)
  - ~41–60: routing `$path`, `$pages`, `$metaMap` (title + meta description per route), `$person` JSON-LD
  - 62 `projectCard()`, 66 `head()` (meta/OG/schema/header nav), 67 `foot()` (footer, WhatsApp/phone/email, mobile bar)
  - ~100–106: `/work/{slug}` project case-study page (`$case` data at ~102)
  - ~107–115: page bodies via `if(!$routeRendered && $path==='...')` — home, about, services, portfolio, agencies, contact, privacy, pricing, thank-you
  - ~116–228: SEO landing pages (`$servicePages`): web-developer-lucknow, website-development, web-app-development, android-app-development, custom-software-development (title, intro, FAQs)
  - ~230: 404 fallback
- `bootstrap.php` → shared helpers + storage constants (STORE, LEADS, AUTH, SETUP_TOKEN_FILE); used by submit.php and admin
- `submit.php` → contact form POST handler (CSRF, honeypot `website`, validation) → saves to leads.json → redirect /thank-you
- `robots.php` → host-aware robots.txt (staging *.hostingersite.com = disallow all); `robots.txt` is rewritten to it
- `.htaccess` → rewrites (/admin, /work/slug, /slug → index.php), security headers, staging noindex header
- `sitemap.xml` → core routes + 19 project URLs (update when routes/projects change)
- `founder-portrait.jpg` / `.webp`, `favicon.svg`, `site.webmanifest` → assets (portrait must stay JPEG at root, CI checks it)
- `README.md`, `DEPLOYMENT.md`, `SEO-IMPLEMENTATION.md` → docs

## assets/
- `style.css` → all styles (black & white editorial)
- `app.js` → mobile menu toggle only
- `founder-portrait.webp` → duplicate portrait

## admin/
- `index.php` → leads admin: first-time setup with one-time token, login, view leads (session 2h)

## Storage (not in repo)
- `../nityanand-private/` (fallback `storage/`): leads.json, admin.json (password hash), admin-setup-token.txt, php-errors.log
- `storage/.htaccess`, `error-logs/.htaccess` → deny direct access

- `docs/.htaccess` → blocks public access to docs/ (project notes)

## CI / tests
- `.github/workflows/php-diagnostic-agent.yml` → PHP 8.1–8.4 lint, required files, portrait JPEG, no debug token/iframes, robots smoke tests
- `tests/router.php` → router for `php -S` built-in server tests
