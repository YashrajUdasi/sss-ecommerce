<?php
/**
 * =====================================================
 * NexGen Gaming Store - Admin: Edit Product
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) { redirect(SITE_URL); }

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($productId);

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect(SITE_URL . '/admin/products.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $category    = $_POST['category'] ?? '';
    $brand       = trim($_POST['brand'] ?? '');
    $stock       = intval($_POST['stock'] ?? 0);
    $rating      = floatval($_POST['rating'] ?? 0);
    $featured    = isset($_POST['featured']) ? 1 : 0;
    $specs       = trim($_POST['specs'] ?? '{}');
    $image       = $product['image']; // Keep existing image

    if (empty($name))     $errors[] = 'Product name is required.';
    if ($price <= 0)      $errors[] = 'Price must be greater than 0.';
    if (empty($category)) $errors[] = 'Category is required.';
    if (empty($brand))    $errors[] = 'Brand is required.';

    // Handle new image upload
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image = 'product-' . time() . '.' . $ext;
            $uploadPath = __DIR__ . '/../assets/images/' . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
        } else {
            $errors[] = 'Invalid image format.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE products SET name=:name, description=:desc, price=:price, category=:category, 
            brand=:brand, image=:image, specs=:specs, rating=:rating, stock=:stock, featured=:featured
            WHERE id=:id
        ");
        $stmt->execute([
            ':name' => $name, ':desc' => $description, ':price' => $price,
            ':category' => $category, ':brand' => $brand, ':image' => $image,
            ':specs' => $specs, ':rating' => $rating, ':stock' => $stock,
            ':featured' => $featured, ':id' => $productId
        ]);

        setFlash('success', 'Product updated successfully!');
        redirect(SITE_URL . '/admin/products.php');
    }
}

$pageTitle = 'Edit Product';
$specs_str = $product['specs'] ?? '{}';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>/admin/">Dashboard</a>
            <span class="sep">›</span>
            <a href="<?= SITE_URL ?>/admin/products.php">Products</a>
            <span class="sep">›</span>
            <span>Edit: <?= sanitize($product['name']) ?></span>
        </div>
        <h1 class="page-title">Edit Product</h1>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container" style="max-width: 700px;">
        <?php if (!empty($errors)): ?>
            <div style="background: rgba(255,45,117,0.1); border: 1px solid rgba(255,45,117,0.3); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px;">
                <?php foreach ($errors as $error): ?>
                    <p style="color: var(--neon-pink); font-size: 0.85rem;">⚠️ <?= sanitize($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="checkout-section">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" class="form-input" name="name" value="<?= sanitize($product['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-input" name="description" rows="4"><?= sanitize($product['description']) ?></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Price (₹) *</label>
                        <input type="number" step="0.01" class="form-input" name="price" value="<?= $product['price'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock *</label>
                        <input type="number" class="form-input" name="stock" value="<?= $product['stock'] ?>" required>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <select class="form-input" name="category" required>
                            <option value="normal_laptop" <?= $product['category'] === 'normal_laptop' ? 'selected' : '' ?>>Normal Laptop</option>
                            <option value="gaming_laptop" <?= $product['category'] === 'gaming_laptop' ? 'selected' : '' ?>>Gaming Laptop</option>
                            <option value="console" <?= $product['category'] === 'console' ? 'selected' : '' ?>>Console</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Brand *</label>
                        <input type="text" class="form-input" name="brand" value="<?= sanitize($product['brand']) ?>" required>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Rating (0-5)</label>
                        <input type="number" step="0.1" min="0" max="5" class="form-input" name="rating" value="<?= $product['rating'] ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Image (optional)</label>
                        <input type="file" class="form-input" name="image" accept="image/*" style="padding: 10px;">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Current Image: <?= sanitize($product['image']) ?></label>
                    <img src="<?= getProductImage($product['image']) ?>" style="width: 100px; border-radius: 8px; margin-top: 8px;">
                </div>
                <div class="form-group">
                    <label class="form-label">Specs (JSON)</label>
                    <textarea class="form-input" name="specs" rows="3"><?= sanitize($specs_str) ?></textarea>
                </div>
                <div class="form-group">
                    <label class="filter-option" style="cursor: pointer;">
                        <input type="checkbox" name="featured" value="1" <?= $product['featured'] ? 'checked' : '' ?>>
                        <span class="filter-check"></span>
                        <span>Featured Product</span>
                    </label>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Save Changes</button>
                    <a href="<?= SITE_URL ?>/admin/products.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
