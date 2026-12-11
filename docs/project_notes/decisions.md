# Decisions

- 2026-12-10 (existing): No database — leads and admin hash stored as JSON in private folder outside public_html.
- 2026-12-10 (existing): Whole public site lives in one index.php; content (projects, services, meta, landing pages) is PHP arrays in that file.
- 2026-12-10 (existing): GitHub main is source of truth; don't make edits only in Hostinger File Manager.
- 2026-12-10 (existing): Staging (*.hostingersite.com) gets noindex header + disallow-all robots.

## 2026-12-10 - Proposed revamp plan (10-agent review, awaiting user go-ahead)
- Brand: strict B&W (remove red #b44737 + green accents), only portrait in colour; serif display + Inter self-hosted.
- SEO split: nityanand.dev = person intent ("freelance web developer Lucknow", his name); 2ndcode.com = company/agency intent. Cross-link founder <-> company, no copied pages.
- GBP: one profile only (2nd Code); nityanand.dev not a separate GBP.
- Leads: move from JSON to existing MySQL (PDO, creds outside webroot, JSON fallback), pipeline + notes + follow-up + CSV + alerts.
- Content: /insights blog (12 posts, Lucknow cost/hiring topics), case studies with role/screenshots/quotes.
- Known issues found: hero .lead box bug (admin CSS clash), soft 404 (status set after output), no cache/gzip, portrait upscaled (jpg 280x350 shown at 360x450), session_start on every page, Inter never loaded, small text/low contrast, no focus styles.

- 2026-12-10: Enquiries go DIRECTLY into shared DB u750810714_2ndcode table `leads` (same schema as 2ndcode includes/leads-schema.sql), site='nityanand.dev' — not via 2ndcode.com/lead HTTP endpoint — user asked for direct DB connect. JSON file kept as backup.
- 2026-12-10: Phone required, email optional (Lucknow clients use WhatsApp). Lead score rule copied from 2ndcode lead.php.
- 2026-12-10: PHP timezone Asia/Kolkata in lib/leads.php so created_at matches 2ndcode admin.
- 2026-12-11: Short form (name, phone*, need, message optional), consent sent as hidden field with notice text — same as 2ndcode.com home form.
- 2026-12-11: Home H1 targets "freelance web & app developer in Lucknow" (person intent; company terms stay with 2ndcode.com).
- 2026-12-11: No testimonials section until real client quotes are provided (no made-up reviews).
- 2026-12-11: User prefers the original bold sans-serif headings — don't use a serif/classic display font.
- 2026-12-11: Blog/area topics on nityanand.dev are person/experience-led and must not target the same keywords as 2ndcode.com posts (cost guides, how-to-choose, industry guides, 2nd Code's area list).
- 2026-12-11: Area pages live at /lucknow/{area}; hub = /web-developer-lucknow. Max ~30 area pages, each with unique angle (doorway-page risk).
- 2026-12-11: No HTTP→HTTPS rewrite in .htaccess (loop risk behind Hostinger proxy) — use hPanel "Force HTTPS" instead. www→bare is done in .htaccess.
- 2026-12-11: DB password is NOT committed to Git; nityanand.dev reuses 2ndcode.com's server-side db-config.php (only db_* keys read).
