<?php
/**
 * =====================================================
 * NexGen Gaming Store - Checkout Page (v3)
 * =====================================================
 */
$pageTitle = 'Checkout';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    setFlash('error', 'Please login to checkout.');
    redirect(SITE_URL . '/pages/login.php');
}

$cartItems = getCartItems($_SESSION['user_id']);
$cartTotal = getCartTotal($_SESSION['user_id']);

if (empty($cartItems)) {
    setFlash('info', 'Your cart is empty.');
    redirect(SITE_URL . '/pages/cart.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['fullname'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    
    if (empty($name))    $errors[] = 'Full name is required.';
    if (empty($address)) $errors[] = 'Address is required.';
    if (empty($phone))   $errors[] = 'Phone number is required.';
    
    if (empty($errors)) {
        $orderId = placeOrder($_SESSION['user_id'], $name, $address, $phone);
        if ($orderId) {
            setFlash('success', 'Order placed successfully! Order #' . $orderId);
            redirect(SITE_URL . '/pages/order-success.php?id=' . $orderId);
        } else {
            $errors[] = 'Failed to place order. Please try again.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Home</a>
            <span class="sep">›</span>
            <a href="<?= SITE_URL ?>/pages/cart.php">Cart</a>
            <span class="sep">›</span>
            <span>Checkout</span>
        </div>
        <h1 class="page-title">Checkout</h1>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php if (!empty($errors)): ?>
            <div style="background: rgba(255,45,117,0.1); border: 1px solid rgba(255,45,117,0.3); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px;">
                <?php foreach ($errors as $error): ?>
                    <p style="color: var(--neon-pink); font-size: 0.85rem;">⚠️ <?= sanitize($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="checkout-layout">
            <!-- Shipping Form -->
            <div class="checkout-form">
                <div class="checkout-section">
                    <h3 class="checkout-section-title">Shipping Information</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label class="form-label" for="fullname">Full Name *</label>
                            <input type="text" class="form-input" id="fullname" name="fullname" value="<?= sanitize($_POST['fullname'] ?? '') ?>" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="address">Delivery Address *</label>
                            <textarea class="form-input" id="address" name="address" rows="3" required placeholder="House/Flat No., Street, City, State, PIN Code"><?= sanitize($_POST['address'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number *</label>
                            <input type="tel" class="form-input" id="phone" name="phone" value="<?= sanitize($_POST['phone'] ?? '') ?>" required placeholder="+91 XXXXX XXXXX">
                        </div>
                        <button type="submit" class="btn btn-primary btn-full" style="margin-top: 12px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                            Place Order — <?= formatPrice($cartTotal) ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="cart-summary">
                <h3 class="summary-title">Your Order</h3>
                <?php foreach ($cartItems as $item): ?>
                    <div style="display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--border);">
                        <img src="<?= getProductImage($item['image']) ?>" alt="" style="width: 56px; height: 56px; border-radius: 8px; object-fit: cover; background: var(--surface);">
                        <div style="flex: 1; min-width: 0;">
                            <p style="font-size: 0.85rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= sanitize($item['name']) ?></p>
                            <?php if ($item['variant_name']): ?>
                                <p style="font-size: 0.75rem; color: var(--accent-light);"><?= sanitize($item['variant_name']) ?></p>
                            <?php endif; ?>
                            <p style="font-size: 0.8rem; color: var(--text-muted);">Qty: <?= $item['quantity'] ?></p>
                        </div>
                        <span style="color: var(--neon-green); font-family: var(--font-display); font-weight: 700; font-size: 0.85rem; white-space: nowrap;">
                            <?= formatPrice($item['price'] * $item['quantity']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
                <div class="summary-row" style="border-bottom: none; padding-top: 16px;">
                    <span>Shipping</span>
                    <span style="color: var(--neon-green);">FREE</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span class="summary-value"><?= formatPrice($cartTotal) ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
