<?php $title = 'Rooms & Suites - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<section class="page-hero" style="background-image:url('https://images.pexels.com/photos/34645131/pexels-photo-34645131.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <div class="page-hero-content">
        <h1>Rooms &amp; Suites</h1>
    </div>
</section>

<div class="container" style="margin-top:-40px; position:relative; z-index:5;">
    <form class="search-widget" method="GET" action="<?= BASE_URL ?>/rooms">

        <div class="field">
            <label>Check-in</label>
            <input type="date" name="check_in" value="<?= htmlspecialchars($_GET['check_in'] ?? '') ?>" min="<?= date('Y-m-d') ?>">
        </div>

        <div class="field">
            <label>Check-out</label>
            <input type="date" name="check_out" value="<?= htmlspecialchars($_GET['check_out'] ?? '') ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
        </div>

        <div class="field">
            <label>Guests</label>
            <input type="number" name="guests" min="1" value="<?= htmlspecialchars($_GET['guests'] ?? '') ?>" placeholder="Any">
        </div>

        <div class="field">
            <label>Max Price / Night</label>
            <input type="number" name="max_price" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>" placeholder="Any">
        </div>

        <button type="submit" class="btn btn-primary" style="height:48px;">Filter</button>

    </form>
</div>

<section class="section">
    <div class="container">

        <?php if (empty($rooms)): ?>
            <p class="text-center" style="color:var(--text-muted);">No rooms match your search. Try adjusting your filters.</p>
        <?php else: ?>

        <div class="room-grid">
            <?php foreach ($rooms as $room): ?>
            <div class="room-card">
                <div class="room-card-image">
                    <img src="<?= asset_image($room['image_main']) ?>" alt="<?= htmlspecialchars($room['name']) ?>">
                    <div class="room-card-price"><span>$<?= number_format((float) $room['price_per_night'], 0) ?></span> / night</div>
                </div>
                <div class="room-card-body">
                    <?php if (isset($room['available'])): ?>
                        <?php if ($room['available'] > 0): ?>
                        <span class="availability-badge available"><?= $room['available'] ?> room<?= $room['available'] == 1 ? '' : 's' ?> available</span>
                        <?php else: ?>
                        <span class="availability-badge full">Fully booked for these dates</span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($room['name']) ?></h3>
                    <p><?= htmlspecialchars(substr($room['description'], 0, 90)) ?>...</p>
                    <div class="room-meta">
                        <span><i class="fa-solid fa-user-group"></i> <?= $room['capacity'] ?> Guests</span>
                        <span><i class="fa-solid fa-vector-square"></i> <?= $room['size_sqm'] ?> m&sup2;</span>
                    </div>
                    <a href="<?= BASE_URL ?>/rooms/show?slug=<?= $room['slug'] ?><?= isset($_GET['check_in']) ? '&check_in=' . urlencode($_GET['check_in']) . '&check_out=' . urlencode($_GET['check_out'] ?? '') : '' ?>" class="btn btn-outline-dark btn-block">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
