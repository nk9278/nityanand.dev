<?php
/**
 * Blog posts for /blog and /blog/{slug}.
 * Developer journal, first person by Nityanand: code-level build notes (problem, approach, what broke, fix).
 * Do NOT target 2ndcode.com topics/keywords (local service, cost/price, industry guides, SEO, agencies) — see docs/project_notes/decisions.md.
 * 'date' in the future = scheduled (hidden until that day); 'draft' => true = hidden until Nityanand adds his first-hand details.
 * body = trusted HTML written by us (no user input).
 */
return [

'white-label-developer-for-agencies' => [
'seo_title' => 'How I Work as a White-Label Developer for Agencies',
'title' => 'How I Work as a White-Label Developer for Agencies',
'desc' => 'How agencies work with me as a white-label web and app developer: briefs, staging links, NDA, code in your repository and billing through 2nd Code.',
'date' => '2026-12-11', 'tag' => 'Agencies',
'related' => [['/white-label','White-label development for agencies'],['/blog/white-label-development-agencies-lucknow','White-label development for agencies in Lucknow'],['/blog/white-label-project-handover-agencies','How I hand over white-label projects']],
'body' => <<<'HTML'
<p>A large share of my work comes through agencies: marketing agencies, designers and consultants who sell websites and apps to their clients but do not have an in-house developer. This is how working with me as a white-label developer usually goes.</p>
<h2>You own the client relationship</h2>
<p>I work behind your brand. I do not contact your client unless you ask me to, and the project is delivered under your name. Confidentiality is part of the agreement, and I sign an NDA when you need one.</p>
<h2>A clear brief per project</h2>
<p>I ask for the scope, design files or references, content, deadline and who approves the work. If the brief has gaps, I list my questions before I start, not halfway through the build.</p>
<h2>Staging links and regular updates</h2>
<p>You get a staging link early and updates at agreed points, so you can show progress to your client. Changes are tracked in one list, so nothing gets lost in chat messages.</p>
<h2>Code and accounts in the client's name</h2>
<p>Hosting, domain and app store accounts stay with the end client or the agency, never with me. Code is kept in a repository you can access, and it deploys from there.</p>
<h2>What I take on</h2>
<ul>
<li>Business websites and online stores in core PHP and MySQL.</li>
<li>Custom portals, CRMs and booking systems.</li>
<li>Flutter Android apps and website-to-app projects, including Play Store submission.</li>
<li>API integrations such as payment gateways, SMS and OTP, WhatsApp and travel APIs.</li>
<li>Fixes and takeovers of sites built by someone else.</li>
</ul>
<h2>Quotes and billing</h2>
<p>For agencies I quote per project after reading the brief, with clear milestones. Ongoing work can run monthly, and small fixes can be billed per task. Invoices go through my company, 2nd Code, which is GST-registered.</p>
<p>If you run an agency and need a dependable developer, see <a href="/white-label">how white-label work with me is set up</a>, or call or WhatsApp me on <a href="tel:+919026045054">+91 9026045054</a>.</p>
HTML],

'white-label-development-agencies-lucknow' => [
'seo_title' => 'White-Label Development for Agencies in Lucknow | Nityanand',
'title' => 'White-Label Development for Agencies in Lucknow: How I Work With Local Teams',
'desc' => 'What a Lucknow agency should expect from a white-label developer: written scope, NDA, staging links, your own repository, GST invoices, Hindi or English.',
'date' => '2026-12-11', 'tag' => 'Agencies',
'related' => [['/white-label','White-label development for agencies'],['/blog/white-label-developer-for-agencies','How I work as a white-label developer'],['/contact','Send me a brief']],
'body' => <<<'HTML'
<p>If you run a digital marketing, design or SEO agency in Lucknow, sooner or later a client asks for something your team does not build: a custom portal, a store with payments, an Android app. White-label development means a developer builds it for you, behind your brand, and you deliver it to your client as your own work. I am based in Lucknow and do this for agencies here and elsewhere.</p>
<h2>Why being local helps</h2>
<ul>
<li><b>Meet when it matters.</b> A kick-off or a difficult review goes faster face to face. Most of the work still happens on calls, WhatsApp and staging links.</li>
<li><b>Hindi or English.</b> Briefs, calls and change lists in whichever language your team is comfortable with.</li>
<li><b>Same working hours.</b> Your client's questions get answered in the same day, in IST.</li>
<li><b>Proper invoices.</b> Billing through my company, 2nd Code, which is GST-registered, so your accounts stay clean.</li>
</ul>
<h2>What to expect from a white-label partner</h2>
<p>Whoever you hire, ask for these in writing before the first project:</p>
<ol>
<li><b>A written scope and quote</b> with milestones, not a number on WhatsApp.</li>
<li><b>An NDA</b> and a clear rule that the developer does not contact your client unless you say so.</li>
<li><b>A staging link</b> early in the project, so you can show progress.</li>
<li><b>Code in your repository</b> and hosting, domain and app store accounts in your or your client's name.</li>
<li><b>A handover note</b> at the end: where things live, how to deploy, what to watch.</li>
</ol>
<h2>Work I take on for agencies</h2>
<p>Business websites and online stores in core PHP and MySQL, portals and CRMs, Flutter Android apps, API integrations (payments, OTP, WhatsApp, travel APIs), and takeovers of projects another developer started. You can see <a href="/portfolio">websites and apps I built</a>; several of them, like <a href="/work/vexa-flow">Vexa Flow</a> and the <a href="/work/1m1b-foundation">1M1B Foundation</a> support work, show how I handle long-running technical work.</p>
<h2>Starting with a small first project</h2>
<p>Most agencies start with one contained job: a fix on a client's site, a landing page with an enquiry flow, or one feature on an existing portal. It shows you how I communicate and deliver before you put a bigger client project in my hands.</p>
<p>See <a href="/white-label">how white-label work with me is set up</a>, or call or WhatsApp me on <a href="tel:+919026045054">+91 9026045054</a> with your first brief.</p>
HTML],

'white-label-project-handover-agencies' => [
'seo_title' => 'How I Hand Over White-Label Projects to Agencies | Nityanand',
'title' => 'How I Hand Over White-Label Projects So the Agency Stays in Control',
'desc' => 'The handover I give agencies at the end of a white-label project: repository, hosting and app store access, a deploy note, credentials and support terms.',
'date' => '2026-12-11', 'tag' => 'Agencies',
'related' => [['/white-label','White-label development for agencies'],['/blog/website-handover-checklist','Taking over a site from another developer'],['/blog/auto-deploy-php-github-hostinger','Auto-deploying PHP from GitHub']],
'body' => <<<'HTML'
<p>A white-label project is only finished when the agency can run it without me. The worst outcome for an agency is a client site that only the freelancer can update. So every project I build behind an agency's brand ends with the same handover.</p>
<h2>1. The repository is yours</h2>
<p>The code lives in a Git repository owned by the agency or its client, not in my account. I push to it from the first day, so the history is there too. If I disappear tomorrow, nothing is lost.</p>
<h2>2. Hosting, domain and app store accounts are yours</h2>
<p>I work inside your or your client's hosting, domain registrar and Google Play Console as a user you add. At handover you remove my access, and nothing breaks.</p>
<h2>3. A short deploy note</h2>
<p>Every project gets a plain README in the repository that answers the questions the next developer will ask:</p>
<pre><code># Project: client site
Live:      https://example.com   (hosting: client account)
Staging:   https://staging.example.com
Deploy:    push to main → host pulls automatically
Secrets:   private/config.php on the server only (not in Git)
Database:  name, where backups go, how to restore
Admin:     /admin, accounts listed in the client handover sheet
Watch:     payment webhook URL, cron jobs, SSL renewal</code></pre>
<h2>4. Credentials handed over safely</h2>
<p>Passwords and API keys go to the agency in a password manager share or a separate private document, never in the repository and never in a chat group with the client.</p>
<h2>5. Clear support terms</h2>
<p>Bugs in what I delivered are fixed during the agreed support period. After that, changes are quoted per task or under a monthly arrangement, so both sides know where they stand.</p>
<p>If your agency needs a developer who hands projects back cleanly, see <a href="/white-label">how white-label work with me is set up</a>, or call or WhatsApp me on <a href="tel:+919026045054">+91 9026045054</a>.</p>
HTML],

'lessons-from-250-websites-built' => [
'seo_title' => '10 Lessons From 250+ Websites Built Since 2019 | Nityanand',
'title' => '250+ Websites Built Since 2019: 10 Lessons From My Developer Journal',
'desc' => 'What 250+ websites built since 2019, plus booking platforms, CRMs, APIs and Android apps, have taught me about scope, speed, forms and handover.',
'date' => '2026-12-11', 'tag' => 'Experience',
'related' => [['/about','About me'],['/portfolio','Websites and apps I built'],['/blog/why-i-build-with-php-and-mysql','Why I still use plain PHP and MySQL'],['/blog/website-enquiries-to-whatsapp-php-mysql','Website enquiries to WhatsApp']],
'body' => <<<'HTML'
<p>I started building websites for businesses in 2019. Since then I have built 250+ websites, plus booking platforms, CRMs, APIs and Android apps. Most of my clients are in Lucknow, and most of them are business owners, not technical teams. These are the lessons that changed how I work.</p>
<h2>1. The brief is never the real requirement</h2>
<p>A client asks for "a website like X". What they usually need is more phone calls, fewer repeated questions from customers, or a way for staff to stop using five WhatsApp groups. I now spend the first call on the problem, not on colours. The page list comes later.</p>
<h2>2. Write the scope down, even for small jobs</h2>
<p>Almost every dispute I have seen between a business and a developer came from a scope that lived only in a phone call. A one-page written scope with pages, features, what the client provides and what is not included saves both sides.</p>
<h2>3. Mobile first is not a slogan</h2>
<p>Nearly all enquiries for local businesses come from phones. I design the mobile layout first and check every page on a mid-range Android phone before the desktop version.</p>
<h2>4. WhatsApp beats long forms</h2>
<p>A visible WhatsApp button and a short form with name and phone number bring far more enquiries than a ten-field form. Ask for the rest on the call.</p>
<h2>5. Speed problems are usually images and plugins</h2>
<p>When a site is slow, the cause is rarely the server alone. It is usually 4&nbsp;MB photos straight from a phone, sliders and plugins nobody needs. I wrote a separate <a href="/blog/slow-php-website-speed-checklist">speed checklist</a> for this.</p>
<h2>6. Security gets ignored until something breaks</h2>
<p>Old PHP code, admin panels at /admin with weak passwords and forms without validation are common. I have cleaned up hacked and spammed sites more than once. The basics are not expensive; see my <a href="/blog/securing-php-admin-panel">security basics</a>.</p>
<h2>7. The client must own the domain and hosting</h2>
<p>I have helped businesses that lost their website because a former developer or agency owned the domain. Your domain, hosting and email accounts should be in your name. More on this in <a href="/blog/domain-hosting-email-ownership">who should own what</a>.</p>
<h2>8. Custom code is worth it only when the workflow is custom</h2>
<p>A simple company website does not need a custom framework. A gold savings scheme with staff panels, like the one I built for <a href="/work/narayan-jewellers">Narayan Jewellers</a>, does. Choose the tool after you understand the workflow.</p>
<h2>9. Launch is the middle, not the end</h2>
<p>After launch come small fixes, content updates, Google Search Console warnings and new features. I plan support from the start, so clients know who to call.</p>
<h2>10. Clear communication matters more than the stack</h2>
<p>Clients remember whether they got a reply and a straight answer. I share progress links, explain trade-offs in plain language and say no when something is not worth building.</p>
<h2>What this means if you hire me</h2>
<p>You get a written scope, a mobile-first build, progress links you can open on your phone, and a site you fully own. If that sounds right, <a href="/contact">send me a short enquiry</a> or message me on WhatsApp.</p>
HTML],

'slow-php-website-speed-checklist' => [
'seo_title' => 'Slow PHP Website? My 15-Point Speed Checklist | Nityanand',
'title' => 'Slow PHP Website? My 15-Point Speed Checklist (Hostinger and cPanel)',
'desc' => 'The 15 checks I run when a PHP website is slow on shared hosting: images, caching, database queries, fonts, scripts and Core Web Vitals.',
'date' => '2026-12-11', 'tag' => 'Performance',
'related' => [['/blog/securing-php-admin-panel','Securing a PHP admin panel'],['/blog/why-i-build-with-php-and-mysql','Why I still use plain PHP and MySQL'],['/blog/auto-deploy-php-github-hostinger','Auto-deploying PHP from GitHub to Hostinger'],['/contact','Get a speed review']],
'body' => <<<'HTML'
<p>Most of the sites I fix run PHP on shared hosting such as Hostinger or a cPanel server. They can be fast. When they are not, I go through this list in order, because the first items usually solve most of the problem.</p>
<h2>Images and media</h2>
<ol>
<li><strong>Resize images to the size they are shown.</strong> A 4000&nbsp;px phone photo shown at 400&nbsp;px is the most common problem I see.</li>
<li><strong>Use WebP or well-compressed JPEG.</strong> Aim for under 150&nbsp;KB for most images and under 250&nbsp;KB for the main hero image.</li>
<li><strong>Set width and height on every image</strong> so the layout does not jump while loading (this affects CLS).</li>
<li><strong>Lazy-load images below the first screen</strong>, but never the main image at the top (that hurts LCP).</li>
<li><strong>Remove autoplay sliders and background videos</strong> on mobile.</li>
</ol>
<h2>Server and caching</h2>
<ol start="6">
<li><strong>Turn on compression</strong> (gzip or Brotli) for HTML, CSS and JavaScript.</li>
<li><strong>Set browser caching</strong> for images, fonts, CSS and JS, and add a version number to CSS/JS links so updates still load.</li>
<li><strong>Use a recent PHP version</strong> (8.1 or newer). Older versions are slower and no longer get security fixes.</li>
<li><strong>Enable LiteSpeed or page caching</strong> where the host supports it, but exclude forms, carts and admin pages.</li>
</ol>
<h2>Code and database</h2>
<ol start="10">
<li><strong>Find slow database queries.</strong> Missing indexes on columns used in WHERE and ORDER BY are common in older PHP projects.</li>
<li><strong>Avoid queries inside loops.</strong> Loading 50 products with 50 separate queries is a classic slowdown.</li>
<li><strong>Do not start sessions on every public page</strong> unless needed; sessions stop pages from being cached.</li>
</ol>
<h2>Front end</h2>
<ol start="13">
<li><strong>Self-host one or two fonts</strong> instead of loading several families from external servers.</li>
<li><strong>Remove unused CSS and JavaScript libraries.</strong> Many sites load jQuery, two sliders and three icon sets for one menu.</li>
<li><strong>Defer non-critical scripts</strong> such as chat widgets and analytics.</li>
</ol>
<h2>How I measure</h2>
<p>I test with PageSpeed Insights on mobile, check the Core Web Vitals report in Search Console (LCP, INP and CLS), and, most importantly, open the site on a mid-range Android phone on mobile data. If it feels slow there, it is slow for your customers.</p>
<p>If your site is slow and you are not sure where to start, <a href="/contact">send me the link</a>. I will tell you which of these points apply to your site.</p>
HTML],

'securing-php-admin-panel' => [
'seo_title' => 'Securing a PHP Admin Panel: CSRF and Rate Limits | Nityanand',
'title' => 'Securing a PHP Site and Admin Panel: CSRF, Rate Limits and Prepared Statements',
'desc' => 'How I secure a PHP site and admin panel: prepared statements, CSRF tokens, rate limits, safe uploads, secrets out of Git and sessions done right.',
'date' => '2026-12-11', 'tag' => 'Security',
'related' => [['/work/the-hakiman','The Hakiman clean-up'],['/blog/otp-login-core-php','OTP login in core PHP'],['/blog/website-enquiries-to-whatsapp-php-mysql','Website enquiries to WhatsApp'],['/contact','Ask for a security check']],
'body' => <<<'HTML'
<p>Small business websites are rarely attacked by a person. They are attacked by bots that scan thousands of sites for the same weak spots. I have cleaned up spam injections, fake admin users and redirect hacks on PHP sites, and the cause was almost always one of the points below.</p>
<h2>1. Protect the admin panel</h2>
<ul>
<li>Use a long, unique password and store it as a hash (PHP's <code>password_hash</code>), never in plain text.</li>
<li>Limit login attempts and log them.</li>
<li>Expire sessions after inactivity and regenerate the session ID after login.</li>
<li>Remove default or shared accounts that former staff or developers used.</li>
</ul>
<h2>2. Use prepared statements for every database query</h2>
<p>SQL injection is still the most common serious bug I find in older PHP projects. Any query that includes user input must use PDO or MySQLi prepared statements. No exceptions for "small" forms.</p>
<h2>3. Validate and escape everything</h2>
<p>Validate input on the server (not just in the browser) and escape output with <code>htmlspecialchars</code>. This stops cross-site scripting through forms, search boxes and comments.</p>
<h2>4. Add CSRF tokens to forms</h2>
<p>Admin forms that change data should include a CSRF token so another site cannot submit them on your behalf.</p>
<h2>5. Lock down file uploads</h2>
<p>Allow only the file types you need, check the real file type, rename uploaded files and never let PHP run inside the uploads folder.</p>
<h2>6. Keep secrets out of public folders and Git</h2>
<p>Database passwords and API keys belong in a config file outside <code>public_html</code>, not in code pushed to GitHub. Block direct access to folders such as <code>includes</code> and <code>storage</code>.</p>
<h2>7. Turn off error display on the live site</h2>
<p>Errors shown on screen reveal file paths and queries. Log them privately instead.</p>
<h2>8. Add basic spam protection</h2>
<p>A hidden honeypot field and a per-IP limit stop most form spam without annoying real visitors with puzzles.</p>
<h2>9. Update PHP and libraries</h2>
<p>Old PHP versions and outdated plugins are open doors. Plan updates at least once a year.</p>
<h2>10. Keep backups you have actually tested</h2>
<p>Daily backups of files and database, kept outside the same server, and a restore you have tried once. A backup you cannot restore is not a backup.</p>
<p>When I took over <a href="/work/the-hakiman">The Hakiman</a> e-commerce site, part of the work was exactly this kind of hardening alongside fixing the cart. If you are unsure about your own site, <a href="/contact">ask me for a security check</a>.</p>
HTML],

'otp-login-core-php' => [
'seo_title' => 'OTP Login in Core PHP: SMS, WhatsApp or Email | Nityanand',
'title' => 'OTP Login in Core PHP: SMS, WhatsApp or Email, and the Rules I Follow',
'desc' => 'When to use SMS, WhatsApp or email OTP for logins in core PHP, what each one costs you in reliability, and the security rules I follow.',
'date' => '2026-12-11', 'tag' => 'Development',
'related' => [['/work/vexa-crm','Vexa CRM (OTP login)'],['/work/fitsmart','FitSmart (OTP login)'],['/blog/securing-php-admin-panel','Securing a PHP admin panel']],
'body' => <<<'HTML'
<p>Most Indian users prefer logging in with their mobile number instead of remembering a password. I have built OTP login for CRMs, a wellness app and customer portals. Here is how I decide which channel to use.</p>
<h2>SMS OTP</h2>
<p><strong>Good for:</strong> customer-facing apps where everyone has a mobile number. <strong>Things to know:</strong> in India, transactional SMS needs a registered sender ID and DLT-approved templates, which takes some paperwork and a few days. Cost is per SMS, so you must protect the endpoint from abuse.</p>
<h2>WhatsApp OTP</h2>
<p><strong>Good for:</strong> businesses already using WhatsApp with customers. Delivery is reliable and the message looks familiar. <strong>Things to know:</strong> it needs the WhatsApp Business Platform through an approved provider and authentication templates. Some users still prefer SMS, so offer SMS as a fallback.</p>
<h2>Email login link or code</h2>
<p><strong>Good for:</strong> B2B tools, agencies and international users. It is cheap, but emails land in spam more often and users switch apps to find the code.</p>
<h2>Security rules I always apply</h2>
<ul>
<li>Six-digit codes that expire in five to ten minutes and can be used once.</li>
<li>Store only a hash of the OTP, never the plain code.</li>
<li>Limit requests per number and per IP, with a waiting time before resending.</li>
<li>Limit wrong attempts and lock temporarily after too many.</li>
<li>Do not reveal whether a number is registered.</li>
<li>Keep SMS balances and provider settings out of the client's admin panel; they belong in an internal settings area.</li>
</ul>
<h2>PIN after OTP</h2>
<p>For apps that staff open many times a day, I often use OTP once and then a four-digit PIN on that device, as in the Awadh Tiles dealer app. It is faster for users and saves OTP costs.</p>
<p>If you are planning a portal or app with mobile login, <a href="/contact">tell me about it</a> and I will suggest the simplest setup that fits your users and budget.</p>
HTML],

'website-handover-checklist' => [
'seo_title' => 'Taking Over a Site From Another Developer | Nityanand',
'title' => 'Taking Over a Site From Another Developer: The Handover Checklist I Use',
'desc' => 'Moving your website or app to a new developer: the logins, files, code, database and documents to collect from your old developer before you switch.',
'date' => '2026-12-11', 'tag' => 'Guides',
'related' => [['/blog/domain-hosting-email-ownership','Domain, hosting and email ownership'],['/blog/auto-deploy-php-github-hostinger','Auto-deploying PHP from GitHub'],['/contact','Talk about a takeover']],
'body' => <<<'HTML'
<p>A good part of my work is taking over websites and apps that another developer or agency built. The technical work is the easy part. The hard part is getting access. Before you switch, collect everything on this list.</p>
<h2>Accounts and logins</h2>
<ul>
<li>Domain registrar login (GoDaddy, Hostinger, BigRock etc.) in your own name.</li>
<li>Hosting or server login, including cPanel/hPanel and SSH if used.</li>
<li>DNS manager, if DNS is managed separately (for example Cloudflare).</li>
<li>Business email admin (Google Workspace, Zoho, Hostinger email).</li>
<li>Website admin panel with an owner-level account.</li>
<li>Google Search Console, Google Analytics, Google Business Profile and Meta ad accounts, with you as owner.</li>
<li>Payment gateway, SMS, WhatsApp and any API provider accounts.</li>
<li>Google Play Console / Apple developer account for apps, in your company's name.</li>
</ul>
<h2>Code and data</h2>
<ul>
<li>The full source code, ideally in a Git repository you own (GitHub or similar).</li>
<li>A recent database backup and file backup (uploads, images, documents).</li>
<li>For apps: source code, signing keys or keystore and passwords.</li>
<li>Any paid themes, plugins or licences and who they are registered to.</li>
</ul>
<h2>Knowledge</h2>
<ul>
<li>A short note of how the site is deployed and where config files live.</li>
<li>Cron jobs, scheduled tasks and third-party integrations.</li>
<li>Known bugs and pending work.</li>
</ul>
<h2>What I do after receiving access</h2>
<p>I change passwords, remove old users, take a fresh backup, move the code into a repository you own, and write short project notes so the next change does not start from zero. Then we fix what is urgent and plan the rest.</p>
<p>If your developer has stopped responding or you want a second opinion before switching, <a href="/contact">contact me</a>.</p>
HTML],

'domain-hosting-email-ownership' => [
'seo_title' => 'Domain, Hosting and Email: Who Should Own What | Nityanand',
'title' => 'Domain, Hosting and Business Email: Who Should Own What',
'desc' => 'Who should own the domain, hosting, business email and code of a website, and the setup I use so a business never loses access to its own site.',
'date' => '2026-12-11', 'tag' => 'Guides',
'related' => [['/blog/website-handover-checklist','Handover checklist'],['/blog/auto-deploy-php-github-hostinger','Code in a repository you own'],['/contact','Ask a question']],
'body' => <<<'HTML'
<p>If your website stopped working tomorrow, could you log in and fix it with another developer? For many small businesses the honest answer is no, because someone else owns the accounts. Here is the setup I recommend to every client.</p>
<h2>Domain name: always yours</h2>
<p>Register the domain in the business owner's name and email, with auto-renew on and a valid card or UPI mandate. The developer can be added as a user or given temporary access. Losing a domain is the most expensive mistake on this list.</p>
<h2>Hosting: yours, or clearly written in the contract</h2>
<p>Ideally the hosting account is also in your name. If your developer hosts the site on their server, the contract should say who owns the data, how backups work and how you can move the site if you leave.</p>
<h2>Business email: separate from the website if possible</h2>
<p>Email on the same cheap hosting as the website is fine for very small teams. For anything important, a dedicated email service reduces the risk of losing email when the website has a problem.</p>
<h2>Google and Meta accounts: you are the owner</h2>
<p>Google Business Profile, Search Console, Analytics and Meta Business accounts should list the business owner as owner. Developers and marketers should be added as users with the access they need, not as the only owner.</p>
<h2>App store accounts: in the company's name</h2>
<p>Google Play Console and Apple developer accounts should be registered to your business. Moving an app between accounts later is slow and sometimes not possible.</p>
<h2>Code: in a repository you can access</h2>
<p>Ask for the code to be kept in a Git repository where you are an owner or at least have read access. It costs nothing and protects your investment.</p>
<h2>A simple ownership sheet</h2>
<p>Keep one private document listing each account, the login email, the renewal date and who has access. Review it once a year.</p>
<p>When I build for clients, I set up accounts in their name from day one. If you are not sure who owns your current setup, <a href="/contact">I can help you check</a>.</p>
HTML],

'website-enquiries-to-whatsapp-php-mysql' => [
'seo_title' => 'Website Enquiries to WhatsApp With PHP and MySQL | Nityanand',
'title' => 'Sending Website Enquiries to WhatsApp With PHP and MySQL',
'desc' => 'How I send website form enquiries to WhatsApp with PHP and MySQL: saving every lead first, scoring it, and alerting the owner on WhatsApp.',
'date' => '2026-12-11', 'tag' => 'Development',
'related' => [['/blog/securing-php-admin-panel','Securing the form and admin'],['/work/vexa-crm','Vexa CRM'],['/contact','Ask about this setup']],
'body' => <<<'HTML'
<p>An enquiry that waits in an email inbox for two days is usually a lost customer. For my own sites and for clients, I use a simple setup that makes sure every enquiry is stored, seen within minutes and followed up.</p>
<h2>1. A short form</h2>
<p>Name, phone or WhatsApp number, what they need and an optional message. Spam is blocked with a hidden honeypot field and a per-IP limit instead of an annoying puzzle.</p>
<h2>2. Save first, then notify</h2>
<p>The form saves the enquiry in a MySQL table and also in a backup file on the server. If the database is down for a moment, the enquiry is still kept. Notifications come after saving, so a failed alert never loses a lead.</p>
<h2>3. Instant WhatsApp alert</h2>
<p>A scheduled job checks for new enquiries every couple of minutes and sends the owner a WhatsApp message with the name, number, need and the page it came from. The owner can reply to the customer straight from the phone.</p>
<h2>4. One inbox for several websites</h2>
<p>If a business has more than one website, all forms can write to the same table with a "site" column. The admin panel shows every enquiry in one list with a filter by website. I use exactly this setup for my own sites.</p>
<h2>5. A small CRM on top</h2>
<p>Each enquiry gets a status (new, contacted, quoted, won, lost), notes and a follow-up date. A "due today" list and a WhatsApp reminder for follow-ups stop leads from being forgotten.</p>
<h2>6. Simple lead score</h2>
<p>When the form asks for budget and timeline, the system can mark enquiries as hot, warm or cold, so the owner calls the best ones first.</p>
<h2>Privacy basics</h2>
<p>The database login lives outside the public folder, the admin panel is password-protected, and the privacy policy explains how enquiries are stored. Only the business owner sees the data.</p>
<p>This setup works on ordinary PHP hosting and does not need a monthly CRM subscription. If you want it on your website, <a href="/contact">send me a short enquiry</a>.</p>
HTML],

'why-i-build-with-php-and-mysql' => [
'seo_title' => 'Why I Still Build With Plain PHP and MySQL | Nityanand',
'title' => 'Why I Still Build Business Software With Plain PHP and MySQL',
'desc' => 'Why I still build business software in plain PHP and MySQL: fast hosting, easy handover, few dependencies, and where I do use other tools.',
'date' => '2026-12-11', 'tag' => 'Development',
'related' => [['/portfolio','Websites and apps I built'],['/blog/lessons-from-250-websites-built','10 lessons from 250+ websites'],['/contact','Talk about a project']],
'body' => <<<'HTML'
<p>Developers often ask why I build CRMs, booking platforms and admin panels in plain PHP and MySQL instead of a popular framework. The short answer: for most small and medium businesses in India, it is the cheapest system to host, the easiest to hand over and fast enough.</p>
<h2>It runs on the hosting businesses already have</h2>
<p>Almost every Indian hosting plan supports PHP and MySQL. My clients do not need a separate Node server, a container platform or a monthly cloud bill to run a CRM for ten users.</p>
<h2>It is easy to hand over</h2>
<p>Many developers across India know PHP. If a client later wants someone else to maintain the system, they can find that person. I keep the code simple, use clear folders and leave project notes.</p>
<h2>It is fast enough for real workloads</h2>
<p>With proper indexes, prepared statements and a little caching, PHP comfortably handles the traffic of a local business, a dealer network or a membership app. Systems like <a href="/work/vexa-crm">Vexa CRM</a> and <a href="/work/fitsmart">FitSmart</a> run on this stack.</p>
<h2>What I do differently from "old PHP"</h2>
<ul>
<li>PHP 8 with strict types where it helps.</li>
<li>PDO prepared statements for every query.</li>
<li>Passwords hashed, CSRF tokens on forms, secrets outside the web root.</li>
<li>Code in Git, deployed from GitHub, with notes on what each file does.</li>
</ul>
<h2>When I choose something else</h2>
<ul>
<li><strong>Flutter</strong> for Android and iOS apps, connected to a PHP API.</li>
<li><strong>Next.js or React</strong> when a project already uses it or needs a highly interactive front end.</li>
<li><strong>A framework</strong> when a larger team will work on the code for years.</li>
</ul>
<p>The right stack depends on who will run, pay for and maintain the system. If you are planning software for your business, <a href="/contact">tell me about the workflow</a> and I will suggest what fits.</p>
HTML],

'auto-deploy-php-github-hostinger' => [
'seo_title' => 'Auto-Deploy a PHP Site From GitHub to Hostinger | Nityanand',
'title' => 'Auto-Deploying a PHP Site From GitHub to Hostinger (and What It Caught)',
'desc' => 'How I deploy a plain PHP site by pushing to GitHub: Hostinger Git deploy, a CI lint check, secrets kept out of Git, and the bugs it caught.',
'date' => '2026-12-15', 'tag' => 'Deployment',
'related' => [['/blog/securing-php-admin-panel','Securing a PHP admin panel'],['/blog/scheduled-publish-blog-plain-php','Scheduled blog posts without cron'],['/blog/website-handover-checklist','Handover checklist']],
'body' => <<<'HTML'
<p>This website is plain PHP with no build step, and it goes live in exactly one way: I push to the <code>main</code> branch on GitHub. I never edit files in the hosting file manager any more. Here is the setup and what it caught.</p>
<h2>The problem</h2>
<p>Uploading files by FTP or editing them in a hosting file manager has two weak spots: it is easy to overwrite a newer file with an older copy, and nothing stops a small syntax error from reaching the live site. I wanted every change to be recorded, checked and reversible.</p>
<h2>My approach</h2>
<ul>
<li><b>GitHub is the source of truth.</b> Hostinger's Git deployment pulls the repository into <code>public_html</code> on every push to <code>main</code>.</li>
<li><b>A CI job runs before I trust the push.</b> GitHub Actions lints every PHP file on PHP 8.1 to 8.4 and smoke-tests the main URLs with PHP's built-in server.</li>
<li><b>No secrets in Git.</b> The database login lives in a private folder one level above <code>public_html</code>; the repository only has a sample file.</li>
</ul>
<pre><code>- name: Lint every PHP file
  run: |
    find . -type f -name '*.php' -print0 |
      while IFS= read -r -d '' f; do php -l "$f"; done

- name: Smoke test
  run: |
    php -S 127.0.0.1:8080 tests/router.php &amp;
    for path in / /portfolio /contact /about; do
      code=$(curl -s -o /tmp/p.html -w '%{http_code}' "http://127.0.0.1:8080$path")
      test "$code" = "200"
    done</code></pre>
<p>The same job also checks that the staging domain sends <code>noindex</code> while the real domain stays indexable, so a test copy never ends up in Google.</p>
<h2>What broke</h2>
<p><b>A real 404 that returned 200.</b> Unknown URLs showed "Page not found" but sent status 200, because <code>http_response_code(404)</code> ran after HTML had already started. The fix was to decide whether the route exists before printing anything.</p>
<pre><code>$routeExists = $path === '' || $meta !== null || $project !== null || $post !== null;
if (!$routeExists) { http_response_code(404); $canonical = ''; }
head($title, $desc, $canonical, $person, $robots); // output starts only here</code></pre>
<p><b>Enquiries saved only to the backup file.</b> The form wrote to JSON but never reached MySQL. The cause was simple: the private <code>db-config.php</code> had never been created on the server, because it is (correctly) not in Git. Every deploy checklist I write now has a line for server-only files.</p>
<h2>The final setup</h2>
<p>Push to <code>main</code>, CI goes green, Hostinger pulls, done. Rollback is a <code>git revert</code> and another push.</p>
HTML],

'scheduled-publish-blog-plain-php' => [
'seo_title' => 'Scheduled Blog Posts in Plain PHP Without Cron | Nityanand',
'title' => 'A Scheduled-Publish Blog in Plain PHP, Without Cron',
'desc' => 'How this blog publishes posts on a future date with no cron and no database: a date check on page load, the same rule in the sitemap, and drafts.',
'date' => '2026-12-18', 'tag' => 'PHP',
'related' => [['/blog/auto-deploy-php-github-hostinger','Auto-deploying PHP from GitHub'],['/blog/why-i-build-with-php-and-mysql','Why I still use plain PHP'],['/blog/slow-php-website-speed-checklist','PHP speed checklist']],
'body' => <<<'HTML'
<p>I wanted to write several posts in one sitting but publish them over a few weeks. The blog on this site has no database and no admin panel: posts are a PHP array in one file. Shared hosting cron is clumsy, so I skipped it.</p>
<h2>The problem</h2>
<p>When I first added a batch of posts, every one of them carried the same date. Readers and search engines see ten posts appear on one day, which looks like bulk content even when it is not.</p>
<h2>My approach: check the date when the page loads</h2>
<p>Each post has a <code>date</code>. A post whose date is in the future simply does not exist yet: it is not listed, its URL returns 404, and it is not in the sitemap. A <code>draft</code> flag hides a post until I finish it.</p>
<pre><code>$posts = array_filter(
    require __DIR__ . '/content/blog.php',
    fn($p) =&gt; empty($p['draft']) &amp;&amp; strtotime($p['date']) &lt;= time()
);
$post = str_starts_with($path, 'blog/') ? ($posts[substr($path, 5)] ?? null) : null;</code></pre>
<p>Because the filter runs before routing, the list page, the post page and the "latest posts" block on the home page all follow the same rule. Nothing has to "run" at midnight: the first visit after the date shows the post.</p>
<h2>The sitemap uses the same rule</h2>
<pre><code>// sitemap.php, served as /sitemap.xml through a rewrite rule
foreach (require __DIR__ . '/content/blog.php' as $slug =&gt; $post) {
    if (!empty($post['draft']) || strtotime($post['date']) &gt; time()) continue;
    $urls['/blog/' . $slug] = $post['updated'] ?? $post['date'];
}</code></pre>
<h2>What to watch</h2>
<ul>
<li><b>Time zone.</b> <code>strtotime('2026-12-18')</code> means midnight in the server's time zone. I set <code>Asia/Kolkata</code> so the post appears at midnight in India, not at 5:30 am.</li>
<li><b>Caching.</b> Pages are cached for five minutes, so a scheduled post can appear up to five minutes late. That is fine for a blog.</li>
<li><b>The sitemap follows the same rule.</b> <code>/sitemap.xml</code> is generated by PHP on each request from the same post list, so a scheduled post enters the sitemap on its day without a rebuild or a deploy.</li>
</ul>
HTML],

'angel-one-smartapi-mcx-rates-php' => [
'draft' => true,
'title' => 'Live MCX Gold and Silver Rates in PHP With Angel One SmartAPI',
'desc' => 'How I pull live MCX gold and silver rates from Angel One SmartAPI in PHP, cache them, and serve them to several jewellery websites from one rate API.',
'date' => '2026-12-22', 'tag' => 'APIs',
'related' => [['/work/metal-rate-api','Metal Rate API'],['/work/narayan-jewellers','Narayan Jewellers']],
'body' => <<<'HTML'
<p>DRAFT — needs Nityanand's first-hand details before publishing: login/session flow you used, which instrument tokens, how often you poll, how you cache, what broke (token expiry, market holidays, rate limits) and the final fix. Add a short PHP snippet from the real Metal Rate API (no keys).</p>
HTML],

'flutter-webview-app-play-store-rejection' => [
'draft' => true,
'title' => 'Fixing a Flutter WebView App Rejected Under Google Play Policy',
'desc' => 'The Play Store rejection I got for a Flutter WebView app, what the policy actually wanted, and the changes that got it approved.',
'date' => '2026-12-29', 'tag' => 'Flutter',
'related' => [['/work/the-fortune-pathway','The Fortune Pathway app']],
'body' => <<<'HTML'
<p>DRAFT — needs: the exact rejection reason/policy name, the app (e.g. The Fortune Pathway), what you changed (native screens, offline page, account deletion, privacy policy, permissions), and how long re-review took. Add screenshots of the policy email (redacted).</p>
HTML],

'flutter-webview-app-fast' => [
'draft' => true,
'title' => 'Making a Flutter WebView App Feel Fast: Caching, Splash and an Offline Page',
'desc' => 'What I do to make a Flutter WebView app feel like a native app: splash timing, caching, a proper offline page and handling the back button.',
'date' => '2027-01-05', 'tag' => 'Flutter',
'related' => [['/work/the-fortune-pathway','The Fortune Pathway app']],
'body' => <<<'HTML'
<p>DRAFT — needs: your real Flutter setup (webview package and version), splash approach, cache settings, offline page, back-button handling, before/after timings you measured, and what broke.</p>
HTML],

'flutter-app-core-php-rest-api-token-login' => [
'draft' => true,
'title' => 'Connecting a Flutter App to a Core-PHP REST API With Token Login',
'desc' => 'How I connect a Flutter app to a core-PHP REST API: OTP login, issuing and storing a token, protecting endpoints and handling expiry.',
'date' => '2027-01-12', 'tag' => 'Flutter',
'related' => [['/work/awadh-tiles-gallery','Awadh Tiles dealer app'],['/blog/otp-login-core-php','OTP login in core PHP']],
'body' => <<<'HTML'
<p>DRAFT — needs: your token format and storage (DB table, expiry), the PHP middleware you use, how the Flutter app stores and refreshes the token, the OTP + PIN flow from Awadh Tiles, and one bug you hit.</p>
HTML],

'flutter-php-stock-catalogue-app' => [
'draft' => true,
'title' => 'How I Built a Stock Catalogue App With an Admin Panel (Flutter + PHP)',
'desc' => 'Build notes from a dealer catalogue app: Flutter screens, a PHP and MySQL admin panel, live stock, orders and OTP/PIN login.',
'date' => '2027-01-19', 'tag' => 'Flutter',
'related' => [['/work/awadh-tiles-gallery','Awadh Tiles dealer app']],
'body' => <<<'HTML'
<p>DRAFT — needs: data model (products, stock, dealers, orders), how stock stays in sync, image handling, the hardest problem, time taken and what you would do differently. Add app screenshots.</p>
HTML],

'play-store-release-checklist' => [
'draft' => true,
'title' => 'The Play Store Release Checklist I Follow for Client Apps',
'desc' => 'My checklist before pressing release on Google Play: signing, versioning, store listing, data safety form, privacy policy, testing tracks and review times.',
'date' => '2027-01-26', 'tag' => 'Android',
'related' => [['/work/the-fortune-pathway','The Fortune Pathway app'],['/work/awadh-tiles-gallery','Awadh Tiles dealer app']],
'body' => <<<'HTML'
<p>DRAFT — needs: your actual checklist items, which account the app is published under, testing track you use, data safety answers you commonly give, and review times you have seen.</p>
HTML],

];
