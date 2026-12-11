<?php
/**
 * IndexNow ping (Bing, Yandex, Seznam, Naver…; Google does not use IndexNow — use Search Console).
 * Send only URLs of https://nityanand.dev that are new or really changed. Never the whole sitemap again and again.
 * Returns the HTTP status (200/202 = accepted) or 0 on failure. Errors go to the PHP error log, never to visitors.
 */
declare(strict_types=1);

const INDEXNOW_HOST = 'nityanand.dev';
const INDEXNOW_KEY  = '954baa53559795e8a8588ef02cd0a08d';   // public by design: same value as /954baa53559795e8a8588ef02cd0a08d.txt

function indexnow_ping(array $urls): int {
    $urls = array_values(array_unique(array_filter($urls, fn($u) => is_string($u) && str_starts_with($u, 'https://' . INDEXNOW_HOST . '/'))));
    if (!$urls) return 0;
    $body = json_encode(['host' => INDEXNOW_HOST, 'key' => INDEXNOW_KEY, 'keyLocation' => 'https://' . INDEXNOW_HOST . '/' . INDEXNOW_KEY . '.txt', 'urlList' => array_slice($urls, 0, 10000)], JSON_UNESCAPED_SLASHES);
    $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json; charset=utf-8\r\n", 'content' => $body, 'timeout' => 5, 'ignore_errors' => true]]);
    $res = @file_get_contents('https://api.indexnow.org/indexnow', false, $ctx);
    $code = isset($http_response_header[0]) && preg_match('#\s(\d{3})\s?#', $http_response_header[0], $m) ? (int) $m[1] : 0;
    if ($code !== 200 && $code !== 202) error_log('IndexNow ping failed: HTTP ' . $code . ' ' . substr((string) $res, 0, 200));
    return $code;
}
