<?php
/**
 * =====================================================
 * NexGen Gaming Store - Database Connection (PDO)
 * =====================================================
 * Uses PDO with prepared statements for security.
 * Includes config.php for credentials.
 */

require_once __DIR__ . '/config.php';

try {
    // Create PDO connection with error handling
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Throw exceptions on error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Return associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                    // Use real prepared statements
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    // Show user-friendly error in production
    die('<div style="background:#1a1a2e;color:#e94560;padding:40px;font-family:monospace;text-align:center;border-radius:12px;margin:40px;">
        <h2>⚠️ Database Connection Failed</h2>
        <p>Make sure XAMPP MySQL is running and the database "nexgen_store" exists.</p>
        <p style="color:#666;">Error: ' . $e->getMessage() . '</p>
        <p><a href="http://localhost/phpmyadmin" style="color:#7b2ff7;">Open phpMyAdmin →</a></p>
    </div>');
}
