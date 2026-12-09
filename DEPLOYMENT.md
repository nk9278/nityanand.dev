# Deployment
- PHP 8.1+ with json and mbstring; Apache/LiteSpeed mod_rewrite; HTTPS; repository root as document root.
- Application data is stored in ../nityanand-private/ outside public_html where possible. If parent-directory creation is denied, the app falls back to protected storage/.
- On first admin request, a random one-time token is written to admin-setup-token.txt in private storage. Copy it in Hostinger File Manager, enter it at /admin/, create a 4–40 character username and a password of at least 14 characters. The token file is deleted after successful setup.
- Keep display_errors disabled. PHP errors are written to private storage/php-errors.log.
- GitHub Actions lints PHP 8.1–8.4, verifies the root `founder-portrait.jpg` is a JPEG, checks required files, and smoke-tests production-vs-staging robots meta and robots output. The built-in PHP server does not test LiteSpeed rewrite rules.
- After deployment, verify pretty URLs, 404 behaviour, HTTPS, and GET /founder-portrait.jpg returns HTTP 200 with image/jpeg. Confirm the Hostinger staging hostname returns `X-Robots-Tag: noindex` and a robots.txt rule disallowing all crawlers, while `nityanand.dev/robots.txt` allows crawling and lists the sitemap. Submit a test enquiry and verify it appears in /admin/.
- Search Console, Analytics, Business Profile eligibility, backlink data, real case-study screenshots and Core Web Vitals require external account or post-deployment verification; code does not claim these tasks are complete.
- Never commit private storage or share the setup token. Back up private leads and admin credentials securely.

## Source-of-truth and staging policy
- The GitHub `main` branch is the source of truth for public website files. Do not make permanent edits only in Hostinger File Manager; commit the same change to GitHub before the next deployment.
- The founder portrait is stored at repository root as `/founder-portrait.jpg`. Do not replace it with a WebP path unless the asset and CI check are changed together.
- `robots.txt` is internally rewritten to `robots.php` so its response is host-aware: all crawling is disallowed on `*.hostingersite.com`; production allows crawling except private paths and advertises the production sitemap.
- The Hostinger staging hostname receives an `X-Robots-Tag: noindex, nofollow, noarchive` header and matching HTML robots meta. Production must not receive that header.
- Keep Hostinger's Git deployment pointed at repository `nk9278/nityanand.dev`, branch `main`, with the repository root deployed to `public_html`. Verify this in Hostinger after any deployment setting change.
