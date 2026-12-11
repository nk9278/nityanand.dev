<?php
// Serves /sitemap.xml and /sitemap-all.xml (rewritten here in .htaccess), built on every request from the routes in
// index.php and the published posts in content/blog.php, so new pages and scheduled posts appear automatically.
declare(strict_types=1);
date_default_timezone_set('Asia/Kolkata');
$root = __DIR__;
$src = (string) file_get_contents($root . '/index.php');
// lastmod = last commit date of the file the page lives in (posts use their own date); falls back to the file time.
$changed = function (string $file) use ($root): string {
    $d = function_exists('shell_exec') ? trim((string) @shell_exec('git -C ' . escapeshellarg($root) . ' log -1 --format=%cs -- ' . escapeshellarg($file) . ' 2>/dev/null')) : '';
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : date('Y-m-d', (int) filemtime($root . '/' . $file));
};
$pagesDate = $changed('index.php');
$urls = [];
preg_match('/\$metaMap=\[(.*?)\n\];/s', $src, $m);
preg_match_all("/^'([a-z0-9-]*)'=>\[/m", $m[1] ?? '', $mm);
foreach ($mm[1] as $slug) if ($slug !== 'thank-you') $urls[$slug === '' ? '/' : '/' . $slug] = $pagesDate;
preg_match('/\$projects=\[(.*?)\n\];/s', $src, $p);
preg_match_all("/^\['[^']*','([a-z0-9-]+)'/m", $p[1] ?? '', $pp);
foreach ($pp[1] as $slug) $urls['/work/' . $slug] = $pagesDate;
foreach (require $root . '/content/blog.php' as $slug => $post) {
    if (!empty($post['draft']) || strtotime($post['date']) > time()) continue;   // same rule as the site: drafts and future posts stay out
    $urls['/blog/' . $slug] = $post['updated'] ?? $post['date'];
}
$withPriority = str_contains(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '', 'sitemap-all');
$prio = fn(string $u): string => match (true) {
    $u === '/' => '1.0', $u === '/portfolio', $u === '/white-label' => '0.9', $u === '/about', str_starts_with($u, '/work/') => '0.8',
    $u === '/contact', $u === '/blog' => '0.7', str_starts_with($u, '/blog/') => '0.6', $u === '/privacy' => '0.2', default => '0.3',
};
header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=3600');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as $u => $d) echo '<url><loc>https://nityanand.dev' . $u . "</loc><lastmod>$d</lastmod>" . ($withPriority ? '<priority>' . $prio($u) . '</priority>' : '') . "</url>\n";
echo "</urlset>\n";
