<?php
/**
 * =====================================================
 * NexGen Gaming Store - Admin Dashboard
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

// Restrict to admin only
if (!isAdmin()) {
    setFlash('error', 'Access denied.');
    redirect(SITE_URL);
}

$pageTitle = 'Admin Dashboard';

// Get stats
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue  = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders")->fetchColumn();

// Recent orders
$recentOrders = $pdo->query("
    SELECT o.*, u.username FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC LIMIT 10
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">🛠️ Admin Dashboard</h1>
        <p style="color: var(--text-muted); margin-top: 8px;">Welcome back, <?= sanitize($_SESSION['username']) ?></p>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <!-- Stats Cards -->
        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-value"><?= $totalProducts ?></div>
                <div class="stat-label">Products</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $totalUsers ?></div>
                <div class="stat-label">Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $totalOrders ?></div>
                <div class="stat-label">Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="font-size: 1.5rem;"><?= formatPrice($totalRevenue) ?></div>
                <div class="stat-label">Revenue</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div style="display: flex; gap: 12px; margin-bottom: 32px; flex-wrap: wrap;">
            <a href="<?= SITE_URL ?>/admin/products.php" class="btn btn-primary btn-sm">📦 Manage Products</a>
            <a href="<?= SITE_URL ?>/admin/add-product.php" class="btn btn-secondary btn-sm">➕ Add Product</a>
            <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-secondary btn-sm">📋 View Orders</a>
        </div>

        <!-- Recent Orders Table -->
        <h3 style="font-family: var(--font-display); font-size: 0.85rem; letter-spacing: 2px; color: var(--accent-light); text-transform: uppercase; margin-bottom: 16px;">Recent Orders</h3>
        
        <?php if (empty($recentOrders)): ?>
            <div class="empty-state" style="padding: 40px;">
                <p class="empty-text">No orders yet.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><strong>#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></strong></td>
                                <td><?= sanitize($order['username']) ?></td>
                                <td style="color: var(--neon-green); font-weight: 600;"><?= formatPrice($order['total']) ?></td>
                                <td><span class="status-badge <?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
