# Bugs (Issue / Cause / Fix)

### 2026-12-10 - Box around hero intro text on every page
- Issue: hero `.lead` paragraph showed a border/padding box.
- Cause: admin CSS rule `.lead{border…}` used the same class name as the hero intro.
- Fix: admin rules scoped to `.adminbox .lead` in assets/style.css.

### 2026-12-11 - Portrait blank when using WebP
- Issue: hero photo showed as a grey box.
- Cause: founder-portrait.webp (root + assets/) is a blank placeholder, not the real photo.
- Fix: hero uses founder-portrait.jpg only.

### 2026-12-11 - Code text and "Page not found" shown on service pages; real 404 returned 200
- Issue: /web-developer-lucknow and the 4 other service pages printed `if(!$routeRendered){http_response_code(404);?>` and a "Page not found" block; unknown URLs returned 200 with an empty page.
- Cause: the 404 fallback line sat in HTML mode inside the service-page `if` block, and http_response_code was called after output started.
- Fix: closed the service block properly; 404 status + no canonical decided before head() via `$routeExists`.

### 2026-12-11 - Enquiries not appearing in the leads table
- Issue: nityanand.dev enquiries only in leads.json, not in MySQL.
- Cause: db-config.php was never uploaded to the private folder, so no DB login.
- Fix: fall back to 2ndcode.com's existing server config; sync JSON backlog into DB.
