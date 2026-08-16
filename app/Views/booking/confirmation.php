<?php $title = 'Booking Confirmation - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="form-page">
    <div class="form-card wide">

        <h2><i class="fa-solid fa-circle-check" style="color:var(--success);"></i> Booking Received</h2>
        <p>Reference: <strong><?= htmlspecialchars($booking['tx_ref']) ?></strong></p>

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

        <div style="display:flex; gap:24px; margin-bottom:24px; align-items:center;">
            <img src="<?= asset_image($booking['image_main']) ?>" alt="" style="width:140px; height:100px; object-fit:cover; border-radius:8px;">
            <div>
                <h3><?= htmlspecialchars($booking['room_name']) ?></h3>
                <p style="color:var(--text-muted); font-size:14px;">
                    <?= htmlspecialchars($booking['check_in']) ?> &rarr; <?= htmlspecialchars($booking['check_out']) ?>
                    (<?= $booking['nights'] ?> night<?= $booking['nights'] == 1 ? '' : 's' ?>)
                </p>
            </div>
        </div>

        <div class="price-summary">
            <div class="price-row"><span>Rate per night</span><span>$<?= number_format((float) $booking['price_per_night'], 2) ?></span></div>
            <div class="price-row"><span>Nights</span><span><?= $booking['nights'] ?></span></div>
            <div class="price-row total"><span>Total Amount</span><span>$<?= number_format((float) $booking['total_price'], 2) ?></span></div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
            <span>Booking Status: <span class="badge badge-<?= strtolower($booking['status']) ?>"><?= htmlspecialchars($booking['status']) ?></span></span>
            <span>Payment: <span class="badge badge-<?= strtolower($booking['payment_status']) ?>"><?= htmlspecialchars($booking['payment_status']) ?></span></span>
        </div>

        <?php if ($booking['payment_status'] === 'Unpaid'): ?>
        <a href="<?= BASE_URL ?>/payment/initiate?ref=<?= $booking['tx_ref'] ?>" class="btn btn-primary btn-block">
            <i class="fa-solid fa-lock"></i> Pay Now with Chapa
        </a>
        <p style="text-align:center; font-size:12px; color:var(--text-muted); margin-top:12px;">
            You'll be redirected to Chapa's secure payment page. A confirmation email will be sent once payment succeeds.
        </p>
        <?php else: ?>
        <div class="alert alert-success"><p>Payment complete. We look forward to welcoming you!</p></div>
        <?php endif; ?>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
