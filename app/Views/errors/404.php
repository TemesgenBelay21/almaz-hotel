<?php $title = 'Page Not Found - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="form-page" style="padding-top:120px;">
    <div class="form-card text-center">
        <h2 style="font-size:80px; color:var(--gold);">404</h2>
        <p style="margin-bottom:30px;">The page you're looking for doesn't exist or may have been moved.</p>
        <a href="<?= BASE_URL ?>/" class="btn btn-primary btn-block">Back to Home</a>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
