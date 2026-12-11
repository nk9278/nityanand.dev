# Changes (newest first)

### 2026-12-11 - Implemented SEO audit (nityanand.dev_SEO_Audit.pdf), cross-checked with claude-seo rules
- Files: index.php, content/blog.php, admin/index.php, bootstrap.php, robots.php, .htaccess, assets/style.css, assets/app.js, tools/build-sitemap.php, sitemap.xml, sitemap-all.xml (new), llms.txt (new), 954baa53559795e8a8588ef02cd0a08d.txt (new IndexNow key), includes/indexnow.php (new), tools/indexnow-cli.php (new), docs/README-INDEXING.txt (new), CI workflow
- On-page: every title 50-60 chars and description 120-155 ($workMeta for case pages, 'seo_title' in blog posts for <title> only); robots meta "index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"; visible breadcrumbs + BreadcrumbList; WebPage node (dateModified) on every page; CreativeWork on case pages; JSON-LD encoded with JF (HEX flags), FAQ text entity-decoded. Existing FAQPage kept (Google retired FAQ rich results; harmless).
- Content/links: case pages get "More websites/apps I built" (3 related) → every page ≥3 inbound links; empty $caseResults/$caseShots slots for real results/screenshots; contact "What to send / What happens next"; About honest line (working since 2019, site live Dec 2026); author photo alt; HTML site map /sitemap (footer link).
- Indexing: sitemap.xml + sitemap-all.xml (same 34 URLs, priorities), robots.txt one shared group (13 named bots) + both Sitemap lines, llms.txt, IndexNow key + indexnow_ping() + CLI, GSC_VERIFY const, GA4 cta_click event.
- Security: X-Powered-By removed (PHP + .htaccess), HSTS max-age only on prod host, CSP-Report-Only, deny includes/ tests/ bootstrap.php *.md, /index.php 301 to /, admin noindex + 5 failed logins / 15 min lockout per IP.
- QA: php -l 0 errors; 34/34 URLs 200, self-canonical, 1 H1, 0 duplicate titles/descriptions/H1s; min inbound links 3; 0 broken internal links; JSON-LD parses, no entities; sitemaps valid + equal; key file 200 text/plain; Lighthouse mobile 99-100 x4 on 7 pages; no overflow 360/390/1440.
- Needs owner: GA4 ID, GSC verification, real screenshots/results per case, Play Store links, publish drafts, profile links back, switch CSP to enforced after 1-2 weeks.

### 2026-12-11 - Restored 2ndcode.com DB config fallback (enquiries must reach main DB now)
- Files: lib/leads.php (nd_db_config_paths), docs/project_notes/*
- What: Brought back the exact lookup from commit 922ae71: 1) ../nityanand-private/db-config.php (optional own INSERT-only user), 2) ../../2ndcode.com/public_html/storage/db-config.php. No credentials in Git.
- Tested with MariaDB in a Hostinger-like folder layout: form → leads row site='nityanand.dev', source 'nityanand.dev/contact' via the 2ndcode config; with an own INSERT-only user present it takes priority and inserts too.
- Pending: Hostinger shows last deployment b4e6444 — commits ea86507+ not deployed yet (check hPanel → Git → All deployments for a failed entry).

### 2026-12-11 - Repositioned as personal brand (master prompt): nityanand.dev = name + developer skills, 2ndcode.com = all local/service/price keywords
- Files: index.php, content/blog.php, content/areas.php (deleted), lib/leads.php, lib/db-config.sample.php, assets/app.js, assets/style.css, .htaccess, tools/build-sitemap.php, sitemap.xml, og-image.jpg, tests/form-token.php, tests/crawl.sh (new), CI workflow, README.md, assets/founder-portrait.webp (deleted, unused)
- Removed + 301 to 2ndcode.com: /pricing, /services, /web-developer-lucknow, /website-development, /web-app-development, /custom-software-development, /android-app-development, /agencies, /lucknow/* (6 area pages), blog posts website-visitors-but-no-enquiries and white-label-developer-for-agencies.
- Identity: home title/H1 "Nityanand – Web & App Developer, Founder of 2nd Code"; city only "Lucknow, India"; no street address, no maps link, no ProfessionalService/LocalBusiness. Person schema per spec (jobTitle Web & App Developer, worksFor 2nd Code, alumniOf University of Lucknow, sameAs incl. 2ndcode.com/about, knowsAbout PHP/MySQL/Flutter/Dart/Android/WebView/REST/Firebase/SEO). Visible 2ndcode.com links: home hero + About text (contextual) and "See 2nd Code app development" on app project pages only. Footer has no 2nd Code link block. "250+ websites built" everywhere.
- Portfolio split "Websites I built" / "Apps I built" (apps: The Fortune Pathway – Flutter WebView, Awadh Tiles, FitSmart; flag = 8th element 'app' in $projects). Case pages = build story ("How I built …", my role, stack, how I built it); fixed jewellery-edit-by-sona slug/key (was 404 + thin fallback).
- Blog = developer journal: 4 posts re-slugged/retitled (old slugs 301), scheduled publish without cron (future 'date' hidden; 'draft' => true hidden) also applied in sitemap builder and related links. New: auto-deploy-php-github-hostinger (2026-12-15), scheduled-publish-blog-plain-php (2026-12-18); 6 drafts (Angel One SmartAPI, Flutter WebView rejection, WebView speed, Flutter↔PHP token login, stock catalogue app, Play Store checklist) need Nityanand's first-hand details. Author box on posts.
- Leads: only this site's own DB login (no 2ndcode.com config fallback), no CREATE TABLE (INSERT-only user), source = "nityanand.dev/<page>", Indian-mobile validation (nd_clean_phone), no blocking phone pattern, typed values restored after an error (sessionStorage), error focused + aria-invalid.
- Tech: force HTTPS rule for nityanand.dev (proxy-safe), text/javascript caching, CI: /pricing must 301 + tests/crawl.sh fails on any broken internal link. Lighthouse local: 99–100 on all four categories.
- Pending (owner, optional): own INSERT-only MySQL user in ../nityanand-private/db-config.php. (Superseded: fallback to 2ndcode.com config restored, so leads reach the main DB without it.) SSL before DNS; GSC + Bing + sitemap; Play Store links for the apps; fill the 6 draft posts; project screenshots; 2ndcode.com/about link back.

### 2026-12-11 - SEO + conversion pass after 12-agent debate review (target: Lighthouse 90+ everywhere)
- Files: index.php, lib/leads.php, assets/style.css, assets/app.js, .htaccess, tools/build-sitemap.php, sitemap.xml, og-image.jpg (new), tests/form-token.php (new), CI workflow
- What: Keyword map: home = "freelance web developer in Lucknow", /web-developer-lucknow = "website developer in Lucknow" (+ areas), /pricing = freelance prices. Real /pricing page with 4 packages (₹12,000 / ₹12k–40k / ₹40k–85k / ₹85k+ + GST, a little under 2ndcode.com), FAQ + Offer/FAQ schema. Schema: Person + 2nd Code Organization (@id https://2ndcode.com/#organization), ProfessionalService removed (clashed with the 2nd Code GBP NAP). Session no longer started on public pages (cacheable, no cookie); form uses a signed HMAC token. Form: budget select, source page field, inline errors via ?enquiry=code (no personal data in URL), pattern on phone. Every wa.me link carries a page-specific message. Forms added to service pages, case studies, about, pricing. Thank-you = noindex + WhatsApp button. Case studies rewritten first person, accurate "My role", no "Year not specified". About expanded + ProfilePage. Blog posts auto-link case studies they mention. Footer NAP "Nityanand · 2nd Code". 1200x630 OG image. Inputs 16px (iOS zoom), dark-card contrast, 44px targets, slimmer project cards, mobile hero order text → photo → stats. Images cached 1 year. Optional GA4 (GA4_ID const) with wa/tel/form events.
- Lighthouse (local, mobile): all pages perf 98–100, a11y 100, best practices 100, SEO 100 (thank-you SEO 66 by design: noindex).
- Next / pending (owner): launch domain (SSL before DNS), Search Console + sitemap, test lead on live, Google reviews, GBP link for contact map, GA4 ID, Skillshop certificate link.

### 2026-12-11 - New high-quality founder photo
- Files: founder-portrait.jpg, founder-portrait.webp, assets/founder-portrait.webp, index.php (picture tag, preload, og:image size), assets/style.css
- What: User's new 720x900 photo replaces the 280x350 one; WebP placeholders replaced with the real photo.

### 2026-12-11 - Enquiries now reach the shared DB without a separate config upload
- Files: lib/leads.php, admin/index.php
- What: DB login falls back to 2ndcode.com's server config (same Hostinger account, DB u750810714_2ndcode). Backup-file enquiries are copied into the DB on the next enquiry/admin visit. Admin shows connection status and reason. Tested with the user's SQL dump in a Hostinger-like folder layout.

### 2026-12-11 - Lucknow SEO build: blog, area pages, NAP, schema, 404 fix
- Files: index.php, content/blog.php (new), content/areas.php (new), tools/build-sitemap.php (new), sitemap.xml (49 URLs + lastmod), .htaccess, assets/style.css
- What: NAP everywhere = "LGF, Narayan Tower, Kanpur Road, Krishna Nagar, Lucknow, Uttar Pradesh, India - 226023", +91 9026045054, admin@2ndcode.com (footer, contact, schema). Home title now has "in Lucknow"; Lucknow page retitled as hub with areas list. Schema: Person + ProfessionalService graph (phone, full address, knowsAbout, GitHub/Fiverr sameAs), BreadcrumbList (work/blog/area), BlogPosting, Service per area, og:image size. Nav + footer Blog link; home "From the blog". .htaccess: www→bare 301, trailing-slash 301, blog/lucknow routes, block content/lib/tools/docs.
- Next / pending: user to add site in Google Search Console + Bing Webmaster and submit sitemap; check robots.txt opens live; enable Force HTTPS in hPanel; real testimonials; higher-res photo.

### 2026-12-11 - Headings back to the original bold font
- Files: assets/style.css, index.php (css version, font preload), assets/fonts (serif removed)
- What: User preferred the earlier bold sans headings; removed Instrument Serif, restored old h1/h2/logo style (now real Inter).

### 2026-12-11 - Short enquiry form + home page B&W refresh
- Files: index.php (enquiryForm(), head/foot, home section, contact form), lib/leads.php (message optional), assets/style.css, assets/app.js, assets/fonts/*, .htaccess (gzip + cache)
- What: Form cut to name, phone, need, message (like 2ndcode.com home form). Home: black hero with colour photo, H1 "Freelance web & app developer in Lucknow", trust strip, numbered services, process steps, FAQ + FAQPage schema, CTA with form. Removed red/green accents, self-hosted fonts, larger text/contrast, focus styles, skip link, bigger mobile tap targets, safe-area bottom bar, nav WhatsApp CTA, agencies/pricing moved to footer.
- Next / pending: higher-resolution portrait (current jpg only 280x350); real client testimonials; soft-404 fix; /insights blog; case study screenshots.

### 2026-12-10 - Enquiry form connected to shared MySQL leads DB
- Files: lib/leads.php (new), lib/db-config.sample.php (new), lib/.htaccess (new), index.php (POST /contact, contact form, privacy text), submit.php, admin/index.php, assets/style.css (admin .lead scoped, consent checkbox, score tag)
- What: Form now matches 2ndcode.com fields (name, phone*, email, business type, service, budget, timeline, city/area, details*, consent*). Saves to leads.json + DB table `leads` (site=nityanand.dev) → shows in 2nd Code admin + WhatsApp alert. Admin reads DB. Fixed hero `.lead` box bug (admin CSS clash).
- Tested locally with MariaDB: insert, JSON fallback when DB down, admin list, consent/validation.
- Next / pending: upload real db-config.php to the private folder on server; then push to GitHub (auto-deploy).

### 2026-12-10 - Project notes created
- Files: docs/project_notes/*
- What: Baseline file map from commit 9f4bede ("Expand SEO landing pages and project case study content"). Uploaded zip = same as GitHub main.
- Next / pending: user will list changes.

## 2026-12-11 - White-label section + automatic sitemap
- Files: index.php (route /white-label, metaMap, nav "For agencies", footer, site map, About and home links, $moved), content/blog.php (3 posts tagged Agencies), sitemap.php (new), .htaccess, tests/router.php, tests/crawl.sh, CI workflow, llms.txt, docs/README-INDEXING.txt.
- Sitemap: sitemap.xml and sitemap-all.xml are now generated by sitemap.php on each request (static files and tools/build-sitemap.php removed). New metaMap pages, projects and published posts appear automatically; drafts and future posts stay out.
- QA: 38 URLs, all 200, self-canonical, 1 H1, titles 50-60, descriptions 120-155, min inbound 3, 0 broken links, Lighthouse mobile 99-100.
- 2026-12-11: robots.php trimmed to search/user AI crawlers; fallback robots.txt synced; CI checks the bot list. Files: robots.php, robots.txt, CI workflow, decisions.md.
