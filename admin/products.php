<?php
/**
 * =====================================================
 * NexGen Gaming Store - Admin: Manage Products
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) { redirect(SITE_URL); }

$pageTitle = 'Manage Products';
$products = getProducts();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>/admin/">Dashboard</a>
            <span class="sep">›</span>
            <span>Products</span>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <h1 class="page-title">Manage Products</h1>
            <a href="<?= SITE_URL ?>/admin/add-product.php" class="btn btn-primary btn-sm">➕ Add New Product</a>
        </div>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php $flash = getFlash(); if ($flash): ?>
            <div style="background: rgba(0,255,136,0.1); border: 1px solid rgba(0,255,136,0.3); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px;">
                <p style="color: var(--neon-green); font-size: 0.85rem;">✅ <?= sanitize($flash['message']) ?></p>
            </div>
        <?php endif; ?>

        <div style="overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><img src="<?= getProductImage($product['image']) ?>" class="product-thumb" alt=""></td>
                            <td><strong><?= sanitize($product['name']) ?></strong></td>
                            <td><?= getCategoryLabel($product['category']) ?></td>
                            <td><?= sanitize($product['brand']) ?></td>
                            <td style="color: var(--neon-green);"><?= formatPrice($product['price']) ?></td>
                            <td><?= $product['stock'] ?></td>
                            <td>⭐ <?= $product['rating'] ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= SITE_URL ?>/admin/edit-product.php?id=<?= $product['id'] ?>" class="table-btn edit">Edit</a>
                                    <a href="<?= SITE_URL ?>/admin/delete-product.php?id=<?= $product['id'] ?>" class="table-btn delete" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
