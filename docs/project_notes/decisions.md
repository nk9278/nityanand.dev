# Decisions

- 2026-12-10 (existing): No database — leads and admin hash stored as JSON in private folder outside public_html.
- 2026-12-10 (existing): Whole public site lives in one index.php; content (projects, services, meta, landing pages) is PHP arrays in that file.
- 2026-12-10 (existing): GitHub main is source of truth; don't make edits only in Hostinger File Manager.
- 2026-12-10 (existing): Staging (*.hostingersite.com) gets noindex header + disallow-all robots.
