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
- 2026-12-11: Keyword map — home owns "freelance web developer in Lucknow"; /web-developer-lucknow owns "website developer in Lucknow"; /pricing owns freelance price queries (2ndcode.com/pricing keeps company price queries).
- 2026-12-11: Freelance prices slightly below 2nd Code: Starter ₹12,000, Business ₹12k–40k, Store ₹40k–85k, Custom ₹85k+ (+ GST via 2nd Code). User approved "thoda kam".
- 2026-12-11: No session on public pages; enquiry form uses stateless HMAC token (lib/leads.php nd_form_token, secret in STORE/form-secret.txt). Admin keeps its session via bootstrap.php.
- 2026-12-11: Schema = Person (#person) + 2nd Code Organization (#organization). No ProfessionalService/LocalBusiness on nityanand.dev (one GBP: 2nd Code).
- 2026-12-11: Consent stays hidden field + notice text (user's earlier choice); 2ndcode.com uses a checkbox — revisit if DPDP rules tighten.
- 2026-12-11: Fonts and text sizes are fixed by the user; only form inputs went to 16px to stop iOS zoom.
- 2026-12-11: Rejected after debate: llms.txt, new @nityanand.dev mailbox, sameAs to other organisations, non-sticky header, font-weight refactor.

## 2026-12-11 - Site role changed by owner's master prompt (supersedes earlier keyword-map/pricing decisions of the same day)
- nityanand.dev = personal brand: ranks for his NAME ("Nityanand", "Nityanand developer/web developer/app developer/Flutter developer/2nd Code/Lucknow/portfolio") and SKILLS without city/company/cost ("PHP developer portfolio", "Core PHP and MySQL developer", "Flutter developer portfolio India", "Flutter WebView app developer", "full stack PHP and Flutter developer", "API integration developer (PHP)").
- 2ndcode.com owns ALL local service keywords (website/web/app development/design in Lucknow, freelance developer Lucknow, near me, banane wala), all cost/price keywords, GBP, pricing, services, industry guides, SEO, agencies/white-label, redesign/maintenance, other cities. Never use them in titles, H1/H2 or meta here; old pages 301 to 2ndcode.com.
- No street address / maps / LocalBusiness here. City only "Lucknow, India". Phone, email, WhatsApp allowed.
- One contextual 2ndcode.com link (home hero, About text); app project pages may link https://2ndcode.com/services/app-development. No sitewide footer cross-links, no copied 2ndcode text, no link exchanges.
- Case pages tell the build story; 2ndcode.com tells the business story. Never copy text between them.
- Leads: own MySQL user with INSERT-only rights on `leads` is OPTIONAL (../nityanand-private/db-config.php). If it does not exist, the site falls back automatically to 2ndcode.com's server config (domains/2ndcode.com/public_html/storage/db-config.php, only db_* keys read) — restored 2026-12-11 by owner's instruction so enquiries always reach the main 2nd Code DB + WhatsApp alert. This site never creates/alters the table.
- Blog: developer journal, code-level, first person. Don't invent first-hand details — drafts stay hidden until Nityanand supplies them.
- Deploy only via git push to GitHub (Hostinger auto-deploy), never via hPanel/browser.

- 2026-12-11 (owner): footer Connect column has ONE link "My company: 2nd Code ↗" → https://2ndcode.com/ (owner's request; overrides the no-footer-link rule for this single link only).

### 2026-12-11 - White-label for agencies now lives on nityanand.dev (owner override)
- Owner asked for a full "For agencies" section here: /white-label page (phone, WhatsApp, email, enquiry form) plus agency blog posts, incl. a Lucknow angle.
- This replaces the earlier rule that white-label/agencies is a 2ndcode.com-only topic. /agencies and /white-label-developer now 301 to /white-label.
- Still no street address, prices or invented clients/results on this site; billing is described as GST invoices via 2nd Code.

### 2026-12-11 - robots.txt: search and user-triggered AI crawlers only
- Named (shared group, so all keep the private-path Disallows): *, Googlebot, Bingbot, OAI-SearchBot, ChatGPT-User, Claude-SearchBot, Claude-User, PerplexityBot, Applebot, CCBot (CCBot listed by the owner).
- Removed from the named list until the owner explicitly approves: GPTBot, ClaudeBot, Google-Extended, Applebot-Extended (training crawlers). They are not blocked; they still fall under "User-agent: *".
- Static robots.txt is only a fallback copy of the production output; robots.php (via .htaccess rewrite) is what is served.
