<?php $title = 'Gallery - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<section class="page-hero" style="background-image:url('https://images.pexels.com/photos/34672504/pexels-photo-34672504.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <div class="page-hero-content">
        <h1>Photo Gallery</h1>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="gallery-grid">
            <?php foreach ($images as $img): ?>
            <div class="gallery-item">
                <img src="<?= asset_image($img['src']) ?>" alt="<?= htmlspecialchars($img['caption']) ?>">
                <div class="gallery-caption"><?= htmlspecialchars($img['caption']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
