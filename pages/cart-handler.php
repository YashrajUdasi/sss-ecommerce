<?php
/**
 * =====================================================
 * NexGen Gaming Store - Cart Handler (AJAX Endpoint v3)
 * Supports product variants
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

// Must be logged in
if (!isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to add items to cart.',
        'redirect' => SITE_URL . '/pages/login.php'
    ]);
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$variantId = !empty($_POST['variant_id']) ? (int)$_POST['variant_id'] : null;

switch ($action) {
    case 'add':
        $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
        
        // Verify product exists
        $product = getProduct($productId);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            exit;
        }
        
        // Check stock
        if ($product['stock'] <= 0) {
            echo json_encode(['success' => false, 'message' => 'Product is out of stock.']);
            exit;
        }
        
        addToCart($userId, $productId, $quantity, $variantId);
        $cartCount = getCartCount($userId);
        
        echo json_encode([
            'success' => true,
            'message' => sanitize($product['name']) . ' added to cart!',
            'cart_count' => $cartCount
        ]);
        break;
        
    case 'update':
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        updateCartItem($userId, $productId, $quantity, $variantId);
        echo json_encode(['success' => true, 'message' => 'Cart updated.']);
        break;
        
    case 'remove':
        removeFromCart($userId, $productId, $variantId);
        $cartCount = getCartCount($userId);
        echo json_encode([
            'success' => true,
            'message' => 'Item removed from cart.',
            'cart_count' => $cartCount
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
