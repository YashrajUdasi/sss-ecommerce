<?php
/**
 * =====================================================
 * NexGen Gaming Store - Login Page
 * =====================================================
 */
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) { redirect(SITE_URL); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($email))    $errors[] = 'Email is required.';
    if (empty($password)) $errors[] = 'Password is required.';
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            
            setFlash('success', 'Welcome back, ' . $user['username'] . '!');
            redirect(SITE_URL);
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="auth-card">
        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Login to your NexGen account</p>
        
        <?php if (!empty($errors)): ?>
            <div style="background: rgba(255,45,117,0.1); border: 1px solid rgba(255,45,117,0.3); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px;">
                <?php foreach ($errors as $error): ?>
                    <p style="color: var(--neon-pink); font-size: 0.85rem;">⚠️ <?= sanitize($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php $flash = getFlash(); if ($flash): ?>
            <div style="background: rgba(0,255,136,0.1); border: 1px solid rgba(0,255,136,0.3); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px;">
                <p style="color: var(--neon-green); font-size: 0.85rem;">✅ <?= sanitize($flash['message']) ?></p>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" class="form-input" id="email" name="email" value="<?= sanitize($_POST['email'] ?? '') ?>" required placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-input" id="password" name="password" required placeholder="Enter your password">
            </div>
            <button type="submit" class="btn btn-primary btn-full">Login</button>
        </form>
        
        <p class="auth-link">Don't have an account? <a href="<?= SITE_URL ?>/pages/signup.php">Sign up</a></p>
        
        <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); text-align: center;">
            <p style="font-size: 0.75rem; color: var(--text-muted);">Demo Admin: admin@nexgen.com / password</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
