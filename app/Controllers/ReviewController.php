<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Core\Auth;
use Core\Middleware;

class ReviewController
{
    private Booking $booking;
    private Review $review;

    public function __construct()
    {
        Middleware::auth();

        $this->booking = new Booking();
        $this->review = new Review();
    }

    public function create(): void
    {
        $bookingId = (int) ($_GET['booking_id'] ?? 0);

        $booking = $this->booking->findByIdForUser($bookingId, Auth::id());

        if (!$booking || $booking['status'] !== 'CheckedOut') {
            $_SESSION['errors'] = ['You can only review a stay after it has been completed.'];
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        if ($this->review->existsForBooking($bookingId)) {
            $_SESSION['errors'] = ['You have already reviewed this stay.'];
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        require __DIR__ . '/../Views/reviews/create.php';
    }

    public function store(): void
    {
        $bookingId = (int) ($_POST['booking_id'] ?? 0);
        $rating = (int) ($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        $booking = $this->booking->findByIdForUser($bookingId, Auth::id());

        if (!$booking || $booking['status'] !== 'CheckedOut' || $this->review->existsForBooking($bookingId)) {
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        $rating = max(1, min(5, $rating));

        $this->review->create([
            'user_id' => Auth::id(),
            'booking_id' => $bookingId,
            'room_type_id' => $booking['room_type_id'],
            'rating' => $rating,
            'comment' => $comment
        ]);

        $_SESSION['success'] = ['Thank you for your review! It will appear once approved.'];

        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }
}
