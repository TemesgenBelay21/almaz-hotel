<?php $title = 'Contact Us - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<section class="page-hero" style="background-image:url('https://images.pexels.com/photos/34645081/pexels-photo-34645081.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <div class="page-hero-content">
        <h1>Contact Us</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="split-section" style="align-items:start;">

            <div>
                <span class="section-tag">Get In Touch</span>
                <h2 class="section-title">We'd Love to Hear From You</h2>
                <p style="color:var(--text-muted); margin-bottom:34px;">Whether you have a question about your booking or just want to say hello, our team is here to help.</p>

                <div style="margin-bottom:22px;"><i class="fa-solid fa-location-dot" style="color:var(--gold-dark); width:24px;"></i> Bole Road, Addis Ababa, Ethiopia</div>
                <div style="margin-bottom:22px;"><i class="fa-solid fa-phone" style="color:var(--gold-dark); width:24px;"></i> +251 900 000 000</div>
                <div style="margin-bottom:22px;"><i class="fa-solid fa-envelope" style="color:var(--gold-dark); width:24px;"></i> info@almazhotel.com</div>
                <div><i class="fa-solid fa-clock" style="color:var(--gold-dark); width:24px;"></i> Reception open 24/7</div>
            </div>

            <div class="form-card" style="max-width:100%;">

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

                <form method="POST" action="<?= BASE_URL ?>/contact/store">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject">
                    </div>

                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>

                </form>

            </div>

        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
