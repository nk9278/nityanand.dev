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
foreach ($mm[1] as $slug) if (!in_array($slug, ['thank-you'], true)) $urls[$slug === '' ? '/' : '/' . $slug] = $today;
preg_match('/\$projects=\[(.*?)\n\];/s', $src, $p);
preg_match_all("/^\['[^']*','([a-z0-9-]+)'/m", $p[1] ?? '', $pp);
foreach ($pp[1] as $slug) $urls['/work/' . $slug] = $today;
foreach (require $root . '/content/blog.php' as $slug => $post) {
    if (!empty($post['draft']) || strtotime($post['date']) > time()) continue;   // same rule as the site: drafts and future posts stay out
    $urls['/blog/' . $slug] = $post['updated'] ?? $post['date'];
}
// Same URL set in both files: sitemap.xml (lastmod) and sitemap-all.xml (lastmod + priority).
$prio = fn(string $u): string => match (true) {
    $u === '/' => '1.0', $u === '/portfolio' => '0.9', $u === '/about', str_starts_with($u, '/work/') => '0.8',
    $u === '/contact', $u === '/blog' => '0.7', str_starts_with($u, '/blog/') => '0.6', $u === '/privacy' => '0.2', default => '0.3',
};
$head = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
$x = $head; $all = $head;
foreach ($urls as $u => $d) {
    $loc = 'https://nityanand.dev' . $u;
    $x .= "<url><loc>$loc</loc><lastmod>$d</lastmod></url>\n";
    $all .= "<url><loc>$loc</loc><lastmod>$d</lastmod><priority>{$prio($u)}</priority></url>\n";
}
file_put_contents($root . '/sitemap.xml', $x . "</urlset>\n");
file_put_contents($root . '/sitemap-all.xml', $all . "</urlset>\n");
echo count($urls) . " URLs written to sitemap.xml and sitemap-all.xml\n";
