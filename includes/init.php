<?php
// includes/init.php

// ---------------------------------------------------------------------
// 1. Development error reporting (turn off display_errors in production)
// ---------------------------------------------------------------------
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ---------------------------------------------------------------------
// 2. Define root path
// ---------------------------------------------------------------------
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(__DIR__ . '/..'));
}

// ---------------------------------------------------------------------
// 3. Load config (DB settings, BASE_URL, timezone)
// ---------------------------------------------------------------------
require_once __DIR__ . '/config.php';

// ---------------------------------------------------------------------
// 4. Start session (if not already started)
// ---------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------------------------
// 5. Create PDO connection
// ---------------------------------------------------------------------
try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // You can customize this error page later
    die('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

// ---------------------------------------------------------------------
// 6. Define allowed roles for this project
// ---------------------------------------------------------------------
const FBCI_ROLES = [
    'super_admin',
    'admin',
    'pastor',
    'office_manager',
    'media_team',
];

// ---------------------------------------------------------------------
// 7. Basic helper: safe redirect
// ---------------------------------------------------------------------
if (!function_exists('fbci_redirect')) {
    function fbci_redirect(string $path): void
    {
        // $path can be absolute (starting with http) or relative (like '/public/login.php')
        if (preg_match('#^https?://#i', $path)) {
            $url = $path;
        } else {
            $path = '/' . ltrim($path, '/');
            $url  = rtrim(BASE_URL, '/') . $path;
        }

        header('Location: ' . $url);
        exit;
    }
}

// ---------------------------------------------------------------------
// 8. Load authentication helpers
// ---------------------------------------------------------------------
require_once __DIR__ . '/auth.php';
