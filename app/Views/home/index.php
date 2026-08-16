<?php $title = 'Almaz Hotel - Ethiopian Hospitality, Modern Luxury'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<section class="hero" style="background-image:url('https://images.pexels.com/photos/17619969/pexels-photo-17619969.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <div class="container">
        <div class="hero-content">
            
            <h1>Where Ethiopian <em>Hospitality</em><br>Meets Modern Luxury</h1>
            <p>Experience refined comfort in the heart of Addis Ababa. From cozy standard rooms to our presidential suite, every stay is crafted around you.</p>
            <div class="hero-actions">
                <a href="<?= BASE_URL ?>/rooms" class="btn btn-primary">Explore Rooms</a>
                <a href="#booking-widget" class="btn btn-outline">Check Availability</a>
            </div>
        </div>
    </div>
</section>

<div class="container" id="booking-widget">
    <form class="search-widget" action="<?= BASE_URL ?>/rooms" method="GET">

        <div class="field">
            <label>Check-in</label>
            <input type="date" name="check_in" min="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="field">
            <label>Check-out</label>
            <input type="date" name="check_out" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
        </div>

        <div class="field">
            <label>Guests</label>
            <select name="guests">
                <option value="1">1 Guest</option>
                <option value="2" selected>2 Guests</option>
                <option value="3">3 Guests</option>
                <option value="4">4+ Guests</option>
            </select>
        </div>

        <div class="field">
            <label>Room Type</label>
            <select name="room_type">
                <option value="">Any Type</option>
                <?php foreach ($roomTypes as $rt): ?>
                <option value="<?= $rt['id'] ?>"><?= htmlspecialchars($rt['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary" style="height:48px;">
            <i class="fa-solid fa-magnifying-glass"></i> Search
        </button>

    </form>
</div>

<section class="section">
    <div class="container">

        <div class="features-grid">

            <div class="feature-box">
                <div class="feature-icon"><i class="fa-solid fa-bed"></i></div>
                <h4>Comfortable Stays</h4>
                <p style="color:var(--text-muted); font-size:14px; margin-top:8px;">Premium bedding and elegant interiors in every room.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon"><i class="fa-solid fa-wifi"></i></div>
                <h4>Free High-Speed WiFi</h4>
                <p style="color:var(--text-muted); font-size:14px; margin-top:8px;">Stay connected throughout your entire stay, at no cost.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon"><i class="fa-solid fa-utensils"></i></div>
                <h4>Fine Dining</h4>
                <p style="color:var(--text-muted); font-size:14px; margin-top:8px;">Traditional Ethiopian and international cuisine on-site.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon"><i class="fa-solid fa-concierge-bell"></i></div>
                <h4>24/7 Concierge</h4>
                <p style="color:var(--text-muted); font-size:14px; margin-top:8px;">Our team is on hand around the clock for anything you need.</p>
            </div>

        </div>

    </div>
</section>

<section class="section" style="background:#fff;">
    <div class="container">

        <div class="text-center">
            <span class="section-tag">Our Rooms</span>
            <h2 class="section-title">Featured Accommodations</h2>
            <p class="section-subtitle" style="margin-left:auto; margin-right:auto;">Handpicked rooms and suites designed for every kind of traveler.</p>
        </div>

        <div class="room-grid">
            <?php foreach ($featuredRooms as $room): ?>
            <div class="room-card">
                <div class="room-card-image">
                    <img src="<?= asset_image($room['image_main']) ?>" alt="<?= htmlspecialchars($room['name']) ?>">
                    <div class="room-card-price"><span>$<?= number_format((float) $room['price_per_night'], 0) ?></span> / night</div>
                </div>
                <div class="room-card-body">
                    <h3><?= htmlspecialchars($room['name']) ?></h3>
                    <p><?= htmlspecialchars(substr($room['description'], 0, 90)) ?>...</p>
                    <div class="room-meta">
                        <span><i class="fa-solid fa-user-group"></i> <?= $room['capacity'] ?> Guests</span>
                        <span><i class="fa-solid fa-vector-square"></i> <?= $room['size_sqm'] ?> m&sup2;</span>
                    </div>
                    <a href="<?= BASE_URL ?>/rooms/show?slug=<?= $room['slug'] ?>" class="btn btn-outline-dark btn-block">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center" style="margin-top:50px;">
            <a href="<?= BASE_URL ?>/rooms" class="btn btn-primary">View All Rooms</a>
        </div>

    </div>
</section>

<section class="section">
    <div class="container">
        <div class="split-section">

            <img src="https://images.pexels.com/photos/10902408/pexels-photo-10902408.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Almaz Hotel entrance">

            <div>
                <span class="section-tag">About Almaz Hotel</span>
                <h2 class="section-title">A Legacy of Warmth and Refined Comfort</h2>
                <p style="color:var(--text-muted); margin-bottom:24px;">
                    For over a decade, Almaz Hotel has welcomed travelers from around the world with the
                    warmth of Ethiopian hospitality and the comfort of modern luxury. Every detail, from
                    our handpicked furnishings to our attentive staff, is designed around one goal: making
                    you feel truly at home.
                </p>
                <a href="<?= BASE_URL ?>/about" class="btn btn-outline-dark">Learn More About Us</a>
            </div>

        </div>
    </div>
</section>

<?php if (!empty($testimonials)): ?>
<section class="section" style="background:#fff;">
    <div class="container">

        <div class="text-center">
            <span class="section-tag">Guest Reviews</span>
            <h2 class="section-title">What Our Guests Say</h2>
        </div>

        <div class="room-grid">
            <?php foreach ($testimonials as $t): ?>
            <div class="testimonial-card">
                <div class="stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <i class="fa-solid fa-star" style="<?= $i < (int) $t['rating'] ? '' : 'color:#e0dccf;' ?>"></i>
                    <?php endfor; ?>
                </div>
                <p style="color:var(--text-muted); font-size:14px;">"<?= htmlspecialchars($t['comment']) ?>"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar"><?= strtoupper(substr($t['first_name'], 0, 1)) ?></div>
                    <div>
                        <strong><?= htmlspecialchars($t['first_name'] . ' ' . $t['last_name']) ?></strong><br>
                        <span style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($t['room_name']) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<section class="section" style="background:var(--charcoal); text-align:center;">
    <div class="container">
        <h2 class="section-title" style="color:#fff;">Ready for an Unforgettable Stay?</h2>
        <p style="color:#cfcabf; margin-bottom:34px;">Book directly with us for the best rates, guaranteed.</p>
        <a href="<?= BASE_URL ?>/rooms" class="btn btn-primary">Book Your Room Now</a>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
