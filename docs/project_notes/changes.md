# Changes (newest first)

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
