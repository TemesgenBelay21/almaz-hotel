<?php $title = 'Login - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="form-page">
    <div class="form-card">

        <h2>Welcome Back</h2>
        <p>Login to manage your bookings.</p>

        <?php if (!empty($_SESSION['errors'])): ?>
        <div class="alert alert-error">
            <?php foreach ($_SESSION['errors'] as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
        <?php unset($_SESSION['errors']); endif; ?>

        <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php foreach ($_SESSION['success'] as $msg): ?>
            <p><?= htmlspecialchars($msg) ?></p>
            <?php endforeach; ?>
        </div>
        <?php unset($_SESSION['success']); endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/login">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>

        </form>

        <div class="form-footer-link">
            Don't have an account? <a href="<?= BASE_URL ?>/register">Register here</a>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
