<?php
// Self-check for the public enquiry form token (lib/leads.php). Run: php tests/form-token.php
declare(strict_types=1);
define('STORE', sys_get_temp_dir() . '/nd-token-test-' . getmypid()); @mkdir(STORE, 0700, true);
require __DIR__ . '/../lib/leads.php';
$t = nd_form_token();
assert(nd_form_token_ok($t), 'fresh token must pass');
assert(!nd_form_token_ok(substr($t, 0, -1) . (substr($t, -1) === 'a' ? 'b' : 'a')), 'tampered token must fail');
assert(!nd_form_token_ok(nd_form_token(time() - 172801)), 'token older than 2 days must fail');
assert(!nd_form_token_ok(nd_form_token(time() + 600)), 'future token must fail');
assert(!nd_form_token_ok(''), 'empty token must fail');
$_POST['page'] = '//evil.com'; assert(nd_form_page() === '/contact', 'external page must be rejected');
$_POST['page'] = '/lucknow/alambagh'; assert(nd_form_page() === '/lucknow/alambagh');
assert(nd_clean_phone('98765-43210') === '9876543210');
assert(nd_clean_phone('+91 98765 43210') === '9876543210');
assert(nd_clean_phone('098765 43210') === '9876543210');
assert(nd_clean_phone('0000000000') === '' && nd_clean_phone('9999999999') === '' && nd_clean_phone('12345') === '' && nd_clean_phone('5876543210') === '');
echo "phone tests passed\n";
array_map('unlink', glob(STORE . '/*')); rmdir(STORE);
echo "form token tests passed\n";
