<?php

use Core\Auth;

$title = 'Book ' . htmlspecialchars($room['name']) . ' - Almaz Hotel';
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="form-page">
    <div class="form-card wide">

        <h2>Reserve Your Stay</h2>
        <p><?= htmlspecialchars($room['name']) ?> &mdash; $<?= number_format((float) $room['price_per_night'], 2) ?> / night</p>

        <?php if (!empty($_SESSION['errors'])): ?>
        <div class="alert alert-error">
            <?php foreach ($_SESSION['errors'] as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
        <?php unset($_SESSION['errors']); endif; ?>

        <?php if (!Auth::check()): ?>
        <div class="alert" style="background:#fdf3dc; color:#a17408;">
            <p>Booking as a guest. Already have an account? <a href="<?= BASE_URL ?>/login" style="font-weight:700;">Log in</a> to track this booking from your dashboard.</p>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/booking/store">

            <input type="hidden" name="room_type_id" value="<?= $room['id'] ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Check-in</label>
                    <input type="date" name="check_in" value="<?= htmlspecialchars($checkIn) ?>" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Check-out</label>
                    <input type="date" name="check_out" value="<?= htmlspecialchars($checkOut) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Number of Guests</label>
                <input type="number" name="guests" min="1" max="<?= $room['capacity'] ?>" value="<?= htmlspecialchars((string) $guests) ?>" required>
            </div>

            <?php if (!Auth::check()): ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="guest_name" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="guest_email" required>
                </div>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="guest_phone" required>
            </div>
            <?php else: ?>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="guest_phone" required>
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label>Special Requests (optional)</label>
                <textarea name="special_requests" placeholder="Early check-in, extra bed, airport pickup, etc."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Continue to Confirmation</button>

        </form>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
