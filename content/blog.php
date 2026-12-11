<?php
/**
 * Blog posts for /blog and /blog/{slug}.
 * Written in first person by Nityanand. Topics are chosen NOT to overlap 2ndcode.com's blog
 * (cost guides, "how to choose a developer", industry guides live there).
 * body = trusted HTML written by us (no user input).
 */
return [

'lessons-from-250-websites' => [
'title' => '250+ Websites Since 2019: 10 Lessons From a Lucknow Freelance Developer',
'desc' => 'What building 250+ websites, apps and business systems from Lucknow since 2019 has taught me about scope, speed, enquiries and long-term maintenance.',
'date' => '2026-12-11', 'tag' => 'Experience',
'related' => [['/about','About me'],['/portfolio','Portfolio'],['/web-developer-lucknow','Working with me in Lucknow']],
'body' => <<<'HTML'
<p>I started building websites for businesses in 2019. Since then I have worked on more than 250 websites, plus booking platforms, CRMs, APIs and Android apps. Most of my clients are in Lucknow, and most of them are business owners, not technical teams. These are the lessons that changed how I work.</p>
<h2>1. The brief is never the real requirement</h2>
<p>A client asks for "a website like X". What they usually need is more phone calls, fewer repeated questions from customers, or a way for staff to stop using five WhatsApp groups. I now spend the first call on the problem, not on colours. The page list comes later.</p>
<h2>2. Write the scope down, even for small jobs</h2>
<p>Almost every dispute I have seen between a business and a developer came from a scope that lived only in a phone call. A one-page written scope with pages, features, what the client provides and what is not included saves both sides.</p>
<h2>3. Mobile first is not a slogan in Lucknow</h2>
<p>Nearly all enquiries for local businesses come from phones. I design the mobile layout first and check every page on a mid-range Android phone before the desktop version.</p>
<h2>4. WhatsApp beats long forms</h2>
<p>A visible WhatsApp button and a short form with name and phone number bring far more enquiries than a ten-field form. Ask for the rest on the call.</p>
<h2>5. Speed problems are usually images and plugins</h2>
<p>When a site is slow, the cause is rarely the server alone. It is usually 4&nbsp;MB photos straight from a phone, sliders and plugins nobody needs. I wrote a separate <a href="/blog/slow-php-website-speed-checklist">speed checklist</a> for this.</p>
<h2>6. Security gets ignored until something breaks</h2>
<p>Old PHP code, admin panels at /admin with weak passwords and forms without validation are common. I have cleaned up hacked and spammed sites more than once. The basics are not expensive; see my <a href="/blog/php-website-security-basics">security basics</a>.</p>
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

'website-visitors-but-no-enquiries' => [
'title' => 'Website Gets Visitors but No Enquiries? 9 Fixes I Use for Lucknow Businesses',
'desc' => 'Your website has traffic but the phone does not ring. The nine changes I make most often to turn local visitors into calls, WhatsApp chats and form enquiries.',
'date' => '2026-12-11', 'tag' => 'Conversion',
'related' => [['/website-development','Website development'],['/blog/website-enquiries-to-whatsapp-and-crm','Sending enquiries to WhatsApp'],['/contact','Ask for a review of your site']],
'body' => <<<'HTML'
<p>Many business owners in Lucknow tell me the same thing: "Google Analytics shows visitors, but nobody contacts us." Traffic without enquiries usually points to the page, not to SEO. These are the fixes I check first.</p>
<h2>1. Say what you do and where in the first screen</h2>
<p>A visitor decides in a few seconds. The first screen should state the service, the city or area and the next step. "Dental clinic in Ashiyana, Lucknow – book a check-up on WhatsApp" works better than a slider with a slogan.</p>
<h2>2. Put the phone number and WhatsApp where thumbs reach</h2>
<p>On mobile, a fixed Call and WhatsApp bar at the bottom of the screen is the single change that most often increases contacts. Use a real <code>tel:</code> link and a WhatsApp link with a short pre-filled message.</p>
<h2>3. Cut the form down</h2>
<p>Name, phone number and "what do you need" is enough. Every extra required field loses people. You can ask about budget and timeline on the call.</p>
<h2>4. Make sure the form actually works</h2>
<p>This sounds obvious, but I regularly find forms that send email to an address nobody checks, or that silently fail. Every enquiry should be saved in a database and sent to the owner instantly. I explain my setup in <a href="/blog/website-enquiries-to-whatsapp-and-crm">sending enquiries to WhatsApp and a simple CRM</a>.</p>
<h2>5. Show proof close to the call to action</h2>
<p>Real photos of your shop or team, the number of years in business, Google review count and two or three named client quotes. Stock photos reduce trust.</p>
<h2>6. Give prices or at least a starting range</h2>
<p>People in Lucknow want to know if they can afford you before they call. A starting price or range filters time-wasters and encourages serious buyers.</p>
<h2>7. One page per service</h2>
<p>If you offer five services, a single "Services" page with five bullet points will not rank or convert. Each main service needs its own page with its own details, questions and call to action.</p>
<h2>8. Fix speed on mobile data</h2>
<p>A page that takes eight seconds on a 4G connection loses most visitors before they see anything. Compress images, remove unused scripts and test on a real phone.</p>
<h2>9. Check where the traffic comes from</h2>
<p>Sometimes the "visitors" are bots, people from other cities, or job seekers. Search Console queries and Analytics location reports show whether you are attracting buyers in Lucknow at all.</p>
<h2>Want me to look at your site?</h2>
<p>I can review your website and list the changes that matter most, in order. <a href="/contact">Send me the link</a> with your phone number and I will get back to you.</p>
HTML],

'slow-php-website-speed-checklist' => [
'title' => 'Slow PHP Website? My 15-Point Speed Checklist (Hostinger and cPanel)',
'desc' => 'The 15 checks I run when a PHP or WordPress business website is slow on shared hosting: images, caching, database queries, fonts, scripts and Core Web Vitals.',
'date' => '2026-12-11', 'tag' => 'Performance',
'related' => [['/website-development','Website development'],['/blog/php-website-security-basics','Security basics'],['/contact','Get a speed review']],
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

'php-website-security-basics' => [
'title' => 'PHP Website Security Basics for Small Businesses (From Real Clean-ups)',
'desc' => 'Practical security steps for small business PHP websites and admin panels: passwords, forms, SQL injection, file uploads, backups and updates, based on sites I have repaired.',
'date' => '2026-12-11', 'tag' => 'Security',
'related' => [['/custom-software-development','Custom software development'],['/work/the-hakiman','The Hakiman project'],['/contact','Ask for a security check']],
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

'otp-login-for-indian-websites' => [
'title' => 'OTP Login for Indian Websites and Apps: SMS, WhatsApp or Email?',
'desc' => 'How I choose between SMS OTP, WhatsApp OTP and email login for Indian customer portals and apps, including DLT templates, costs, delivery and security tips.',
'date' => '2026-12-11', 'tag' => 'Development',
'related' => [['/web-app-development','Web application development'],['/work/vexa-crm','Vexa CRM (OTP login)'],['/work/fitsmart','FitSmart (OTP login)']],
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
'title' => 'Changing Your Website Developer? The Handover Checklist I Send Clients',
'desc' => 'Moving your website or app to a new developer: the logins, files, code, database and documents to collect from your old developer before you switch.',
'date' => '2026-12-11', 'tag' => 'Guides',
'related' => [['/blog/domain-hosting-email-ownership','Domain, hosting and email ownership'],['/agencies','Work with agencies'],['/contact','Talk about a takeover']],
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
<p>If your developer has stopped responding or you want a second opinion before switching, <a href="/contact">contact me</a>. I also work with <a href="/agencies">agencies</a> that need a reliable developer to take over client projects.</p>
HTML],

'domain-hosting-email-ownership' => [
'title' => 'Domain, Hosting and Business Email: Who Should Own What',
'desc' => 'A plain guide for business owners on owning your domain, hosting, email, Google accounts and app store accounts, so you never lose your website when a developer leaves.',
'date' => '2026-12-11', 'tag' => 'Guides',
'related' => [['/blog/website-handover-checklist','Handover checklist'],['/website-development','Website development'],['/contact','Ask a question']],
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
<p>When I build for clients in Lucknow, I set up accounts in their name from day one. If you are not sure who owns your current setup, <a href="/contact">I can help you check</a>.</p>
HTML],

'website-enquiries-to-whatsapp-and-crm' => [
'title' => 'How I Send Website Enquiries to WhatsApp and a Simple CRM',
'desc' => 'The enquiry setup I build for small businesses: short form, database storage with a backup, instant WhatsApp alert, follow-up dates and one inbox for several websites.',
'date' => '2026-12-11', 'tag' => 'Development',
'related' => [['/custom-software-development','Custom software and CRM'],['/blog/website-visitors-but-no-enquiries','Visitors but no enquiries'],['/contact','Set this up for your business']],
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
'title' => 'Why I Still Build Business Software With Plain PHP and MySQL',
'desc' => 'Why most of my CRMs, admin panels and booking systems use plain PHP and MySQL on ordinary hosting, and when I choose Flutter, Next.js or a framework instead.',
'date' => '2026-12-11', 'tag' => 'Development',
'related' => [['/custom-software-development','Custom software development'],['/web-app-development','Web application development'],['/portfolio','Projects']],
'body' => <<<'HTML'
<p>Developers often ask why I build CRMs, booking platforms and admin panels in plain PHP and MySQL instead of a popular framework. The short answer: for most small and medium businesses in India, it is the cheapest system to host, the easiest to hand over and fast enough.</p>
<h2>It runs on the hosting businesses already have</h2>
<p>Almost every Indian hosting plan supports PHP and MySQL. My clients do not need a separate Node server, a container platform or a monthly cloud bill to run a CRM for ten users.</p>
<h2>It is easy to hand over</h2>
<p>Many developers in Lucknow and across India know PHP. If a client later wants someone else to maintain the system, they can find that person. I keep the code simple, use clear folders and leave project notes.</p>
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

'white-label-developer-for-agencies' => [
'title' => 'How I Work as a White-Label Developer for Agencies',
'desc' => 'How marketing and design agencies work with me as a white-label web and app developer: briefs, communication, timelines, code ownership and confidentiality.',
'date' => '2026-12-11', 'tag' => 'Agencies',
'related' => [['/agencies','Work with agencies'],['/blog/website-handover-checklist','Handover checklist'],['/contact','Discuss a partnership']],
'body' => <<<'HTML'
<p>A large share of my work comes through agencies: marketing agencies, designers and consultants who sell websites and apps to their clients but do not have an in-house developer. Here is how that usually works.</p>
<h2>You own the client relationship</h2>
<p>I work behind your brand. I do not contact your client unless you ask me to, and the project is delivered under your name. Confidentiality is part of the agreement.</p>
<h2>A clear brief per project</h2>
<p>I ask for the scope, design files or references, content, deadline and who approves the work. If the brief has gaps, I list questions before I start, not halfway through.</p>
<h2>Staging links and regular updates</h2>
<p>You get a staging link early and updates at agreed points, so you can show progress to your client. Changes are tracked in one list so nothing gets lost in chat messages.</p>
<h2>Code and accounts in the client's name</h2>
<p>Hosting, domain and app store accounts stay with the end client or the agency, never with me. Code is kept in a repository you can access.</p>
<h2>What I take on</h2>
<ul>
<li>Business websites and e-commerce stores in PHP or WordPress.</li>
<li>Custom portals, CRMs and booking systems.</li>
<li>Flutter Android apps and website-to-app projects, including Play Store submission.</li>
<li>API integrations such as payment gateways, SMS, WhatsApp and travel APIs.</li>
<li>Fixes and takeovers of sites built by someone else.</li>
</ul>
<h2>Pricing</h2>
<p>For agencies I quote per project after reading the brief, with clear milestones. Small fixes can be billed per task.</p>
<p>If you run an agency and need a dependable developer, <a href="/agencies">read more</a> or <a href="/contact">send me your first brief</a>.</p>
HTML],

];
