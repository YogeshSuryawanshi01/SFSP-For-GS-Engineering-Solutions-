<?php
declare(strict_types=1);
$config = require __DIR__ . '/../config/config.php';
if (is_file(__DIR__ . '/../config/local.php')) $config = array_merge($config, require __DIR__ . '/../config/local.php');
date_default_timezone_set('Asia/Kolkata');
if (session_status() !== PHP_SESSION_ACTIVE) {
    $sessionDir = __DIR__ . '/../storage/sessions';
    if (!is_dir($sessionDir)) mkdir($sessionDir, 0700, true);
    if (is_writable($sessionDir)) session_save_path($sessionDir);
    session_set_cookie_params(['httponly'=>true,'secure'=>isset($_SERVER['HTTPS']),'samesite'=>'Lax']);
    session_start();
}
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store, private');
try {
    $pdo = new PDO("mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4", $config['db_user'], $config['db_pass'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
} catch (Throwable $e) {
    http_response_code(503);
    $dbError = $config['debug'] ? $e->getMessage() : 'The database is unavailable. Import database/schema.sql and check config/config.php.';
    if (PHP_SAPI !== 'cli') { echo '<!doctype html><meta charset="utf-8"><title>SFSP setup</title><link rel="stylesheet" href="assets/css/style.css"><main class="container narrow"><section class="panel"><h1>Connect your database</h1><p>'.htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8').'</p><p>See <a href="README.md">the installation guide</a>.</p></section></main>'; }
    exit;
}
require_once __DIR__ . '/functions.php';
$adminEmail = 'admin@sfsp.com';
$adminCheck = $pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
$adminCheck->execute([$adminEmail]);
if (!$adminCheck->fetchColumn()) {
    $createAdmin = $pdo->prepare('INSERT INTO users(name,email,password_hash,role,verified) VALUES(?,?,?,"admin",1)');
    $createAdmin->execute(['SFSP Administrator',$adminEmail,password_hash('admin@1234',PASSWORD_DEFAULT)]);
}
