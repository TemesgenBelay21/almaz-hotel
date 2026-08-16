<?php $title = 'FAQ - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<section class="page-hero" style="background-image:url('https://images.pexels.com/photos/34940612/pexels-photo-34940612.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <div class="page-hero-content">
        <h1>Frequently Asked Questions</h1>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:800px;">

        <div class="faq-item">
            <h3>What time is check-in and check-out?</h3>
            <p>Check-in is from 2:00 PM, and check-out is by 12:00 PM (noon). Early check-in or late check-out can be requested and is subject to availability.</p>
        </div>

        <div class="faq-item">
            <h3>Can I book a room without creating an account?</h3>
            <p>Yes. You can complete a booking as a guest with just your name, email, and phone number. Creating an account simply lets you track and manage your bookings more easily.</p>
        </div>

        <div class="faq-item">
            <h3>What is your cancellation policy?</h3>
            <p>Bookings can be cancelled free of charge online up to <?= CANCELLATION_WINDOW_HOURS ?> hours before check-in. After that window, please contact us directly.</p>
        </div>

        <div class="faq-item">
            <h3>How do I pay for my booking?</h3>
            <p>We accept secure online payments through Chapa. After submitting your booking request, you'll be redirected to a secure payment page to complete your reservation.</p>
        </div>

        <div class="faq-item">
            <h3>Is breakfast included?</h3>
            <p>Breakfast availability depends on your room type. Deluxe Rooms and above include daily breakfast; please check the amenities list on each room's page.</p>
        </div>

        <div class="faq-item">
            <h3>Can I leave a review?</h3>
            <p>Yes! Once your stay is marked as completed (checked out), you'll be able to leave a rating and review from your dashboard.</p>
        </div>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
