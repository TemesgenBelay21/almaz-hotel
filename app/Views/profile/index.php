<?php $title = 'My Profile - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="dash-layout">

    <aside class="dash-sidebar">
        <a href="<?= BASE_URL ?>/dashboard"><i class="fa-solid fa-calendar-check"></i> My Bookings</a>
        <a href="<?= BASE_URL ?>/profile" class="active"><i class="fa-solid fa-user"></i> Profile</a>
        <a href="<?= BASE_URL ?>/rooms"><i class="fa-solid fa-bed"></i> Book a Room</a>
        <a href="<?= BASE_URL ?>/logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>

    <main class="dash-main">

        <h1 style="margin-bottom:26px;">My Profile</h1>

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

        <div class="form-card" style="max-width:520px;">

            <form method="POST" action="<?= BASE_URL ?>/profile/update">

                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars($profile['first_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars($profile['last_name']) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" value="<?= htmlspecialchars($profile['email']) ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Save Changes</button>

            </form>

        </div>

    </main>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
