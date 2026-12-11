<?php
// Rebuilds sitemap.xml from the routes in index.php and the published posts in content/blog.php.
// Run after adding pages:  php tools/build-sitemap.php
declare(strict_types=1);
date_default_timezone_set('Asia/Kolkata');
$root = dirname(__DIR__);
$src = (string) file_get_contents($root . '/index.php');
// lastmod = last commit date of the file the page lives in (blog posts use their own date), not "today".
$changed = function (string $file) use ($root): string {
    $d = trim((string) @shell_exec('git -C ' . escapeshellarg($root) . ' log -1 --format=%cs -- ' . escapeshellarg($file) . ' 2>/dev/null'));
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : date('Y-m-d', (int) filemtime($root . '/' . $file));
};
$today = $changed('index.php');
$urls = [];
preg_match('/\$metaMap=\[(.*?)\n\];/s', $src, $m);
preg_match_all("/^'([a-z0-9-]*)'=>\[/m", $m[1] ?? '', $mm);
foreach ($mm[1] as $slug) if (!in_array($slug, ['thank-you'], true)) $urls['/' . $slug] = $today;
preg_match('/\$projects=\[(.*?)\n\];/s', $src, $p);
preg_match_all("/^\['[^']*','([a-z0-9-]+)'/m", $p[1] ?? '', $pp);
foreach ($pp[1] as $slug) $urls['/work/' . $slug] = $today;
foreach (require $root . '/content/blog.php' as $slug => $post) {
    if (!empty($post['draft']) || strtotime($post['date']) > time()) continue;   // same rule as the site: drafts and future posts stay out
    $urls['/blog/' . $slug] = $post['updated'] ?? $post['date'];
}
$x = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as $u => $d) $x .= '<url><loc>https://nityanand.dev' . ($u === '/' ? '/' : $u) . "</loc><lastmod>$d</lastmod></url>\n";
$x .= "</urlset>\n";
file_put_contents($root . '/sitemap.xml', $x);
echo count($urls) . " URLs written\n";
