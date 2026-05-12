<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
header('Content-Type: text/plain; charset=utf-8');

if (!isset($_GET['key']) || $_GET['key'] !== 'lm-debug-2026') {
    header('HTTP/1.0 404 Not Found');
    exit('not found');
}

$dir = dirname(__DIR__).'/session_tmp';

if (!is_dir($dir)) {
    if (!mkdir($dir, 0755, true)) {
        exit("mkdir failed: ".$dir."\n");
    }
}

@chmod($dir, 0755);

$htaccess = $dir.'/.htaccess';
if (!file_exists($htaccess)) {
    file_put_contents($htaccess, "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n");
}

echo "dir=".$dir."\n";
echo "exists=".(is_dir($dir) ? 'yes' : 'no')."\n";
echo "writable=".(is_writable($dir) ? 'yes' : 'no')."\n";
echo "htaccess=".(file_exists($htaccess) ? 'yes' : 'no')."\n";
