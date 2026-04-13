<?php
/**
 * =====================================================
 * NexGen Gaming Store - Product Listing Page
 * =====================================================
 */
$pageTitle = 'Products';
require_once __DIR__ . '/../includes/header.php';

// Get filter values from URL
$filters = [
    'category'  => $_GET['category'] ?? '',
    'brand'     => $_GET['brand'] ?? '',
    'min_price' => $_GET['min_price'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'search'    => $_GET['search'] ?? '',
    'sort'      => $_GET['sort'] ?? 'newest',
];

$products = getProducts($filters);
$brands = getBrands();

// Page title based on filters
$heading = 'All Products';
if ($filters['category'] === 'normal_laptop') $heading = 'Normal Laptops';
if ($filters['category'] === 'gaming_laptop') $heading = 'Gaming Laptops';
if ($filters['category'] === 'console') $heading = 'Gaming Consoles';
if ($filters['search']) $heading = 'Search: "' . sanitize($filters['search']) . '"';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Home</a>
            <span class="sep">›</span>
            <span><?= $heading ?></span>
        </div>
        <h1 class="page-title"><?= $heading ?></h1>
        <p style="color: var(--text-muted); margin-top: 8px;"><?= count($products) ?> product<?= count($products) !== 1 ? 's' : '' ?> found</p>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="products-layout">
            
            <!-- Filters Sidebar -->
            <aside class="filters-sidebar">
                <!-- Category Filter -->
                <div class="filter-group">
                    <h4 class="filter-title">Category</h4>
                    <div class="filter-options">
                        <div class="filter-option <?= empty($filters['category']) ? 'active' : '' ?>" data-category="all">
                            <span class="filter-check"></span>
                            <span>All Products</span>
                        </div>
                        <div class="filter-option <?= $filters['category'] === 'normal_laptop' ? 'active' : '' ?>" data-category="normal_laptop">
                            <span class="filter-check"></span>
                            <span>💻 Normal Laptops</span>
                        </div>
                        <div class="filter-option <?= $filters['category'] === 'gaming_laptop' ? 'active' : '' ?>" data-category="gaming_laptop">
                            <span class="filter-check"></span>
                            <span>🎮 Gaming Laptops</span>
                        </div>
                        <div class="filter-option <?= $filters['category'] === 'console' ? 'active' : '' ?>" data-category="console">
                            <span class="filter-check"></span>
                            <span>🕹️ Consoles</span>
                        </div>
                    </div>
                </div>

                <!-- Brand Filter -->
                <div class="filter-group">
                    <h4 class="filter-title">Brand</h4>
                    <div class="filter-options">
                        <div class="filter-option <?= empty($filters['brand']) ? 'active' : '' ?>" data-brand="all">
                            <span class="filter-check"></span>
                            <span>All Brands</span>
                        </div>
                        <?php foreach ($brands as $brand): ?>
                            <div class="filter-option <?= $filters['brand'] === $brand ? 'active' : '' ?>" data-brand="<?= sanitize($brand) ?>">
                                <span class="filter-check"></span>
                                <span><?= sanitize($brand) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Price Range -->
                <div class="filter-group">
                    <h4 class="filter-title">Price Range (₹)</h4>
                    <div class="price-inputs">
                        <input type="number" id="minPrice" placeholder="Min ₹" value="<?= sanitize($filters['min_price']) ?>">
                        <input type="number" id="maxPrice" placeholder="Max ₹" value="<?= sanitize($filters['max_price']) ?>">
                    </div>
                </div>

                <!-- Sort -->
                <div class="filter-group">
                    <h4 class="filter-title">Sort By</h4>
                    <select id="sortSelect" style="width: 100%;">
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="price_low" <?= $filters['sort'] === 'price_low' ? 'selected' : '' ?>>Price: Low → High</option>
                        <option value="price_high" <?= $filters['sort'] === 'price_high' ? 'selected' : '' ?>>Price: High → Low</option>
                        <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>Top Rated</option>
                    </select>
                </div>
            </aside>

            <!-- Products Grid -->
            <div>
                <?php if (empty($products)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">🔍</div>
                        <h3 class="empty-title">No Products Found</h3>
                        <p class="empty-text">Try adjusting your filters or search terms.</p>
                        <a href="<?= SITE_URL ?>/pages/products.php" class="btn btn-primary">Clear Filters</a>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
