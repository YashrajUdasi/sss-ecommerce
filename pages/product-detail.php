<?php
/**
 * =====================================================
 * NexGen Gaming Store - Product Detail Page (v3)
 * Supports storage variants with dynamic pricing
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($productId);

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect(SITE_URL . '/pages/products.php');
}

$pageTitle = $product['name'];
$specs = json_decode($product['specs'], true) ?: [];
$variants = getProductVariants($productId);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<div class="container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Home</a>
            <span class="sep">›</span>
            <a href="<?= SITE_URL ?>/pages/products.php">Products</a>
            <span class="sep">›</span>
            <a href="<?= SITE_URL ?>/pages/products.php?category=<?= $product['category'] ?>">
                <?= getCategoryName($product['category']) ?>
            </a>
            <span class="sep">›</span>
            <span><?= sanitize($product['name']) ?></span>
        </div>
    </div>
</div>

<!-- Product Detail -->
<section class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="gallery-main">
                    <img src="<?= getProductImage($product['image']) ?>" alt="<?= sanitize($product['name']) ?>" id="mainImage">
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-detail-info">
                <span class="detail-category"><?= getCategoryLabel($product['category']) ?></span>
                <h1 class="detail-title"><?= sanitize($product['name']) ?></h1>
                
                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                    <?= starRating($product['rating']) ?>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">Brand: <strong style="color: var(--text-primary);"><?= sanitize($product['brand']) ?></strong></span>
                </div>

                <!-- Price Display -->
                <div class="detail-price" id="displayPrice"><?= formatPrice($product['price']) ?></div>

                <p class="detail-desc"><?= sanitize($product['description']) ?></p>

                <!-- Storage / Variant Selector -->
                <?php if (!empty($variants)): ?>
                    <h3 style="font-family: var(--font-display); font-size: 0.8rem; letter-spacing: 2px; color: var(--accent-light); text-transform: uppercase; margin-bottom: 12px;">Choose Configuration</h3>
                    <div class="variant-selector" id="variantSelector" style="margin-bottom: 28px;">
                        <?php foreach ($variants as $i => $variant): ?>
                            <button type="button" class="variant-btn <?= $i === 0 ? 'active' : '' ?>"
                                    data-variant-id="<?= $variant['id'] ?>"
                                    data-price="<?= $variant['price'] ?>"
                                    data-price-formatted="<?= formatPrice($variant['price']) ?>"
                                    data-stock="<?= $variant['stock'] ?>"
                                    onclick="selectVariant(this)">
                                <span class="variant-name"><?= sanitize($variant['variant_name']) ?></span>
                                <span class="variant-price"><?= formatPrice($variant['price']) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="selectedVariantId" value="<?= $variants[0]['id'] ?>">
                <?php endif; ?>

                <!-- Specifications -->
                <?php if (!empty($specs)): ?>
                    <h3 style="font-family: var(--font-display); font-size: 0.8rem; letter-spacing: 2px; color: var(--accent-light); text-transform: uppercase; margin-bottom: 16px;">Specifications</h3>
                    <div class="specs-grid">
                        <?php foreach ($specs as $key => $value): ?>
                            <div class="spec-item">
                                <div class="spec-label"><?= sanitize(ucfirst(str_replace('_', ' ', $key))) ?></div>
                                <div class="spec-value"><?= sanitize($value) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Stock -->
                <div class="stock-info" id="stockInfo" style="margin-bottom: 24px;">
                    <?php if ($product['stock'] > 0): ?>
                        <span class="stock-dot"></span>
                        In Stock (<span id="stockCount"><?= $product['stock'] ?></span> available)
                    <?php else: ?>
                        <span class="stock-dot" style="background: var(--neon-pink);"></span>
                        <span style="color: var(--neon-pink);">Out of Stock</span>
                    <?php endif; ?>
                </div>

                <!-- Add to Cart Actions -->
                <div class="detail-actions">
                    <div class="qty-control">
                        <button class="qty-btn" data-action="decrease">−</button>
                        <input type="number" class="qty-input" id="productQty" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button class="qty-btn" data-action="increase">+</button>
                    </div>
                    <?php if ($product['stock'] > 0): ?>
                        <button class="btn btn-primary" id="addToCartBtn" onclick="addToCartWithVariant(<?= $product['id'] ?>)" style="flex: 1;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            Add to Cart
                        </button>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled style="flex: 1; opacity: 0.5; cursor: not-allowed;">Out of Stock</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function selectVariant(btn) {
    // Remove active from all
    document.querySelectorAll('.variant-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    
    // Update price
    document.getElementById('displayPrice').textContent = btn.dataset.priceFormatted;
    
    // Update hidden variant ID
    document.getElementById('selectedVariantId').value = btn.dataset.variantId;
    
    // Update stock display
    const stock = parseInt(btn.dataset.stock);
    const stockInfo = document.getElementById('stockInfo');
    const stockCount = document.getElementById('stockCount');
    if (stockCount) stockCount.textContent = stock;
}

function addToCartWithVariant(productId) {
    const qty = parseInt(document.getElementById('productQty').value);
    const variantInput = document.getElementById('selectedVariantId');
    const variantId = variantInput ? variantInput.value : null;
    addToCart(productId, qty, variantId);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
