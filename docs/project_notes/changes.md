# Changes (newest first)

### 2026-12-10 - Enquiry form connected to shared MySQL leads DB
- Files: lib/leads.php (new), lib/db-config.sample.php (new), lib/.htaccess (new), index.php (POST /contact, contact form, privacy text), submit.php, admin/index.php, assets/style.css (admin .lead scoped, consent checkbox, score tag)
- What: Form now matches 2ndcode.com fields (name, phone*, email, business type, service, budget, timeline, city/area, details*, consent*). Saves to leads.json + DB table `leads` (site=nityanand.dev) → shows in 2nd Code admin + WhatsApp alert. Admin reads DB. Fixed hero `.lead` box bug (admin CSS clash).
- Tested locally with MariaDB: insert, JSON fallback when DB down, admin list, consent/validation.
- Next / pending: upload real db-config.php to the private folder on server; then push to GitHub (auto-deploy).

### 2026-12-10 - Project notes created
- Files: docs/project_notes/*
- What: Baseline file map from commit 9f4bede ("Expand SEO landing pages and project case study content"). Uploaded zip = same as GitHub main.
- Next / pending: user will list changes.
