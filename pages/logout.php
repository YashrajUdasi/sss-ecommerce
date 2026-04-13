<?php
/**
 * NexGen Gaming Store - Logout
 */
require_once __DIR__ . '/../includes/functions.php';
session_destroy();
header("Location: " . SITE_URL);
exit;
