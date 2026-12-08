<?php
declare(strict_types=1);
// Private PHP diagnostics. Logs are stored in public_html/error-logs
// but direct HTTP access is denied by error-logs/.htaccess.
$diagnosticDir = __DIR__ . '/error-logs';
if (!is_dir($diagnosticDir)) {
    @mkdir($diagnosticDir, 0750, true);
}
if (is_dir($diagnosticDir) && is_writable($diagnosticDir)) {
    ini_set('log_errors', '1');
    ini_set('display_errors', '0');
    ini_set('error_log', $diagnosticDir . '/php-errors.log');
}
error_reporting(E_ALL);
// Create the private log on the first PHP request, even before an application error occurs.
$diagnosticLog = $diagnosticDir . '/php-errors.log';
if (is_dir($diagnosticDir) && is_writable($diagnosticDir) && !is_file($diagnosticLog)) {
    error_log('[diagnostic] PHP error logging initialized.');
}

$private=dirname(__DIR__).'/nityanand-private';if(!is_dir($private))$private=__DIR__.'/storage';if(!is_dir($private))@mkdir($private,0700,true);@chmod($private,0700);
define('STORE',$private);define('LEADS',STORE.'/leads.json');define('AUTH',STORE.'/admin.json');
session_name('nityanand_admin');if(session_status()!==PHP_SESSION_ACTIVE){$https=!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off';session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$https,'httponly'=>true,'samesite'=>'Strict']);session_start();}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}function readj($f){$x=is_file($f)?json_decode((string)file_get_contents($f),true):[];return is_array($x)?$x:[];}function writej($f,$x){$t=$f.'.'.bin2hex(random_bytes(4)).'.tmp';$s=json_encode($x,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);if($s===false||file_put_contents($t,$s,LOCK_EX)===false)return false;@chmod($t,0600);return rename($t,$f);}function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}function validcsrf(){return isset($_POST['csrf'],$_SESSION['csrf'])&&hash_equals($_SESSION['csrf'],(string)$_POST['csrf']);}function logged(){return !empty($_SESSION['admin'])&&!empty($_SESSION['since'])&&time()-(int)$_SESSION['since']<7200;}
