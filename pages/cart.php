<?php
/**
 * =====================================================
 * NexGen Gaming Store - Cart Page (v3)
 * Shows variant name, handles variant-aware operations
 * =====================================================
 */
$pageTitle = 'Shopping Cart';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    setFlash('error', 'Please login to view your cart.');
    redirect(SITE_URL . '/pages/login.php');
}

require_once __DIR__ . '/../includes/header.php';

$cartItems = getCartItems($_SESSION['user_id']);
$cartTotal = getCartTotal($_SESSION['user_id']);
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Home</a>
            <span class="sep">›</span>
            <span>Shopping Cart</span>
        </div>
        <h1 class="page-title">Shopping Cart</h1>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php if (empty($cartItems)): ?>
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <h3 class="empty-title">Your Cart is Empty</h3>
                <p class="empty-text">Looks like you haven't added any products yet.</p>
                <a href="<?= SITE_URL ?>/pages/products.php" class="btn btn-primary">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-img">
                                <a href="<?= SITE_URL ?>/pages/product-detail.php?id=<?= $item['product_id'] ?>">
                                    <img src="<?= getProductImage($item['image']) ?>" alt="<?= sanitize($item['name']) ?>">
                                </a>
                            </div>
                            <div class="cart-item-info">
                                <a href="<?= SITE_URL ?>/pages/product-detail.php?id=<?= $item['product_id'] ?>" class="cart-item-name"><?= sanitize($item['name']) ?></a>
                                <?php if ($item['variant_name']): ?>
                                    <span style="font-size: 0.8rem; color: var(--accent-light); background: rgba(123,47,247,0.1); padding: 3px 10px; border-radius: 20px; display: inline-block; width: fit-content;">
                                        <?= sanitize($item['variant_name']) ?>
                                    </span>
                                <?php endif; ?>
                                <span class="cart-item-price"><?= formatPrice($item['price']) ?></span>
                            </div>
                            <div class="cart-item-actions">
                                <div class="qty-control">
                                    <button class="qty-btn" onclick="updateCart(<?= $item['product_id'] ?>, <?= $item['quantity'] - 1 ?>, <?= $item['variant_id'] ? $item['variant_id'] : 'null' ?>)">−</button>
                                    <input type="number" class="qty-input" value="<?= $item['quantity'] ?>" readonly>
                                    <button class="qty-btn" onclick="updateCart(<?= $item['product_id'] ?>, <?= $item['quantity'] + 1 ?>, <?= $item['variant_id'] ? $item['variant_id'] : 'null' ?>)">+</button>
                                </div>
                                <span style="color: var(--neon-green); font-family: var(--font-display); font-weight: 700; font-size: 1rem;">
                                    <?= formatPrice($item['price'] * $item['quantity']) ?>
                                </span>
                                <button class="remove-btn" onclick="removeFromCartItem(<?= $item['product_id'] ?>, <?= $item['variant_id'] ? $item['variant_id'] : 'null' ?>)" title="Remove">✕</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3 class="summary-title">Order Summary</h3>
                    <div class="summary-row">
                        <span>Items (<?= count($cartItems) ?>)</span>
                        <span><?= formatPrice($cartTotal) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span style="color: var(--neon-green);">FREE</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="summary-value"><?= formatPrice($cartTotal) ?></span>
                    </div>
                    <a href="<?= SITE_URL ?>/pages/checkout.php" class="btn btn-primary btn-full" style="margin-top: 20px;">
                        Proceed to Checkout
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
