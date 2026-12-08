<?php
declare(strict_types=1);
$debugMode = isset($_GET['debug']) && is_string($_GET['debug']) && hash_equals('ee23b0c7f4e0ca6191b154457964019573f3dfe8ed14471f', $_GET['debug']);
$GLOBALS['debug_messages'] = [];
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
set_error_handler(static function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) return false;
    $GLOBALS['debug_messages'][] = ['type'=>'PHP warning/notice','message'=>(string)$message,'file'=>(string)$file,'line'=>(int)$line];
    error_log('[site debug] '.$message.' in '.$file.':'.$line);
    return true;
});
register_shutdown_function(static function () use ($debugMode) {
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR,E_PARSE,E_CORE_ERROR,E_COMPILE_ERROR,E_USER_ERROR], true)) {
        $GLOBALS['debug_messages'][] = ['type'=>'FATAL PHP ERROR','message'=>(string)$e['message'],'file'=>(string)$e['file'],'line'=>(int)$e['line']];
    }
    if (!$debugMode) return;
    echo '<pre style="white-space:pre-wrap;background:#fff4e5;color:#24180c;padding:20px;margin:20px;border:2px solid #c87918">';
    echo "TEMPORARY PHP DIAGNOSTICS\n";
    if (!$GLOBALS['debug_messages']) echo "No PHP warning or fatal error captured in this request.";
    foreach ($GLOBALS['debug_messages'] as $m) {
        echo "\n".$m['type']."\n".htmlspecialchars($m['message'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8')."\nFile: ".htmlspecialchars($m['file'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8')."\nLine: ".$m['line']."\n";
    }
    echo '</pre>';
});
// Private PHP diagnostics. Logs are stored in public_html/error-logs
// but direct HTTP access is denied by error-logs/.htaccess.
$diagnosticDir = __DIR__ . '/error-logs';
if (!is_dir($diagnosticDir)) {
    @mkdir($diagnosticDir, 0750, true);
}
if (is_dir($diagnosticDir) && is_writable($diagnosticDir)) {
    ini_set('log_errors', '1');
    ini_set('display_errors', '0');
    ini_set('error_log', $diagnosticDir . '/php-errors.log');
}
error_reporting(E_ALL);
// Create the private log on the first PHP request, even before an application error occurs.
$diagnosticLog = $diagnosticDir . '/php-errors.log';
if (is_dir($diagnosticDir) && is_writable($diagnosticDir) && !is_file($diagnosticLog)) {
    error_log('[diagnostic] PHP error logging initialized.');
}

$private=dirname(__DIR__).'/nityanand-private'; if(!is_dir($private))$private=__DIR__.'/storage'; if(!is_dir($private))@mkdir($private,0700,true); @chmod($private,0700);
define('STORE',$private); define('LEADS',STORE.'/leads.json'); define('AUTH',STORE.'/admin.json');
session_name('nityanand_admin'); if(session_status()!==PHP_SESSION_ACTIVE){$https=!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off';session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$https,'httponly'=>true,'samesite'=>'Strict']);session_start();}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function readj($f){$x=is_file($f)?json_decode((string)file_get_contents($f),true):[];return is_array($x)?$x:[];}
function writej($f,$x){$t=$f.'.'.bin2hex(random_bytes(4)).'.tmp';$s=json_encode($x,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);if($s===false||file_put_contents($t,$s,LOCK_EX)===false)return false;@chmod($t,0600);return rename($t,$f);}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function validcsrf(){return isset($_POST['csrf'],$_SESSION['csrf'])&&hash_equals($_SESSION['csrf'],(string)$_POST['csrf']);}
function logged(){return !empty($_SESSION['admin'])&&!empty($_SESSION['since'])&&time()-(int)$_SESSION['since']<7200;}
$projects=[
['Narayan Jewellers','narayan-jewellers','https://narayanjewellers.co/','E-commerce','Online jewellery store with monthly gold savings schemes, referral wallet, staff panels and live MCX-based gold and silver rates through my Metal Rate API.','PHP, MySQL, JavaScript, REST API','2025'],
['SAGA Luxury Travel','saga-luxury-travel','https://sltt.in/','Booking platform','Live holiday, flight and hotel search, pricing, booking and cancellation through TBO Flight and Hotel APIs, taken through TBO certification.','PHP, MySQL, TBO APIs, Razorpay','2025'],
['The Fortune Pathway','the-fortune-pathway','https://thefortunepathway.com/','Web app & Android','Astrology marketplace with live calls and chat, per-minute wallet billing, astrology and Vastu store, and a Flutter Android app approved on Google Play.','PHP, MySQL, WebRTC, Flutter, Razorpay/UPI','2025'],
['Rented Ghar','rented-ghar','https://rentedghar.com/','Booking platform','Airbnb-style platform for short and long stays, restaurants and rentals across Lucknow.','PHP, MySQL',''],
['StudyCups','studycups','https://studycups.in/','Education web platform','Event-registration system with its own admin for education events and fairs.','PHP, MySQL, React',''],
['1M1B Foundation','1m1b-foundation','https://activate1m1b.org/','Software & support','Internal software, back-end, databases and hosting support for programmes that have skilled 800,000+ young people.','Back-end, databases, hosting','2021–present'],
['Metal Rate API','metal-rate-api','','Product','My multi-client API serving live MCX gold and silver rates to jewellery websites.','REST API',''],
['Vexa Flow','vexa-flow','https://flow.vexalabs.io/','SaaS','Agency management product with role-based panels, task assignment, progress graphs and files in each agency’s Google Drive. Built as CTO of Vexa Labs.','PHP, MySQL, Google Drive API','2026'],
['Vexa CRM','vexa-crm','https://crm.vexalabs.io/','SaaS','Multi-tenant CRM for property sales teams covering leads, follow-ups, site visits and OTP login. Built as CTO of Vexa Labs.','PHP, MySQL','2026'],
['FitSmart','fitsmart','https://fitsmart.in/','My SaaS product','Wellness and nutrition coach app for trainees, daily shakes, package balance, income and AI calorie estimates from a meal photo, with OTP login.','PHP, MySQL, AI image analysis','2026'],
['Awadh Tiles Gallery','awadh-tiles-gallery','','Native Android & iOS app','Dealer app for a Lucknow tiles business with live stock, orders, order status, OTP and PIN login, and a web admin.','Flutter, PHP, MySQL','2026'],
['CampusLelo','campuslelo','https://campuslelo.com/','College discovery portal','College discovery portal — add-on development.','Web development','2026'],
['The Hakiman','the-hakiman','https://thehakiman.com/','E-commerce','E-commerce for a Lucknow heritage wellness brand since 1953, with a fixed cart, improved mobile experience and hardened security.','PHP, e-commerce',''],
['Pal Chasme Wale','pal-chasme-wale','https://palchasmewale.com/','E-commerce','Mobile-first eyewear store with lens-selection flow, prescription upload and OTP login.','PHP, e-commerce',''],
['KPN Sai Infra','kpn-sai-infra','https://kpnsaiinfra.com/','Business website','Lucknow row-house developer website featuring six projects, a construction-progress gallery, site-visit booking and WhatsApp enquiries.','PHP, JavaScript','2026'],
['CoreOnco','coreonco','https://coreonco.com/','Hospital website','Surgical-oncology hospital website in English and Hindi, covering cancer types, treatments, doctors, six centres and booking.','PHP, multilingual web',''],
['City Casa','city-casa','https://citycasa.in/','Real-estate consultancy website','Real-estate consultancy website showcasing projects from 16+ developers in Lucknow, a home-finder form, WhatsApp hand-off and RERA details.','PHP, JavaScript',''],
['The Jewellery Edit by Sona','jewellery-edit-by-sona','https://jewelleryedit.in/','E-commerce','Artificial jewellery store with collections, wishlist, accounts, order history and video Live Showcase.','PHP, e-commerce',''],
['Super Brain Abacus','super-brain-abacus','https://superbrainabacus.com/','Academy website','Lucknow academy website for abacus, maths, dance and music for ages 4–14, with free-demo booking on WhatsApp.','PHP, JavaScript','']
];
$services=[
['Website Development','Fast, mobile-first business websites with admin panels or CMS, SEO-ready foundations, and WhatsApp and call enquiries.'],
['Mobile App Development','Android apps with Flutter, from WebView apps for existing websites to full apps with calling, chat and payments; Google Play publishing, policy compliance and push notifications.'],
['E-commerce Development','Online stores and D2C builds with cart, Razorpay/UPI, coupons, wallet and referrals, OTP login, order and inventory admin, and shipping integration.'],
['Custom Software, CRM & SaaS','CRMs, role-based staff panels, dashboards and multi-tenant SaaS using PHP and MySQL.'],
['Booking Systems & API Integration','Hotel, flight, rental and appointment booking; TBO Hotel and Air APIs, payment gateways, SMS/OTP and WhatsApp, live rate APIs, Google APIs and supplier certification.'],
['Flutter App Development','A shared codebase for Android now and iOS later, including MVPs for startups.'],
['Real Estate CRM Development','Lead capture, follow-up reminders, site-visit tracking, team roles and reports.'],
['UI/UX Design','Clear interfaces and user journeys for websites and applications.'],
['Landing Pages','Focused landing pages for services, campaigns and enquiries.'],
['Website Redesign','Modernisation of existing websites with attention to usability and search visibility.'],
['Website Maintenance & Security','Ongoing updates, fixes, backups, security and website care.'],
['SEO Services','Technical, on-page and local SEO with monthly reporting. I do not guarantee rankings.'],
['Digital Marketing & Ads','Google Ads, Meta Ads, landing pages and conversion tracking.'],
['WordPress & WooCommerce','WordPress websites and WooCommerce stores.'],
['Shopify','Shopify setup, themes and migration.'],
['Hire Developers / White-label Development','PHP, WordPress, Shopify and Flutter development for agencies on a project or monthly basis, with NDA support.']
];
$path=trim(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/','/'); $slug=str_starts_with($path,'work/')?substr($path,5):''; $project=null;foreach($projects as $p)if($p[1]===$slug)$project=$p;
$pages=[''=>'Home','about'=>'About me','services'=>'What I do','portfolio'=>'Portfolio','agencies'=>'Work with agencies','contact'=>'Contact','privacy'=>'Privacy policy','pricing'=>'Pricing','thank-you'=>'Thank you'];
$desc='I build websites, apps and custom software that bring enquiries — not just look good. Freelance full-stack developer in Lucknow, India. Since 2019.';
$title=($project?$project[0]:($pages[$path]??'Page')).' | Nityanand — Freelance Full-Stack Developer'; $canonical='https://nityanand.dev/'.($path?:'');
$person=['@context'=>'https://schema.org','@type'=>'Person','name'=>'Nityanand','jobTitle'=>'Founder & Full-Stack Developer','worksFor'=>['@type'=>'Organization','name'=>'2nd Code','url'=>'https://2ndcode.com/'],'sameAs'=>['https://www.linkedin.com/in/nityanand-2ndcode/','https://www.instagram.com/nityanand.2ndcode/','https://2ndcode.com/'],'url'=>'https://nityanand.dev/'];
function projectCard($p){
    $hasLive = !empty($p[2]);
    $destination = $hasLive ? $p[2] : '/work/'.$p[1];
    $domain = $hasLive ? (parse_url($p[2], PHP_URL_HOST) ?: 'Live project') : 'Project showcase';
    ?>
    <article class="project-card">
      <a class="project-preview" href="<?=h($destination)?>" target="<?=$hasLive?'_blank':'_self'?>" rel="noopener" aria-label="<?=h($hasLive?'Open live website: '.$p[0]:'View project: '.$p[0])?>">
        <div class="preview-browser"><span class="browser-dots"><i></i><i></i><i></i></span><span class="browser-domain"><?=h($domain)?></span><span class="live-label"><?=$hasLive?'LIVE SITE':'PROJECT'?></span></div>
        <?php if($hasLive): ?>
          <iframe src="<?=h($p[2])?>" title="Live website preview — <?=h($p[0])?>" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1"></iframe>
          <span class="preview-action">Visit website ↗</span>
        <?php else: ?>
          <div class="preview-placeholder"><strong><?=h($p[0])?></strong><span>Application · API · Product</span></div>
        <?php endif; ?>
      </a>
      <div class="project-card-copy">
        <small><?=h($p[3])?><?=!empty($p[6])?' · '.h($p[6]):''?></small>
        <h3><a href="/work/<?=h($p[1])?>"><?=h($p[0])?></a></h3>
        <p><?=h($p[4])?></p>
        <span class="project-tech"><?=h($p[5])?></span>
        <a class="project-details" href="/work/<?=h($p[1])?>">Project details ↗</a>
      </div>
    </article>
    <?php
}
function head($title,$desc,$url,$person){?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($title)?></title><meta name="description" content="<?=h($desc)?>"><meta name="robots" content="index,follow,max-image-preview:large"><link rel="canonical" href="<?=h($url)?>"><meta property="og:type" content="website"><meta property="og:title" content="<?=h($title)?>"><meta property="og:description" content="<?=h($desc)?>"><meta property="og:url" content="<?=h($url)?>"><meta name="twitter:card" content="summary"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="/assets/style.css"><script type="application/ld+json"><?=json_encode($person,JSON_UNESCAPED_SLASHES)?></script><script type="application/ld+json"><?=json_encode(['@context'=>'https://schema.org','@type'=>'Organization','name'=>'2nd Code','url'=>'https://2ndcode.com/'],JSON_UNESCAPED_SLASHES)?></script></head><body><header class="header"><a class="logo" href="/">N<span>.</span></a><button class="toggle" aria-expanded="false">Menu</button><nav><a href="/about">About</a><a href="/services">Services</a><a href="/portfolio">Work</a><a href="/agencies">For agencies</a><a class="navcta" href="/contact">Let’s talk ↗</a></nav></header><main id="main"><?php }
function foot(){?><footer class="footer"><div><a class="logo" href="/">N<span>.</span></a><p>I build websites, apps and custom software that bring enquiries — not just look good.</p><p>Lucknow, Uttar Pradesh, India</p></div><div><b>Explore</b><a href="/about">About</a><a href="/services">Services</a><a href="/portfolio">Portfolio</a><a href="/privacy">Privacy policy</a></div><div><b>Connect</b><a href="https://wa.me/919026045054">WhatsApp +91 9026045054</a><a href="tel:+919026045054">Call me</a><a href="mailto:admin@2ndcode.com">admin@2ndcode.com</a><a href="https://www.linkedin.com/in/nityanand-2ndcode/">LinkedIn</a><a href="https://2ndcode.com/">My company: 2nd Code ↗</a></div><small>© <?=date('Y')?> Nityanand. Client names and trademarks belong to their owners; shown as examples of my work. <a href="https://2ndcode.com/">2nd Code</a> is my GST-registered company.</small></footer><div class="mobile"><a href="tel:+919026045054">Call</a><a href="https://wa.me/919026045054">WhatsApp</a></div><script src="/assets/app.js" defer></script></body></html><?php }
if($_SERVER['REQUEST_METHOD']==='POST'&&$path==='contact'){
 if(!validcsrf()||!empty($_POST['company_website'])){http_response_code(400);exit('Invalid request.');}
 $n=trim($_POST['name']??'');$em=trim($_POST['email']??'');$ph=trim($_POST['phone']??'');$sv=trim($_POST['service']??'');$msg=trim($_POST['message']??'');
 if($n===''||!filter_var($em,FILTER_VALIDATE_EMAIL)||$msg===''){http_response_code(422);exit('Please enter a valid name, email and project description.');}
 $leads=readj(LEADS);$leads[]=['id'=>bin2hex(random_bytes(8)),'created'=>gmdate('c'),'name'=>mb_substr($n,0,100),'email'=>mb_substr($em,0,190),'phone'=>mb_substr($ph,0,30),'service'=>mb_substr($sv,0,100),'message'=>mb_substr($msg,0,5000)];if(!writej(LEADS,$leads)){http_response_code(500);exit('Could not save your enquiry. Please contact me on WhatsApp.');}header('Location:/thank-you',true,303);exit;
}
head($title,$desc,$canonical,$person);
$routeRendered = false;
if($project){ $routeRendered = true;?><section class="pagehero"><p class="eyebrow">Selected work / <?=h($project[3])?> <?=h($project[6])?></p><h1><?=h($project[0])?></h1><p class="lead"><?=h($project[4])?></p><?php if($project[2]) { ?><a class="button dark" href="<?=h($project[2])?>" target="_blank" rel="noopener">Visit project ↗</a><?php } ?></section><section class="section columns"><div><h2>Project overview</h2><p><?=h($project[4])?></p></div><aside class="panel"><small>Type</small><b><?=h($project[3])?></b><small>Technology</small><b><?=h($project[5])?></b><small>Year</small><b><?=h($project[6]?:'Not specified')?></b><a href="/portfolio">← All projects</a></aside></section>
<?php } if(!$routeRendered && ($path==='' )){ $routeRendered = true; ?><section class="hero"><div><p class="eyebrow">Independent developer · Lucknow, India · Since 2019</p><h1>I build digital products that <em>bring enquiries.</em></h1><p class="lead">I build websites, apps and custom software that bring enquiries — not just look good.</p><a class="button dark" href="/contact">Start a conversation ↗</a> <a class="under" href="/portfolio">Explore my work</a><div class="stats"><div><b>250+</b><small>websites built</small></div><div><b>Since 2019</b><small>building for the web</small></div><div><b>19</b><small>featured projects</small></div></div></div><div class="portrait"><img src="/assets/founder-portrait.webp" alt="Nityanand, founder and full-stack developer" width="480" height="600" fetchpriority="high"><small>Nityanand · Founder & Developer</small></div></section><section class="section soft"><p class="eyebrow">A little about me</p><div class="columns"><h2>One developer.<br><em>End-to-end delivery.</em></h2><div><p>Since 2019 — first as DM Digital, now as 2nd Code — I have built and supported live systems across India: e-commerce stores, booking platforms, apps, APIs and SaaS products.</p><p>I work independently and keep projects founder-led. You work directly with the person planning and building your product.</p><a class="under" href="/about">More about me ↗</a></div></div></section><section class="section dark"><p class="eyebrow">Selected projects</p><h2>Work built for <em>real use.</em></h2><div class="cards"><?php foreach(array_slice($projects,0,6) as $p): projectCard($p); endforeach;?></div><a class="button light" href="/portfolio">View all 19 projects</a></section><section class="section"><p class="eyebrow">Have a project in mind?</p><h2>Let’s make something <em>useful.</em></h2><a class="button dark" href="/contact">Tell me what you need ↗</a></section>
<?php } if(!$routeRendered && ($path==='about')){ $routeRendered = true; ?><section class="pagehero"><p class="eyebrow">About me / My journey</p><h1>I'm Nityanand.<br><em>I build things for the web.</em></h1><p class="lead">Founder & Full-Stack Developer at 2nd Code · CTO at Vexa Labs · Lucknow, India.</p></section><section class="section prose"><h2>From DM Digital to 2nd Code</h2><p>I started working independently in 2019 under the name DM Digital. That work grew into 2nd Code. Since then, I have built 250+ websites, including D2C and e-commerce stores, property dealer and builder websites, listing and booking platforms, and business websites.</p><p>I have built and supported live systems across India: a jewellery store with live gold rates, a TBO-certified travel booking platform, an astrology app with calling on Google Play, an Airbnb-style rental platform, and two SaaS products as CTO of Vexa Labs.</p><p>Since 2021, I have also provided back-end IT and software support to 1M1B Foundation. Many digital-marketing agencies across India work with me as their behind-the-scenes white-label development partner.</p><p>I keep the practice small and founder-led by choice. Clients work directly with the person building their project.</p><h2>Education & certification</h2><ul><li>B.Com, University of Lucknow (2015)</li><li>M.Com, Subharti University (2017)</li><li>Google Analytics Certification</li></ul><h2>Business credentials</h2><p>2nd Code has been GST registered and Udyam (MSME) registered since 2019. <a href="https://2ndcode.com/">Visit my company website ↗</a></p><h2>Technology</h2><p>PHP, MySQL, JavaScript, Flutter, REST APIs, WordPress, Shopify, Razorpay/UPI, TBO APIs, SMS/OTP APIs, WebRTC, Google APIs, AI image analysis and Hostinger/cPanel/VPS server management.</p></section>
<?php } if(!$routeRendered && ($path==='services')){ $routeRendered = true; ?><section class="pagehero"><p class="eyebrow">What I do</p><h1>Websites, apps & software.<br><em>Built around the work.</em></h1><p class="lead">I design, develop and support digital products for businesses, founders and agencies.</p></section><section class="section service-list"><?php foreach($services as $i=>$s):?><article><small><?=str_pad((string)($i+1),2,'0',STR_PAD_LEFT)?></small><div><h2><?=h($s[0])?></h2><p><?=h($s[1])?></p></div></article><?php endforeach;?></section><section class="section prose"><h2>Technology I work with</h2><p>PHP · MySQL · JavaScript · Flutter · REST APIs · WordPress · Shopify · Razorpay/UPI · TBO APIs · SMS/OTP APIs · WebRTC · Google APIs · AI image analysis · Hostinger/cPanel/VPS server management</p></section>
<?php } if(!$routeRendered && ($path==='portfolio')){ $routeRendered = true; ?><section class="pagehero"><p class="eyebrow">Portfolio / 19 featured projects</p><h1>Selected work.<br><em>Built and shipped.</em></h1><p class="lead">A selection of websites, apps, booking platforms, APIs and SaaS products I have worked on.</p></section><section class="section"><div class="cards"><?php foreach($projects as $p): projectCard($p); endforeach;?></div><p class="disclaimer">Client names and trademarks belong to their owners; shown as examples of my work.</p></section>
<?php } if(!$routeRendered && ($path==='agencies')){ $routeRendered = true; ?><section class="pagehero"><p class="eyebrow">For agencies / White-label development</p><h1>Your development partner.<br><em>Behind your brand.</em></h1><p class="lead">I work with digital-marketing agencies across India as a behind-the-scenes development partner, on a contract or per-project basis.</p><a class="button dark" href="/contact">Discuss a partnership ↗</a></section><section class="section prose"><h2>Development support for agencies</h2><p>I provide white-label development across PHP, WordPress, Shopify and Flutter. Engagements can be project-based or monthly, with NDA support.</p><ul><li>Website and web application development</li><li>E-commerce and Shopify development</li><li>Custom PHP software, CRM and SaaS</li><li>Flutter app development</li><li>Project or monthly engagement</li><li>NDA-backed white-label collaboration</li></ul><p><a href="https://2ndcode.com/">2nd Code is my company ↗</a></p></section>
<?php } if(!$routeRendered && ($path==='contact')){ $routeRendered = true; ?><section class="pagehero"><p class="eyebrow">Contact / Lucknow, India</p><h1>Tell me what you're<br><em>looking to build.</em></h1><p class="lead">Share a little about your project. Your enquiry will be stored securely on my hosting server.</p></section><section class="section columns"><form class="form" method="post" action="/contact"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><label>Your name<input name="name" required maxlength="100"></label><label>Email address<input type="email" name="email" required maxlength="190"></label><label>Phone / WhatsApp<input name="phone" maxlength="30"></label><label>What do you need?<select name="service"><?php foreach($services as $s):?><option><?=h($s[0])?></option><?php endforeach;?></select></label><label>Project details<textarea name="message" rows="5" required maxlength="5000"></textarea></label><label class="trap">Leave empty<input name="company_website" tabindex="-1" autocomplete="off"></label><button class="button dark">Send enquiry ↗</button><small>By submitting, you agree to the <a href="/privacy">Privacy Policy</a>.</small></form><aside class="details"><h2>Direct contact</h2><a href="https://wa.me/919026045054">WhatsApp +91 9026045054 ↗</a><a href="tel:+919026045054">Call +91 9026045054</a><a href="mailto:admin@2ndcode.com">admin@2ndcode.com</a><h3>Lucknow office</h3><p>LGF, Narayan Tower, Krishna Nagar, Kanpur Road, Lucknow, Uttar Pradesh 226023, India</p><a href="https://www.google.com/maps/search/?api=1&query=LGF%2C+Narayan+Tower%2C+Krishna+Nagar%2C+Kanpur+Road%2C+Lucknow%2C+Uttar+Pradesh+226023">Open map ↗</a><p>Serving Lucknow and clients across India.</p><a href="https://2ndcode.com/">My company: 2nd Code ↗</a></aside></section>
<?php } if(!$routeRendered && ($path==='privacy')){ $routeRendered = true; ?><section class="pagehero"><p class="eyebrow">Legal</p><h1>Privacy <em>policy.</em></h1></section><section class="section prose"><h2>Information collected</h2><p>The contact form collects the name, email address, optional phone number, selected service and project details you submit.</p><h2>Use and storage</h2><p>Information is used to respond to your enquiry and is stored as server-side files on the website hosting account. It is not stored in browser local storage.</p><h2>Security and sharing</h2><p>Reasonable technical safeguards are used to restrict access. I do not sell contact-form information. Information may be disclosed if required by law. No website can guarantee absolute security.</p><h2>Your choices</h2><p>To ask about or request deletion of an enquiry, email <a href="mailto:admin@2ndcode.com">admin@2ndcode.com</a>.</p><h2>External links</h2><p>External websites have their own privacy practices.</p><p>Last updated: 8 December 2026.</p></section>
<?php } if(!$routeRendered && ($path==='pricing')){ $routeRendered = true; ?><section class="pagehero"><p class="eyebrow">Project investment</p><h1>Clear starting points.<br><em>Scope-led quotes.</em></h1><p class="lead">My company website lists project starting prices and typical timelines. Final price depends on scope; a fixed written quote follows a free consultation.</p><a class="button dark" href="https://2ndcode.com/pricing">View pricing on 2nd Code ↗</a></section>
<?php } if(!$routeRendered && ($path==='thank-you')){ $routeRendered = true; ?><section class="pagehero"><p class="eyebrow">Enquiry received</p><h1>Thank you for<br><em>getting in touch.</em></h1><p class="lead">Your enquiry has been saved. I will review the details and get back to you.</p><a class="button dark" href="/">Back to home</a></section>
<?php } if(!$routeRendered){http_response_code(404);?><section class="pagehero"><h1>Page not <em>found.</em></h1><a href="/">Back home</a></section><?php }foot();