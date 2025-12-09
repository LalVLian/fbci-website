<?php
// includes/config.php

// Database connection settings
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'fbci_website'); // must match your imported fbci_website.sql DB name
define('DB_USER', 'root');
define('DB_PASS', ''); // set if you use a password in XAMPP

// Default timezone for the whole site
date_default_timezone_set('America/Indiana/Indianapolis');

// Base URL helper (adjust if fbci-site is in a subfolder or custom vhost)
if (!defined('BASE_URL')) {
    // Auto-detect, assuming http://localhost/fbci-site/
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $path   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/fbci-site/')), '/');
    $base   = $scheme . '://' . $host;

    // If installed at http://localhost/fbci-site/, enforce that:
    $base .= '/fbci-site';

    define('BASE_URL', $base);
}
