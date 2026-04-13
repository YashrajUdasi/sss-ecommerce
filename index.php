<?php
/**
 * =====================================================
 * NexGen Gaming Store - Home Page
 * =====================================================
 */
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

// Fetch featured products
$featuredProducts = getFeaturedProducts();

// Count products per category
$normalCount  = $pdo->query("SELECT COUNT(*) FROM products WHERE category = 'normal_laptop'")->fetchColumn();
$gamingCount  = $pdo->query("SELECT COUNT(*) FROM products WHERE category = 'gaming_laptop'")->fetchColumn();
$consoleCount = $pdo->query("SELECT COUNT(*) FROM products WHERE category = 'console'")->fetchColumn();
?>

<!-- ============================================= HERO SECTION ============================================= -->
<section class="hero">
    <div class="hero-bg">
        <img src="<?= SITE_URL ?>/assets/images/hero-banner.png" alt="Gaming Setup">
    </div>
    <div class="hero-content">
        <div class="hero-text">
            <div class="hero-badge">
                <span class="dot"></span>
                NEW ARRIVALS 2026
            </div>
            <h1 class="hero-title">Level Up Your Gaming Experience</h1>
            <p class="hero-subtitle">Discover premium gaming laptops, everyday notebooks, and every console from retro classics to next-gen powerhouses — all at the best prices in India.</p>
            <div class="hero-actions">
                <a href="<?= SITE_URL ?>/pages/products.php" class="btn btn-primary">
                    Shop Now
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="<?= SITE_URL ?>/pages/products.php?category=console" class="btn btn-secondary">View Consoles</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="<?= SITE_URL ?>/assets/images/hero-laptop.png" alt="Gaming Laptop">
        </div>
    </div>
</section>

<!-- ============================================= CATEGORIES ============================================= -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="section-label">Browse By</p>
            <h2 class="section-title">Categories</h2>
            <p class="section-subtitle">Find exactly what you're looking for</p>
        </div>
        <div class="categories-grid" style="grid-template-columns: repeat(3, 1fr);">
            <a href="<?= SITE_URL ?>/pages/products.php?category=normal_laptop" class="category-card">
                <img src="<?= SITE_URL ?>/assets/images/normal-laptop-hp.png" alt="Normal Laptops">
                <div class="category-info">
                    <h3 class="category-name">💻 Normal Laptops</h3>
                    <p class="category-count"><?= $normalCount ?> Products</p>
                </div>
            </a>
            <a href="<?= SITE_URL ?>/pages/products.php?category=gaming_laptop" class="category-card">
                <img src="<?= SITE_URL ?>/assets/images/product-laptop-1.png" alt="Gaming Laptops">
                <div class="category-info">
                    <h3 class="category-name">🎮 Gaming Laptops</h3>
                    <p class="category-count"><?= $gamingCount ?> Products</p>
                </div>
            </a>
            <a href="<?= SITE_URL ?>/pages/products.php?category=console" class="category-card">
                <img src="<?= SITE_URL ?>/assets/images/hero-console.png" alt="Consoles">
                <div class="category-info">
                    <h3 class="category-name">🕹️ Gaming Consoles</h3>
                    <p class="category-count"><?= $consoleCount ?> Products</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- ============================================= TRENDING PRODUCTS ============================================= -->
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <p class="section-label">🔥 Hot Right Now</p>
            <h2 class="section-title">Trending Products</h2>
            <p class="section-subtitle">Our most popular picks this season</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <div class="product-img">
                        <a href="<?= SITE_URL ?>/pages/product-detail.php?id=<?= $product['id'] ?>">
                            <img src="<?= getProductImage($product['image']) ?>" alt="<?= sanitize($product['name']) ?>">
                        </a>
                        <?php if ($product['featured']): ?>
                            <span class="product-badge">Featured</span>
                        <?php endif; ?>
                        <button class="product-wishlist" aria-label="Wishlist">♡</button>
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag"><?= getCategoryLabel($product['category']) ?></span>
                        <h3 class="product-name">
                            <a href="<?= SITE_URL ?>/pages/product-detail.php?id=<?= $product['id'] ?>"><?= sanitize($product['name']) ?></a>
                        </h3>
                        <?= starRating($product['rating']) ?>
                        <div class="product-bottom">
                            <span class="product-price"><?= formatPrice($product['price']) ?></span>
                            <button class="add-cart-btn" data-product-id="<?= $product['id'] ?>" onclick="addToCart(<?= $product['id'] ?>)" title="Add to Cart">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: 48px;">
            <a href="<?= SITE_URL ?>/pages/products.php" class="btn btn-secondary">
                View All Products
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
