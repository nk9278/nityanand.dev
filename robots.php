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

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin\n";
echo "Disallow: /storage/\n";
echo "Sitemap: https://nityanand.dev/sitemap.xml\n";
