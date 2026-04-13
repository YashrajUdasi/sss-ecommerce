<?php
/**
 * =====================================================
 * NexGen Gaming Store - Admin: Add Product
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) { redirect(SITE_URL); }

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
    $image       = 'default.png';

    // Validation
    if (empty($name))     $errors[] = 'Product name is required.';
    if ($price <= 0)      $errors[] = 'Price must be greater than 0.';
    if (empty($category)) $errors[] = 'Category is required.';
    if (empty($brand))    $errors[] = 'Brand is required.';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image = 'product-' . time() . '.' . $ext;
            $uploadPath = __DIR__ . '/../assets/images/' . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
        } else {
            $errors[] = 'Invalid image format. Allowed: jpg, png, webp, gif';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO products (name, description, price, category, brand, image, specs, rating, stock, featured)
            VALUES (:name, :desc, :price, :category, :brand, :image, :specs, :rating, :stock, :featured)
        ");
        $stmt->execute([
            ':name'     => $name,
            ':desc'     => $description,
            ':price'    => $price,
            ':category' => $category,
            ':brand'    => $brand,
            ':image'    => $image,
            ':specs'    => $specs,
            ':rating'   => $rating,
            ':stock'    => $stock,
            ':featured' => $featured
        ]);

        setFlash('success', 'Product added successfully!');
        redirect(SITE_URL . '/admin/products.php');
    }
}

$pageTitle = 'Add Product';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>/admin/">Dashboard</a>
            <span class="sep">›</span>
            <a href="<?= SITE_URL ?>/admin/products.php">Products</a>
            <span class="sep">›</span>
            <span>Add Product</span>
        </div>
        <h1 class="page-title">Add New Product</h1>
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
                    <label class="form-label" for="name">Product Name *</label>
                    <input type="text" class="form-input" id="name" name="name" value="<?= sanitize($_POST['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-input" id="description" name="description" rows="4"><?= sanitize($_POST['description'] ?? '') ?></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="price">Price (₹) *</label>
                        <input type="number" step="0.01" class="form-input" id="price" name="price" value="<?= sanitize($_POST['price'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="stock">Stock *</label>
                        <input type="number" class="form-input" id="stock" name="stock" value="<?= sanitize($_POST['stock'] ?? '0') ?>" required>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="category">Category *</label>
                        <select class="form-input" id="category" name="category" required>
                            <option value="">Select</option>
                            <option value="normal_laptop" <?= ($_POST['category'] ?? '') === 'normal_laptop' ? 'selected' : '' ?>>Normal Laptop</option>
                            <option value="gaming_laptop" <?= ($_POST['category'] ?? '') === 'gaming_laptop' ? 'selected' : '' ?>>Gaming Laptop</option>
                            <option value="console" <?= ($_POST['category'] ?? '') === 'console' ? 'selected' : '' ?>>Console</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="brand">Brand *</label>
                        <input type="text" class="form-input" id="brand" name="brand" value="<?= sanitize($_POST['brand'] ?? '') ?>" required>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="rating">Rating (0-5)</label>
                        <input type="number" step="0.1" min="0" max="5" class="form-input" id="rating" name="rating" value="<?= sanitize($_POST['rating'] ?? '0') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="image">Product Image</label>
                        <input type="file" class="form-input" id="image" name="image" accept="image/*" style="padding: 10px;">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="specs">Specs (JSON format)</label>
                    <textarea class="form-input" id="specs" name="specs" rows="3" placeholder='{"processor": "...", "ram": "...", "storage": "..."}'><?= sanitize($_POST['specs'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label class="filter-option" style="cursor: pointer;">
                        <input type="checkbox" name="featured" value="1" <?= isset($_POST['featured']) ? 'checked' : '' ?>>
                        <span class="filter-check"></span>
                        <span>Mark as Featured Product</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Add Product</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
