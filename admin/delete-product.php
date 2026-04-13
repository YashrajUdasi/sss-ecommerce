<?php
/**
 * =====================================================
 * NexGen Gaming Store - Admin: Delete Product
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) { redirect(SITE_URL); }

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId > 0) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute([':id' => $productId]);
    setFlash('success', 'Product deleted successfully.');
}

redirect(SITE_URL . '/admin/products.php');
