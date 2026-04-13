<?php
/**
 * =====================================================
 * NexGen Gaming Store - Header (Navbar)
 * =====================================================
 * Included at the top of every page.
 */

require_once __DIR__ . '/functions.php';

// Get cart count for the badge
$cartCount = isLoggedIn() ? getCartCount($_SESSION['user_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="NexGen Gaming - Premium gaming laptops and consoles. Shop the latest tech with lightning-fast delivery.">
    <meta name="site-url" content="<?= SITE_URL ?>">
    <meta name="referrer" content="no-referrer">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?>NexGen Gaming</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loader">
            <div class="loader-ring"></div>
            <span class="loader-text">LOADING</span>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <!-- Logo -->
            <a href="<?= SITE_URL ?>" class="nav-logo">
                <span class="logo-icon">⚡</span>
                <span class="logo-text">NEX<span class="logo-accent">GEN</span></span>
            </a>

            <!-- Desktop Navigation Links -->
            <ul class="nav-links" id="navLinks">
                <li><a href="<?= SITE_URL ?>" class="nav-link">Home</a></li>
                <li><a href="<?= SITE_URL ?>/pages/products.php" class="nav-link">All Products</a></li>
                <li><a href="<?= SITE_URL ?>/pages/products.php?category=normal_laptop" class="nav-link">Laptops</a></li>
                <li><a href="<?= SITE_URL ?>/pages/products.php?category=gaming_laptop" class="nav-link">Gaming Laptops</a></li>
                <li><a href="<?= SITE_URL ?>/pages/products.php?category=console" class="nav-link">Consoles</a></li>
            </ul>

            <!-- Right Side Actions -->
            <div class="nav-actions">
                <!-- Search Toggle -->
                <button class="nav-btn" id="searchToggle" aria-label="Search">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </button>

                <!-- Cart -->
                <a href="<?= SITE_URL ?>/pages/cart.php" class="nav-btn cart-btn" id="cartBtn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span class="cart-badge" id="cartBadge"><?= $cartCount ?></span>
                </a>

                <!-- User Menu -->
                <?php if (isLoggedIn()): ?>
                    <div class="user-dropdown">
                        <button class="nav-btn user-btn" id="userDropdownBtn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span class="user-name"><?= sanitize($_SESSION['username']) ?></span>
                        </button>
                        <div class="dropdown-menu" id="userDropdown">
                            <?php if (isAdmin()): ?>
                                <a href="<?= SITE_URL ?>/admin/" class="dropdown-item">
                                    <span>🛠️</span> Admin Panel
                                </a>
                            <?php endif; ?>
                            <a href="<?= SITE_URL ?>/pages/logout.php" class="dropdown-item">
                                <span>🚪</span> Logout
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= SITE_URL ?>/pages/login.php" class="nav-btn login-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                            <polyline points="10 17 15 12 10 7"></polyline>
                            <line x1="15" y1="12" x2="3" y2="12"></line>
                        </svg>
                        <span>Login</span>
                    </a>
                <?php endif; ?>

                <!-- Mobile Menu Toggle -->
                <button class="nav-btn hamburger" id="hamburger" aria-label="Menu">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
            </div>
        </div>

        <!-- Search Bar (Hidden by default) -->
        <div class="search-bar" id="searchBar">
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Search laptops, consoles, brands..." autocomplete="off">
                <button class="search-close" id="searchClose">✕</button>
            </div>
        </div>
    </nav>

    <!-- Main Content Wrapper -->
    <main class="main-content">
