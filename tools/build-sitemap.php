<?php
// Rebuilds sitemap.xml from the routes in index.php, content/blog.php and content/areas.php.
// Run after adding pages:  php tools/build-sitemap.php
declare(strict_types=1);
$root = dirname(__DIR__);
$src = (string) file_get_contents($root . '/index.php');
$today = date('Y-m-d');
$urls = [];
preg_match('/\$metaMap=\[(.*?)\n\];/s', $src, $m);
preg_match_all("/^'([a-z0-9-]*)'=>\[/m", $m[1] ?? '', $mm);
foreach ($mm[1] as $slug) if (!in_array($slug, ['thank-you'], true)) $urls['/' . $slug] = $today;
preg_match('/\$projects=\[(.*?)\n\];/s', $src, $p);
preg_match_all("/^\['[^']*','([a-z0-9-]+)'/m", $p[1] ?? '', $pp);
foreach ($pp[1] as $slug) $urls['/work/' . $slug] = $today;
foreach (require $root . '/content/blog.php' as $slug => $post) $urls['/blog/' . $slug] = $post['updated'] ?? $post['date'];
foreach (array_keys(require $root . '/content/areas.php') as $slug) $urls['/lucknow/' . $slug] = $today;
$x = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as $u => $d) $x .= '<url><loc>https://nityanand.dev' . ($u === '/' ? '/' : $u) . "</loc><lastmod>$d</lastmod></url>\n";
$x .= "</urlset>\n";
file_put_contents($root . '/sitemap.xml', $x);
echo count($urls) . " URLs written\n";
