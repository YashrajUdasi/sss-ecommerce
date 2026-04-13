<?php
/**
 * =====================================================
 * NexGen Gaming Store - Signup Page
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) { redirect(SITE_URL); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');
    
    if (empty($username))       $errors[] = 'Username is required.';
    if (strlen($username) < 3)  $errors[] = 'Username must be at least 3 characters.';
    if (empty($email))          $errors[] = 'Email is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
    if (strlen($password) < 6)  $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)  $errors[] = 'Passwords do not match.';
    
    // Check existing
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email OR username = :username");
        $stmt->execute([':email' => $email, ':username' => $username]);
        if ($stmt->fetch()) {
            $errors[] = 'Email or username already exists.';
        }
    }
    
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->execute([':username' => $username, ':email' => $email, ':password' => $hashed]);
        
        setFlash('success', 'Account created successfully! Please login.');
        redirect(SITE_URL . '/pages/login.php');
    }
}

$pageTitle = 'Sign Up';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="auth-card">
        <h1 class="auth-title">Create Account</h1>
        <p class="auth-subtitle">Join NexGen Gaming today</p>
        
        <?php if (!empty($errors)): ?>
            <div style="background: rgba(255,45,117,0.1); border: 1px solid rgba(255,45,117,0.3); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px;">
                <?php foreach ($errors as $error): ?>
                    <p style="color: var(--neon-pink); font-size: 0.85rem;">⚠️ <?= sanitize($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-input" id="username" name="username" value="<?= sanitize($_POST['username'] ?? '') ?>" required placeholder="Choose a username" minlength="3">
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" class="form-input" id="email" name="email" value="<?= sanitize($_POST['email'] ?? '') ?>" required placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-input" id="password" name="password" required placeholder="Min 6 characters" minlength="6">
            </div>
            <div class="form-group">
                <label class="form-label" for="confirm_password">Confirm Password</label>
                <input type="password" class="form-input" id="confirm_password" name="confirm_password" required placeholder="Repeat your password">
            </div>
            <button type="submit" class="btn btn-primary btn-full">Create Account</button>
        </form>
        
        <p class="auth-link">Already have an account? <a href="<?= SITE_URL ?>/pages/login.php">Login</a></p>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
