<?php $title = 'Leave a Review - Almaz Hotel'; require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="form-page">
    <div class="form-card">

        <h2>Rate Your Stay</h2>
        <p><?= htmlspecialchars($booking['room_name'] ?? $booking['room_type_id']) ?></p>

        <form method="POST" action="<?= BASE_URL ?>/review/store">

            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">

            <div class="form-group">
                <label>Your Rating</label>
                <select name="rating" required>
                    <option value="5">&starf;&starf;&starf;&starf;&starf; Excellent</option>
                    <option value="4">&starf;&starf;&starf;&starf; Very Good</option>
                    <option value="3">&starf;&starf;&starf; Good</option>
                    <option value="2">&starf;&starf; Fair</option>
                    <option value="1">&starf; Poor</option>
                </select>
            </div>

            <div class="form-group">
                <label>Your Review</label>
                <textarea name="comment" placeholder="Tell us about your stay..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Submit Review</button>

        </form>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
