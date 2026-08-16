<?php

use Core\Auth;

$title = 'My Bookings - Almaz Hotel';
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dash-layout">

    <aside class="dash-sidebar">
        <a href="<?= BASE_URL ?>/dashboard" class="active"><i class="fa-solid fa-calendar-check"></i> My Bookings</a>
        <a href="<?= BASE_URL ?>/profile"><i class="fa-solid fa-user"></i> Profile</a>
        <a href="<?= BASE_URL ?>/rooms"><i class="fa-solid fa-bed"></i> Book a Room</a>
        <a href="<?= BASE_URL ?>/logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>

    <main class="dash-main">

        <?php if (!empty($_SESSION['just_registered'])): ?>
        <h1 style="margin-bottom:26px;">Welcome, <?= htmlspecialchars(Auth::user()['name']) ?>!</h1>
        <?php unset($_SESSION['just_registered']); ?>
        <?php else: ?>
        <h1 style="margin-bottom:26px;">Welcome back, <?= htmlspecialchars(Auth::user()['name']) ?></h1>
        <?php endif; ?>

        <?php if (!empty($_SESSION['errors'])): ?>
        <div class="alert alert-error">
            <?php foreach ($_SESSION['errors'] as $error): ?><p><?= htmlspecialchars($error) ?></p><?php endforeach; ?>
        </div>
        <?php unset($_SESSION['errors']); endif; ?>

        <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php foreach ($_SESSION['success'] as $msg): ?><p><?= htmlspecialchars($msg) ?></p><?php endforeach; ?>
        </div>
        <?php unset($_SESSION['success']); endif; ?>

        <?php if (empty($bookings)): ?>
        <p style="color:var(--text-muted);">You haven't made any bookings yet. <a href="<?= BASE_URL ?>/rooms" style="color:var(--gold-dark); font-weight:600;">Browse rooms</a></p>
        <?php else: ?>

            <?php foreach ($bookings as $b): ?>
            <div class="booking-card">
                <img src="<?= asset_image($b['image_main']) ?>" alt="">
                <div>
                    <h3 style="font-size:18px;"><?= htmlspecialchars($b['room_name']) ?></h3>
                    <p style="color:var(--text-muted); font-size:14px;">
                        <?= htmlspecialchars($b['check_in']) ?> &rarr; <?= htmlspecialchars($b['check_out']) ?>
                        &middot; <?= $b['nights'] ?> night<?= $b['nights'] == 1 ? '' : 's' ?>
                        &middot; $<?= number_format((float) $b['total_price'], 2) ?>
                    </p>
                    <div style="margin-top:8px; display:flex; gap:8px;">
                        <span class="badge badge-<?= strtolower($b['status']) ?>"><?= htmlspecialchars($b['status']) ?></span>
                        <span class="badge badge-<?= strtolower($b['payment_status']) ?>"><?= htmlspecialchars($b['payment_status']) ?></span>
                    </div>
                </div>
                <div style="display:flex; flex-direction:column; gap:8px;">
                    <?php if ($b['payment_status'] === 'Unpaid' && $b['status'] !== 'Cancelled'): ?>
                    <a href="<?= BASE_URL ?>/payment/initiate?ref=<?= $b['tx_ref'] ?>" class="btn btn-primary btn-sm">Pay Now</a>
                    <?php endif; ?>

                    <?php if ($b['status'] === 'CheckedOut'): ?>
                    <a href="<?= BASE_URL ?>/review/create?booking_id=<?= $b['id'] ?>" class="btn btn-outline-dark btn-sm">Leave Review</a>
                    <?php endif; ?>

                    <?php if (!in_array($b['status'], ['Cancelled', 'CheckedIn', 'CheckedOut'], true)): ?>
                    <form method="POST" action="<?= BASE_URL ?>/dashboard/cancel" onsubmit="return confirm('Cancel this booking?');">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </main>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>