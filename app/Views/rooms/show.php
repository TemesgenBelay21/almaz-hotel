<?php $title = htmlspecialchars($room['name']) . ' - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<section class="page-hero" style="background-image:url('<?= asset_image($room['image_main']) ?>'); height:420px;">
    <div class="page-hero-content">
        <h1><?= htmlspecialchars($room['name']) ?></h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="split-section" style="align-items:start;">

            <div>
                <?php if (!empty($gallery)): ?>
                <div class="gallery-grid" style="columns:2; margin-bottom:30px;">
                    <div class="gallery-item"><img src="<?= asset_image($room['image_main']) ?>" alt=""></div>
                    <?php foreach ($gallery as $img): ?>
                    <div class="gallery-item"><img src="<?= asset_image($img['image_path']) ?>" alt=""></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <h3 style="margin-bottom:14px;">About This Room</h3>
                <p style="color:var(--text-muted); margin-bottom:24px;"><?= nl2br(htmlspecialchars($room['description'])) ?></p>

                <h3 style="margin-bottom:14px;">Amenities</h3>
                <div class="amenities-row" style="margin-bottom:40px;">
                    <?php foreach (explode(',', $room['amenities']) as $amenity): ?>
                    <span class="amenity-pill"><i class="fa-solid fa-check" style="color:var(--gold-dark); margin-right:6px;"></i><?= htmlspecialchars(trim($amenity)) ?></span>
                    <?php endforeach; ?>
                </div>

                <h3 style="margin-bottom:14px;">Guest Reviews <?php if ($averageRating > 0): ?><span style="color:var(--gold); font-size:16px;">(<?= $averageRating ?> / 5)</span><?php endif; ?></h3>

                <?php if (empty($reviews)): ?>
                <p style="color:var(--text-muted);">No reviews yet for this room.</p>
                <?php else: ?>
                    <?php foreach ($reviews as $r): ?>
                    <div class="testimonial-card" style="margin-bottom:16px;">
                        <div class="stars">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <i class="fa-solid fa-star" style="<?= $i < (int) $r['rating'] ? '' : 'color:#e0dccf;' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p style="color:var(--text-muted); font-size:14px;"><?= htmlspecialchars($r['comment']) ?></p>
                        <strong style="font-size:13px;"><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></strong>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div>
                <div class="form-card" style="max-width:100%; position:sticky; top:110px;">

                    <div style="text-align:center; margin-bottom:20px;">
                        <span style="font-size:30px; font-family:'Playfair Display',serif; color:var(--charcoal);">$<?= number_format((float) $room['price_per_night'], 0) ?></span>
                        <span style="color:var(--text-muted);"> / night</span>
                    </div>

                    <?php if ($availability !== null): ?>
                        <?php if ($availability > 0): ?>
                        <div class="alert alert-success"><p><?= $availability ?> room(s) available for your selected dates.</p></div>
                        <?php else: ?>
                        <div class="alert alert-error"><p>Fully booked for those dates. Try different dates below.</p></div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form method="GET" action="<?= BASE_URL ?>/rooms/show" style="margin-bottom:16px;">
                        <input type="hidden" name="slug" value="<?= $room['slug'] ?>">

                        <div class="form-group">
                            <label>Check-in</label>
                            <input type="date" name="check_in" value="<?= htmlspecialchars($_GET['check_in'] ?? '') ?>" min="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="form-group">
                            <label>Check-out</label>
                            <input type="date" name="check_out" value="<?= htmlspecialchars($_GET['check_out'] ?? '') ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>

                        <button type="submit" class="btn btn-outline-dark btn-block">Check Availability</button>
                    </form>

                    <a href="<?= BASE_URL ?>/booking/create?room_type_id=<?= $room['id'] ?>&check_in=<?= urlencode($_GET['check_in'] ?? '') ?>&check_out=<?= urlencode($_GET['check_out'] ?? '') ?>"
                       class="btn btn-primary btn-block">Book This Room</a>

                </div>
            </div>

        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
