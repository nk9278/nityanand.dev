# Deployment
- PHP 8.1+ with json and mbstring; Apache/LiteSpeed mod_rewrite; HTTPS; repository root as document root.
- Application data is stored in ../nityanand-private/ outside public_html where possible. If parent-directory creation is denied, the app falls back to protected storage/.
- On first admin request, a random one-time token is written to admin-setup-token.txt in private storage. Copy it in Hostinger File Manager, enter it at /admin/, create a 4–40 character username and a password of at least 14 characters. The token file is deleted after successful setup.
- Keep display_errors disabled. PHP errors are written to private storage/php-errors.log.
- GitHub Actions lints PHP 8.1–8.4, checks required files and founder portrait, and smoke-tests the homepage, SEO routes, portfolio and admin setup. The built-in PHP server does not test LiteSpeed rewrite rules.
- After deployment, verify pretty URLs, 404 behaviour, HTTPS, and GET /assets/founder-portrait.webp returns HTTP 200 with image/webp. Submit a test enquiry and verify it appears in /admin/.
- Search Console, Analytics, Business Profile eligibility, backlink data, real case-study screenshots and Core Web Vitals require external account or post-deployment verification; code does not claim these tasks are complete.
- Never commit private storage or share the setup token. Back up private leads and admin credentials securely.
