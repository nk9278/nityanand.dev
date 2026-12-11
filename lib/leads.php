<?php
declare(strict_types=1);
/**
 * Enquiry storage for nityanand.dev.
 *
 * Every enquiry is written to:
 *  1. leads.json in private storage (always — backup, so nothing is lost if MySQL is down), and
 *  2. the shared MySQL table `leads` (database u750810714_2ndcode) with site = 'nityanand.dev'.
 *     The same table is used by 2ndcode.com, so these enquiries also appear in the 2nd Code admin
 *     and trigger its WhatsApp alert cron.
 *
 * DB login lives ONLY on the server in STORE/db-config.php (private folder, never in Git).
 * See lib/db-config.sample.php.
 *
 * Needs bootstrap.php or index.php first (STORE, LEADS, readj, writej).
 * Public forms use a signed token (nd_form_token) instead of a session, so public pages carry no cookie and can be cached.
 */

date_default_timezone_set('Asia/Kolkata');   // same as 2ndcode.com, so created_at matches its admin

const ND_SITE = 'nityanand.dev';

/** Options shown in the enquiry form (same as the 2ndcode.com contact form). */
const ND_BUSINESS_TYPES = [
    'Local business owner (Lucknow shops, clinics, services)',
    'D2C / e-commerce brand owner',
    'Jeweller / gold retailer',
    'Builder, property dealer or rental business',
    'Travel agency / tour operator',
    'School, coaching institute or education platform',
    'Digital / marketing agency needing a dev partner',
    'Startup or SaaS founder',
    'Hospital, clinic or doctor',
    'Solar / energy company',
    'Ayurveda, herbal or wellness brand',
];
const ND_TIMELINES = ['ASAP / within 2 weeks', 'Within a month', '1–3 months', 'Just exploring'];
const ND_BUDGETS = ['Under ₹15,000', '₹15,000 – ₹50,000', '₹50,000 – ₹1,00,000', '₹1,00,000+', 'International ($)'];

/** Secret for signing public form tokens; created once in private storage. */
function nd_form_secret(): string {
    static $k = null;
    if ($k !== null) return $k;
    $f = STORE . '/form-secret.txt';
    $k = is_file($f) ? trim((string) @file_get_contents($f)) : '';
    if (strlen($k) < 32) {
        $k = bin2hex(random_bytes(32));
        if (@file_put_contents($f, $k, LOCK_EX) !== false) @chmod($f, 0600);
        else $k = hash('sha256', __DIR__ . php_uname() . (string) @filemtime(__FILE__));   // read-only storage fallback
    }
    return $k;
}
/** Stateless anti-forgery token: timestamp + HMAC. Valid for 2 days. */
function nd_form_token(?int $t = null): string {
    $t = $t ?? time();
    return $t . '.' . hash_hmac('sha256', 'enquiry|' . $t, nd_form_secret());
}
function nd_form_token_ok(string $tok): bool {
    if (!preg_match('/^(\d{10})\.([a-f0-9]{64})$/', $tok, $m)) return false;
    $age = time() - (int) $m[1];
    return $age >= 0 && $age < 172800 && hash_equals(nd_form_token((int) $m[1]), $tok);
}
/** Page the form was sent from (hidden field), else '/contact'. */
function nd_form_page(): string {
    $p = (string) ($_POST['page'] ?? '');
    return preg_match('#^/[a-z0-9/-]{0,120}$#', $p) ? $p : '/contact';
}
/** Send the visitor back to the form with a short reason shown inline. */
function nd_form_fail(string $code, int $status): void {
    http_response_code($status);
    header('Location: ' . nd_form_page() . '?enquiry=' . $code . '#enquiry', true, 303);
    exit;
}

/** Where the DB login is looked for, in order. No password is ever stored in Git. */
function nd_db_config_paths(): array {
    $domains = dirname(__DIR__, 3);   // Hostinger: /home/<user>/domains/nityanand.dev/public_html/lib → /home/<user>/domains
    return [
        STORE . '/db-config.php',                                        // 1. nityanand.dev private folder
        $domains . '/2ndcode.com/public_html/storage/db-config.php',      // 2. reuse 2ndcode.com's server config (same Hostinger account, same DB)
    ];
}

function nd_db_config(): array {
    static $cfg = null;
    if ($cfg !== null) return $cfg;
    foreach (nd_db_config_paths() as $i => $f) {
        if (@is_file($f) && @is_readable($f)) {
            $c = include $f;
            if (is_array($c) && !empty($c['db_name']) && !empty($c['db_user'])) {
                $GLOBALS['ND_DB_SOURCE'] = $i === 0 ? 'nityanand.dev private config' : '2ndcode.com config';
                // Only the DB login is used; other keys (API keys etc.) are ignored.
                return $cfg = ['db_host' => $c['db_host'] ?? 'localhost', 'db_name' => $c['db_name'], 'db_user' => $c['db_user'], 'db_pass' => $c['db_pass'] ?? ''];
            }
        }
    }
    $GLOBALS['ND_DB_ERROR'] = 'No database config found';
    return $cfg = [];
}

/** Short reason shown in the admin when the database is not connected (no secrets). */
function nd_db_status(): string {
    if (nd_db()) return 'Database connected (' . ($GLOBALS['ND_DB_SOURCE'] ?? 'config') . ')';
    return 'Database not connected: ' . ($GLOBALS['ND_DB_ERROR'] ?? 'unknown error') . ' — enquiries are kept in the backup file';
}

/** PDO connection to the shared enquiries database, or null if not configured / not reachable. */
function nd_db(): ?PDO {
    static $pdo = false;
    if ($pdo !== false) return $pdo;
    $pdo = null;
    $c = nd_db_config();
    if (empty($c['db_name']) || empty($c['db_user'])) return null;
    try {
        $pdo = new PDO(
            'mysql:host=' . ($c['db_host'] ?? 'localhost') . ';dbname=' . $c['db_name'] . ';charset=utf8mb4',
            (string) $c['db_user'], (string) ($c['db_pass'] ?? ''),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_TIMEOUT => 5]
        );
        $pdo->exec("SET time_zone = '+05:30'");
        nd_db_schema($pdo);
    } catch (Throwable $e) {
        error_log('nityanand lead DB: ' . $e->getMessage());
        $GLOBALS['ND_DB_ERROR'] = $e instanceof PDOException ? 'login or host rejected (SQLSTATE ' . $e->getCode() . ')' : 'connection failed';
        $pdo = null;
    }
    return $pdo;
}

/** Same table as 2ndcode.com (includes/leads-schema.sql). Safe to run many times. */
function nd_db_schema(PDO $db): void {
    $flag = STORE . '/db-schema-v1';
    if (is_file($flag)) return;
    $db->exec("CREATE TABLE IF NOT EXISTS leads (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        uid CHAR(16) NOT NULL,
        site VARCHAR(60) NOT NULL DEFAULT '2ndcode.com',
        created_at DATETIME NOT NULL,
        name VARCHAR(80) NOT NULL DEFAULT '',
        phone VARCHAR(20) NOT NULL DEFAULT '',
        email VARCHAR(120) NOT NULL DEFAULT '',
        need VARCHAR(80) NOT NULL DEFAULT '',
        budget VARCHAR(40) NOT NULL DEFAULT '',
        timeline VARCHAR(40) NOT NULL DEFAULT '',
        business VARCHAR(60) NOT NULL DEFAULT '',
        location VARCHAR(60) NOT NULL DEFAULT '',
        message TEXT NULL,
        source VARCHAR(255) NOT NULL DEFAULT '',
        cluster VARCHAR(60) NOT NULL DEFAULT '',
        consent VARCHAR(3) NOT NULL DEFAULT 'no',
        ip VARCHAR(45) NOT NULL DEFAULT '',
        score VARCHAR(10) NOT NULL DEFAULT '',
        PRIMARY KEY (id),
        UNIQUE KEY uq_uid (uid),
        KEY idx_site (site),
        KEY idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    @file_put_contents($flag, date('c'));
}

function nd_db_insert(PDO $db, array $l): void {
    $st = $db->prepare('INSERT IGNORE INTO leads (uid, site, created_at, name, phone, email, need, budget, timeline, business, location, message, source, cluster, consent, ip, score)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $time = strtotime((string) ($l['created'] ?? '')) ?: time();
    $st->execute([
        (string) $l['id'], ND_SITE, date('Y-m-d H:i:s', $time),
        mb_substr((string) ($l['name'] ?? ''), 0, 80), mb_substr((string) ($l['phone'] ?? ''), 0, 20),
        mb_substr((string) ($l['email'] ?? ''), 0, 120), mb_substr((string) ($l['need'] ?? ($l['service'] ?? '')), 0, 80),
        mb_substr((string) ($l['budget'] ?? ''), 0, 40), mb_substr((string) ($l['timeline'] ?? ''), 0, 40),
        mb_substr((string) ($l['business'] ?? ''), 0, 60), mb_substr((string) ($l['location'] ?? ''), 0, 60),
        (string) ($l['message'] ?? ''), mb_substr((string) ($l['source'] ?? ''), 0, 255),
        mb_substr((string) ($l['cluster'] ?? ''), 0, 60), (string) ($l['consent'] ?? 'no'),
        mb_substr((string) ($l['ip'] ?? ''), 0, 45), (string) ($l['score'] ?? ''),
    ]);
}

/** Copies JSON enquiries into MySQL (INSERT IGNORE by uid, so it is safe to repeat). */
function nd_db_sync_json(): void {
    $db = nd_db();
    if (!$db) return;
    foreach (readj(LEADS) as $l) {
        if (!is_array($l) || !preg_match('/^[a-f0-9]{16}$/', (string) ($l['id'] ?? ''))) continue;
        try { nd_db_insert($db, $l); } catch (Throwable $e) { error_log('nityanand lead sync: ' . $e->getMessage()); }
    }
}

/** nityanand.dev enquiries for the admin, newest first. MySQL if available, else the JSON backup. */
function nd_leads(): array {
    if ($db = nd_db()) {
        try {
            nd_db_sync_json();
            $st = $db->prepare('SELECT * FROM leads WHERE site = ? ORDER BY created_at DESC, id DESC');
            $st->execute([ND_SITE]);
            return $st->fetchAll();
        } catch (Throwable $e) { error_log('nityanand lead DB read: ' . $e->getMessage()); }
    }
    $out = [];
    foreach (array_reverse(readj(LEADS)) as $l) {
        if (!is_array($l)) continue;
        $l['created_at'] = $l['created'] ?? '';
        $l['need'] = $l['need'] ?? ($l['service'] ?? '');
        $out[] = $l;
    }
    return $out;
}

/** Max 5 enquiries per visitor IP per hour. */
function nd_rate_ok(string $ip): bool {
    $f = STORE . '/rate_' . md5($ip) . '.txt';
    $hits = array_filter(explode("\n", (string) @file_get_contents($f)), fn($t) => $t !== '' && time() - (int) $t < 3600);
    if (count($hits) >= 5) return false;
    $hits[] = (string) time();
    @file_put_contents($f, implode("\n", $hits), LOCK_EX);
    return true;
}

/**
 * Handles the contact form POST (used by /contact in index.php and by submit.php).
 * Redirects to /thank-you on success; otherwise sends an error and exits.
 */
function nd_handle_enquiry(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !nd_form_token_ok((string) ($_POST['csrf'] ?? ''))) nd_form_fail('expired', 303);
    if (!empty($_POST['company_website']) || !empty($_POST['website'])) { header('Location: /thank-you', true, 303); exit; }   // spam trap
    $clean = fn(string $k, int $max) => trim(mb_substr((string) preg_replace('/[\r\n\t]+/', ' ', (string) ($_POST[$k] ?? '')), 0, $max));
    $pick = fn(string $k, array $allowed) => in_array((string) ($_POST[$k] ?? ''), $allowed, true) ? (string) $_POST[$k] : '';

    $phone = (string) preg_replace('/[^0-9+ ]/', '', $clean('phone', 20));
    if (strlen((string) preg_replace('/\D/', '', $phone)) < 10) $phone = '';
    $lead = [
        'id'       => bin2hex(random_bytes(8)),
        'created'  => date('c'),
        'name'     => $clean('name', 80),
        'phone'    => $phone,
        'email'    => filter_var($clean('email', 120), FILTER_VALIDATE_EMAIL) ?: '',
        'need'     => $clean('need', 80),
        'budget'   => $pick('budget', ND_BUDGETS),
        'timeline' => $pick('timeline', ND_TIMELINES),
        'business' => mb_substr($pick('business', ND_BUSINESS_TYPES), 0, 60),
        'location' => $clean('location', 60),
        'message'  => trim(mb_substr((string) ($_POST['message'] ?? ''), 0, 2000)),
        'source'   => nd_form_page(),
        'cluster'  => 'contact',
        'consent'  => !empty($_POST['consent']) ? 'yes' : 'no',
        'ip'       => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
    ];
    if ($lead['name'] === '' || $lead['phone'] === '' || $lead['consent'] !== 'yes') {
        nd_form_fail('details', 303);
    }
    if (!nd_rate_ok($lead['ip'])) nd_form_fail('limit', 303);

    // Lead score — same rule as 2ndcode.com/lead
    $score = 0;
    if (preg_match('/1,00,000|50,000/', $lead['budget'])) $score += 2;
    if (stripos($lead['timeline'], 'week') !== false || stripos($lead['timeline'], 'asap') !== false) $score += 2;
    if ($lead['business'] !== '') $score += 1;
    $lead['score'] = $score >= 4 ? 'hot' : ($score >= 2 ? 'warm' : 'cold');

    $leads = readj(LEADS);
    $leads[] = $lead;
    $savedJson = writej(LEADS, $leads);
    $savedDb = false;
    if ($db = nd_db()) {
        try { nd_db_insert($db, $lead); $savedDb = true; nd_db_sync_json(); } catch (Throwable $e) { error_log('nityanand lead DB insert: ' . $e->getMessage()); }
    }
    if (!$savedJson && !$savedDb) nd_form_fail('save', 303);
    header('Location: /thank-you', true, 303);
    exit;
}
