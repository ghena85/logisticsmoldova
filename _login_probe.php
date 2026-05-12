<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
header('Content-Type: text/plain; charset=utf-8');

if (!isset($_GET['key']) || $_GET['key'] !== 'lm-debug-2026') {
    header('HTTP/1.0 404 Not Found');
    exit('not found');
}

echo "PHP_VERSION=".PHP_VERSION."\n";
echo "short_open_tag=".ini_get('short_open_tag')."\n";
echo "mysql_connect=".(function_exists('mysql_connect') ? 'yes' : 'no')."\n";
echo "mysqli_connect=".(function_exists('mysqli_connect') ? 'yes' : 'no')."\n";

$sp = ini_get('session.save_path');
echo "session.save_path=".$sp."\n";
echo "session path exists=".(is_dir($sp) ? 'yes' : 'no')."\n";
echo "session path writable=".(is_writable($sp) ? 'yes' : 'no')."\n";

session_start();
$_SESSION['probe_time'] = time();
session_write_close();
session_start();
echo "session read/write=".(isset($_SESSION['probe_time']) ? 'yes' : 'no')."\n";
session_write_close();

$txt = file_get_contents(__DIR__.'/../include/mysql.php');
preg_match_all('/\$(server|user|password|db)\s*=\s*"([^"]*)"/', $txt, $m, PREG_SET_ORDER);
$cfg = array();
foreach ($m as $x) $cfg[$x[1]] = $x[2];

preg_match('/\$db_prefix\s*=\s*"([^"]+)"/', $txt, $pm);
$prefix = isset($pm[1]) ? $pm[1] : 'tbl';

echo "db host=".$cfg['server']."\n";
echo "db user=".$cfg['user']."\n";
echo "db name=".$cfg['db']."\n";

if (function_exists('mysqli_connect')) {
    $link = @mysqli_connect($cfg['server'], $cfg['user'], $cfg['password'], $cfg['db']);
    if (!$link) exit("mysqli error: ".mysqli_connect_error()."\n");

    mysqli_set_charset($link, 'latin1');
    $res = mysqli_query($link, "SELECT id, LENGTH(admin_password) len FROM `".$prefix."_config` WHERE id=1");
    if (!$res) exit("query error: ".mysqli_error($link)."\n");

    $row = mysqli_fetch_assoc($res);
    echo $row ? "config row ok, password_len=".$row['len']."\n" : "config row missing\n";
}
