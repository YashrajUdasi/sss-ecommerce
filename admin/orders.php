<?php
/**
 * =====================================================
 * NexGen Gaming Store - Admin: View Orders
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) { redirect(SITE_URL); }

$pageTitle = 'Manage Orders';
$orders = getAllOrders();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>/admin/">Dashboard</a>
            <span class="sep">›</span>
            <span>Orders</span>
        </div>
        <h1 class="page-title">All Orders</h1>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h3 class="empty-title">No Orders Yet</h3>
                <p class="empty-text">Orders will appear here once customers start shopping.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong>#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></strong></td>
                                <td><?= sanitize($order['username']) ?></td>
                                <td><?= sanitize($order['customer_name']) ?></td>
                                <td><?= sanitize($order['phone']) ?></td>
                                <td style="color: var(--neon-green); font-weight: 600;"><?= formatPrice($order['total']) ?></td>
                                <td><span class="status-badge <?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                <td><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
