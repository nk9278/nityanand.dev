<?php
declare(strict_types=1);

$host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$isStaging = $host === 'hostingersite.com' || str_ends_with($host, '.hostingersite.com');

header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store, max-age=0');
header('Vary: Host');

if ($isStaging) {
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    echo "User-agent: *\nDisallow: /\n";
    exit;
}

// One shared group: every named bot also obeys the private-path rules (a bot with its own group would ignore "*").
foreach (['*', 'Googlebot', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-User', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended', 'Applebot', 'Applebot-Extended', 'CCBot'] as $ua) echo "User-agent: $ua\n";
echo "Allow: /\n";
foreach (['/admin', '/storage/', '/includes/', '/lib/', '/content/', '/docs/', '/tools/', '/tests/', '/submit.php', '/bootstrap.php', '/robots.php'] as $d) echo "Disallow: $d\n";
echo "\nSitemap: https://nityanand.dev/sitemap.xml\n";
echo "Sitemap: https://nityanand.dev/sitemap-all.xml\n";
