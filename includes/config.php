<?php
/**
 * =====================================================
 * NexGen Gaming Store - Database Configuration
 * =====================================================
 * XAMPP default settings: localhost, root, no password
 * Change these values if your setup differs.
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'nexgen_store');
define('DB_USER', 'root');
define('DB_PASS', '');           // Default XAMPP: empty password
define('DB_CHARSET', 'utf8mb4');

// Site settings
define('SITE_NAME', 'NexGen Gaming');
define('SITE_URL', 'http://localhost/SSS');  // Change if your folder name differs

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
