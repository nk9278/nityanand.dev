# File map — nityanand.dev (personal branding site)

PHP 8.1+, no database (JSON storage), no framework. Repo: github.com/nk9278/nityanand.dev, branch `main` = source of truth; Hostinger Git deploy → public_html.

## Root
- ROUTES: /, /about, /services, /portfolio, /agencies, /contact, /privacy, /pricing, /thank-you, 5 service pages (incl. /web-developer-lucknow = Lucknow hub + areas list), /work/{slug}, /blog, /blog/{slug}, /lucknow/{area}. Unknown → real 404 (status set before head()).
- `index.php` → the whole public site (no session; GA4_ID const at top; wa() builds page-specific WhatsApp links; requires lib/leads.php) (single file, ~230 lines). Sections by line:
  - 1–15: setup (private storage path, session, helpers h/readj/writej/csrf/logged — duplicated from bootstrap.php)
  - ~16–35: `$projects` array — 19 portfolio entries [name, slug, url, type, summary, tech, year]
  - ~36–40: `$services` array (4 services)
  - ~41–60: routing `$path`, `$pages`, `$metaMap` (title + meta description per route, incl. 'blog'), then loads content/blog.php + content/areas.php → `$post`/`$area`, `$routeExists` (404 + no canonical), `$NAP` (single source of name/address/phone), `$person` = @graph Person + ProfessionalService, `crumbs()` BreadcrumbList helper
  - 62 `projectCard()`, ~63 `enquiryForm($dark)` (short form: name, phone, need, message; used on home + contact), `head()` (meta/OG/schema/fonts preload/skip link/nav: Work·Services·About·Contact·WhatsApp), `foot()` (footer, WhatsApp/phone/email, mobile bar)
  - ~68: POST /contact → `lib/leads.php` `nd_handle_enquiry()`
  - ~107: contact page + enquiry form (same fields as 2ndcode.com form; options from ND_* constants)
  - ~100–106: `/work/{slug}` project case-study page (`$case` data at ~102)
  - ~102: HOME — black hero + colour portrait, trust strip, 4 numbered services, 6 projects, 4-step process, FAQ ($homeFaq + FAQPage JSON-LD), dark CTA with form
  - ~107–115: page bodies via `if(!$routeRendered && $path==='...')` — home, about, services, portfolio, agencies, contact, privacy, pricing, thank-you
  - ~116–228: SEO landing pages (`$servicePages`): web-developer-lucknow, website-development, web-app-development, android-app-development, custom-software-development (title, intro, FAQs)
  - end: /blog list, /blog/{slug} (BlogPosting schema + CTA form), /lucknow/{area} (glance table, sections, FAQ, Service schema, CTA form), then 404 fallback
- `bootstrap.php` → shared helpers + storage constants (STORE, LEADS, AUTH, SETUP_TOKEN_FILE); used by submit.php and admin
- `submit.php` → legacy endpoint; just calls `nd_handle_enquiry()` (same as /contact)
- `robots.php` → host-aware robots.txt (staging *.hostingersite.com = disallow all); `robots.txt` is rewritten to it
- `.htaccess` → rewrites (/admin, /work/slug, /slug → index.php), security headers, staging noindex header
- `sitemap.xml` → core routes + 19 project URLs (update when routes/projects change)
- `founder-portrait.jpg` + `.webp` (real photo, 720x900; home uses <picture> webp + jpg fallback with ?v=2 — bump ?v when replacing), `favicon.svg`, `site.webmanifest` → assets (portrait must stay JPEG at root, CI checks it)
- `README.md`, `DEPLOYMENT.md`, `SEO-IMPLEMENTATION.md` → docs

## assets/
- `style.css` → all styles (strict B&W; Inter only, bold headings like the original — user preferred it over the serif; 2026-12-11 refresh block at the end)
- `fonts/` → self-hosted Inter variable woff2 + licence
- `app.js` → mobile menu toggle (closes on link tap / Escape)
- `founder-portrait.webp` → copy of the portrait (720x900)

## content/  (blocked from web)
- `blog.php` → 10 first-person posts: slug => title, desc, date, tag, related, body (HTML). Topics must NOT overlap 2ndcode.com blog (no cost guides / how-to-choose posts).

## tools/  (blocked from web)
- `build-sitemap.php` → regenerates sitemap.xml (with lastmod) from metaMap, projects, blog, areas. RUN after adding pages: `php tools/build-sitemap.php`

## lib/  (blocked from web by lib/.htaccess)
- `leads.php` → enquiry system: form options (ND_BUSINESS_TYPES/ND_TIMELINES/ND_BUDGETS), `nd_handle_enquiry()` (validate, rate limit 5/IP/hr, score hot/warm/cold), saves to leads.json + shared MySQL table `leads` (site='nityanand.dev'), `nd_leads()` for admin (DB, else JSON; syncs JSON→DB). DB login lookup order (`nd_db_config_paths()`): 1) private `db-config.php`, 2) 2ndcode.com's `domains/2ndcode.com/public_html/storage/db-config.php` on the same Hostinger account. `nd_db_status()` shows the reason in admin.
- `db-config.sample.php` → template for the real config (real file only on server: private folder `db-config.php`)

## admin/
- `index.php` → leads admin: first-time setup with one-time token, login, lead inbox from `nd_leads()` (score tag, WhatsApp link, DB status), change login (session 2h)

## Storage (not in repo)
- `../nityanand-private/` (fallback `storage/`): db-config.php (DB creds), leads.json (backup), admin.json (password hash), admin-setup-token.txt, rate_*.txt, db-schema-v1 flag, php-errors.log
- MySQL `u750810714_2ndcode`, table `leads` → shared with 2ndcode.com (its admin + WhatsApp cron `wa-notifier/tick.php` read it)
- `storage/.htaccess`, `error-logs/.htaccess` → deny direct access

- `docs/.htaccess` → blocks public access to docs/ (project notes)

## CI / tests
- `tests/crawl.sh` → crawls sitemap pages on a running local server, fails on any internal link that is not 200/301
- `tests/form-token.php` → assert self-check for the signed form token + page-field validation
- `og-image.jpg` (root) → 1200x630 social share image used in og:image/twitter:image
- `.github/workflows/php-diagnostic-agent.yml` → PHP 8.1–8.4 lint, required files, portrait JPEG, no debug token/iframes, robots smoke tests
- `tests/router.php` → router for `php -S` built-in server tests

## 2026-12-11 repositioning (current)
- Routes now: /, /about, /portfolio (#websites, #apps), /work/{slug} (build story), /blog (+ scheduled/draft filter), /blog/{slug}, /contact, /privacy, /thank-you, /admin/. `$moved` in index.php = 301 map (old service/price/area/agency URLs → 2ndcode.com; renamed posts → new slugs).
- `$projects` 8th element 'app' marks apps. Case text in `$caseStudyContent` (work, engineering, focus); h1 overrides in the case template.
- content/areas.php deleted. content/blog.php: 'draft' => true or future 'date' = hidden.

## 2026-12-11 audit implementation
- `includes/indexnow.php` indexnow_ping(); `tools/indexnow-cli.php` (CLI only); key file `954baa53559795e8a8588ef02cd0a08d.txt` in root; `llms.txt` in root.
- `tools/build-sitemap.php` writes sitemap.xml and sitemap-all.xml (run after adding pages/posts).
- `docs/README-INDEXING.txt` → Search Console / Bing / IndexNow steps for the owner.
- index.php consts: GA4_ID, GSC_VERIFY, JF (JSON flags). `$workMeta` = case page title/description. `$caseResults`/`$caseShots` = owner-filled slots.
