<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Booking;
use Core\Auth;
use Core\Middleware;

class DashboardController
{
    private Booking $booking;

    public function __construct()
    {
        Middleware::auth();

        $this->booking = new Booking();
    }

    public function index(): void
    {
        $bookings = $this->booking->byUser(Auth::id());

        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function cancel(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        $booking = $this->booking->findByIdForUser($id, Auth::id());

        if ($booking) {

            $hoursUntilCheckIn = (strtotime($booking['check_in']) - time()) / 3600;

            if ($hoursUntilCheckIn >= CANCELLATION_WINDOW_HOURS && $booking['status'] !== 'CheckedIn'
                && $booking['status'] !== 'CheckedOut') {

                $this->booking->cancel($id);

                $_SESSION['success'] = ['Your booking has been cancelled.'];

            } else {

                $_SESSION['errors'] = ['This booking can no longer be cancelled online. Please contact us directly.'];
            }
        }

        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }
}
