<?php
// Ping IndexNow by hand.  php tools/indexnow-cli.php https://nityanand.dev/ https://nityanand.dev/about
// Command line only (tools/ is also denied over HTTP in .htaccess).
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Forbidden'); }
require dirname(__DIR__) . '/includes/indexnow.php';
$urls = array_slice($argv, 1);
if (!$urls) { fwrite(STDERR, "Usage: php tools/indexnow-cli.php <url> [url…]\n"); exit(1); }
$code = indexnow_ping($urls);
echo "IndexNow HTTP $code (" . ($code === 200 || $code === 202 ? 'accepted' : 'not accepted, see error log') . ") for " . count($urls) . " URL(s)\n";
exit($code === 200 || $code === 202 ? 0 : 2);
