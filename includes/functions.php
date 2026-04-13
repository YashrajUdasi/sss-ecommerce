<?php
/**
 * =====================================================
 * NexGen Gaming Store - Helper Functions (v3)
 * =====================================================
 * Supports product variants, INR pricing, and full cart flow
 */

require_once __DIR__ . '/db.php';

// =====================================================
// AUTHENTICATION FUNCTIONS
// =====================================================

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// =====================================================
// PRODUCT FUNCTIONS
// =====================================================

function getProducts($filters = []) {
    global $pdo;
    
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];
    
    if (!empty($filters['category'])) {
        $sql .= " AND category = :category";
        $params[':category'] = $filters['category'];
    }
    if (!empty($filters['brand'])) {
        $sql .= " AND brand = :brand";
        $params[':brand'] = $filters['brand'];
    }
    if (!empty($filters['min_price'])) {
        $sql .= " AND price >= :min_price";
        $params[':min_price'] = $filters['min_price'];
    }
    if (!empty($filters['max_price'])) {
        $sql .= " AND price <= :max_price";
        $params[':max_price'] = $filters['max_price'];
    }
    if (!empty($filters['search'])) {
        $sql .= " AND (name LIKE :search OR description LIKE :search2 OR brand LIKE :search3)";
        $params[':search'] = '%' . $filters['search'] . '%';
        $params[':search2'] = '%' . $filters['search'] . '%';
        $params[':search3'] = '%' . $filters['search'] . '%';
    }
    
    $sort = $filters['sort'] ?? 'newest';
    switch ($sort) {
        case 'price_low':  $sql .= " ORDER BY price ASC"; break;
        case 'price_high': $sql .= " ORDER BY price DESC"; break;
        case 'rating':     $sql .= " ORDER BY rating DESC"; break;
        default:           $sql .= " ORDER BY created_at DESC";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProduct($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function getFeaturedProducts() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM products WHERE featured = 1 ORDER BY rating DESC LIMIT 8");
    return $stmt->fetchAll();
}

function getBrands() {
    global $pdo;
    $stmt = $pdo->query("SELECT DISTINCT brand FROM products ORDER BY brand");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// =====================================================
// VARIANT FUNCTIONS
// =====================================================

function getProductVariants($productId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = :pid ORDER BY sort_order ASC");
    $stmt->execute([':pid' => $productId]);
    return $stmt->fetchAll();
}

function getVariant($variantId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM product_variants WHERE id = :id");
    $stmt->execute([':id' => $variantId]);
    return $stmt->fetch();
}

// =====================================================
// CART FUNCTIONS (with variant support)
// =====================================================

function getCartItems($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT c.*, p.name, p.price AS base_price, p.image, p.stock AS base_stock,
               pv.variant_name, pv.price AS variant_price, pv.stock AS variant_stock
        FROM cart c
        JOIN products p ON c.product_id = p.id
        LEFT JOIN product_variants pv ON c.variant_id = pv.id
        WHERE c.user_id = :user_id
    ");
    $stmt->execute([':user_id' => $userId]);
    $items = $stmt->fetchAll();
    
    // Calculate effective price and stock per item
    foreach ($items as &$item) {
        $item['price'] = $item['variant_price'] ?? $item['base_price'];
        $item['stock'] = $item['variant_stock'] ?? $item['base_stock'];
    }
    return $items;
}

function getCartCount($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $userId]);
    $count = $stmt->fetchColumn();
    return $count ? (int)$count : 0;
}

function getCartTotal($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT SUM(c.quantity * COALESCE(pv.price, p.price)) as total
        FROM cart c
        JOIN products p ON c.product_id = p.id
        LEFT JOIN product_variants pv ON c.variant_id = pv.id
        WHERE c.user_id = :user_id
    ");
    $stmt->execute([':user_id' => $userId]);
    $result = $stmt->fetch();
    return $result['total'] ?? 0;
}

function addToCart($userId, $productId, $quantity = 1, $variantId = null) {
    global $pdo;
    
    // Build the unique key check
    if ($variantId) {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = :uid AND product_id = :pid AND variant_id = :vid");
        $stmt->execute([':uid' => $userId, ':pid' => $productId, ':vid' => $variantId]);
    } else {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = :uid AND product_id = :pid AND variant_id IS NULL");
        $stmt->execute([':uid' => $userId, ':pid' => $productId]);
    }
    
    $existing = $stmt->fetch();
    
    if ($existing) {
        $newQty = $existing['quantity'] + $quantity;
        $stmt = $pdo->prepare("UPDATE cart SET quantity = :qty WHERE id = :id");
        $stmt->execute([':qty' => $newQty, ':id' => $existing['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, variant_id, quantity) VALUES (:uid, :pid, :vid, :qty)");
        $stmt->execute([':uid' => $userId, ':pid' => $productId, ':vid' => $variantId, ':qty' => $quantity]);
    }
    return true;
}

function updateCartItem($userId, $productId, $quantity, $variantId = null) {
    global $pdo;
    if ($quantity <= 0) {
        return removeFromCart($userId, $productId, $variantId);
    }
    if ($variantId) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = :qty WHERE user_id = :uid AND product_id = :pid AND variant_id = :vid");
        $stmt->execute([':qty' => $quantity, ':uid' => $userId, ':pid' => $productId, ':vid' => $variantId]);
    } else {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = :qty WHERE user_id = :uid AND product_id = :pid AND variant_id IS NULL");
        $stmt->execute([':qty' => $quantity, ':uid' => $userId, ':pid' => $productId]);
    }
    return true;
}

function removeFromCart($userId, $productId, $variantId = null) {
    global $pdo;
    if ($variantId) {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = :uid AND product_id = :pid AND variant_id = :vid");
        $stmt->execute([':uid' => $userId, ':pid' => $productId, ':vid' => $variantId]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = :uid AND product_id = :pid AND variant_id IS NULL");
        $stmt->execute([':uid' => $userId, ':pid' => $productId]);
    }
    return true;
}

function clearCart($userId) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $userId]);
    return true;
}

// =====================================================
// ORDER FUNCTIONS
// =====================================================

function placeOrder($userId, $name, $address, $phone) {
    global $pdo;
    
    $cartItems = getCartItems($userId);
    if (empty($cartItems)) return false;
    
    $total = getCartTotal($userId);
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, total, customer_name, address, phone)
            VALUES (:uid, :total, :name, :address, :phone)
        ");
        $stmt->execute([
            ':uid'     => $userId,
            ':total'   => $total,
            ':name'    => $name,
            ':address' => $address,
            ':phone'   => $phone
        ]);
        $orderId = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, variant_id, variant_name, quantity, price)
            VALUES (:oid, :pid, :vid, :vname, :qty, :price)
        ");
        
        foreach ($cartItems as $item) {
            $stmt->execute([
                ':oid'   => $orderId,
                ':pid'   => $item['product_id'],
                ':vid'   => $item['variant_id'],
                ':vname' => $item['variant_name'] ?? null,
                ':qty'   => $item['quantity'],
                ':price' => $item['price']
            ]);
            
            // Reduce stock
            if ($item['variant_id']) {
                $upd = $pdo->prepare("UPDATE product_variants SET stock = stock - :qty WHERE id = :id");
                $upd->execute([':qty' => $item['quantity'], ':id' => $item['variant_id']]);
            }
            $upd = $pdo->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");
            $upd->execute([':qty' => $item['quantity'], ':id' => $item['product_id']]);
        }
        
        clearCart($userId);
        $pdo->commit();
        return $orderId;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

function getUserOrders($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = :uid ORDER BY created_at DESC");
    $stmt->execute([':uid' => $userId]);
    return $stmt->fetchAll();
}

function getAllOrders() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT o.*, u.username 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC
    ");
    return $stmt->fetchAll();
}

// =====================================================
// UTILITY FUNCTIONS
// =====================================================

function starRating($rating) {
    $html = '<div class="star-rating">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            $html .= '<span class="star filled">★</span>';
        } elseif ($i - 0.5 <= $rating) {
            $html .= '<span class="star half">★</span>';
        } else {
            $html .= '<span class="star">★</span>';
        }
    }
    $html .= '<span class="rating-num">(' . $rating . ')</span>';
    $html .= '</div>';
    return $html;
}

function formatPrice($price) {
    return '₹' . number_format($price, 0);
}

function getCategoryLabel($category) {
    $labels = [
        'normal_laptop' => '💻 Laptop',
        'gaming_laptop'  => '🎮 Gaming Laptop',
        'console'        => '🕹️ Console',
    ];
    return $labels[$category] ?? ucfirst($category);
}

function getCategoryName($category) {
    $names = [
        'normal_laptop' => 'Normal Laptops',
        'gaming_laptop'  => 'Gaming Laptops',
        'console'        => 'Consoles',
    ];
    return $names[$category] ?? ucfirst($category);
}

/**
 * Get product image URL - supports both external URLs and local files
 */
function getProductImage($image) {
    if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
        return $image;
    }
    return SITE_URL . '/assets/images/' . $image;
}
