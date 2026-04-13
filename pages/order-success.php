<?php
/**
 * NexGen Gaming Store - Order Success Page
 */
$pageTitle = 'Order Confirmed';
require_once __DIR__ . '/../includes/header.php';

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>

<section class="section">
    <div class="container">
        <div class="success-page">
            <div class="success-icon">✓</div>
            <h1 class="success-title">Order Confirmed!</h1>
            <p style="color: var(--text-secondary); font-size: 1.1rem; margin-bottom: 12px;">
                Thank you for your order. Your order number is:
            </p>
            <p style="font-family: var(--font-display); font-size: 2rem; color: var(--accent-light); margin-bottom: 32px;">
                #<?= $orderId ?>
            </p>
            <p style="color: var(--text-muted); margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto;">
                We'll send you updates about your order via email. You can also check the status from the admin panel.
            </p>
            <div style="display: flex; gap: 16px; justify-content: center;">
                <a href="<?= SITE_URL ?>/pages/products.php" class="btn btn-primary">Continue Shopping</a>
                <a href="<?= SITE_URL ?>" class="btn btn-secondary">Go Home</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
