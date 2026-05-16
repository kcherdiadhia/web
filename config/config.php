<?php

define('DEBUG_MODE', true);  // ← mettre false en production

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}
// BASE_URL dynamique — fonctionne peu importe le nom du dossier sur WAMP/XAMPP
$_protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$_host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$_dir      = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
define('BASE_URL', $_protocol . '://' . $_host . $_dir);

define('SESSION_LIFETIME', 1800);

define('ROLES_VALIDES', ['CLIENT', 'RESTAURANT', 'ASSOCIATION', 'ADMIN']);

define('UPLOAD_PATH',   ROOT_PATH . '/public/uploads/');
define('UPLOAD_URL',    BASE_URL  . '/public/uploads/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
