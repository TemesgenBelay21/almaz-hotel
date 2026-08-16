<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Booking;
use Core\Middleware;

class AdminBookingController
{
    private Booking $booking;

    public function __construct()
    {
        Middleware::admin();

        $this->booking = new Booking();
    }

    public function index(): void
    {
        $bookings = $this->booking->all();

        $statusFilter = $_GET['status'] ?? '';

        if ($statusFilter !== '') {
            $bookings = array_filter($bookings, fn($b) => $b['status'] === $statusFilter);
        }

        require __DIR__ . '/../Views/admin/bookings/index.php';
    }

    public function updateStatus(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $status = $_GET['status'] ?? '';

        $allowed = ['Pending', 'Confirmed', 'CheckedIn', 'CheckedOut', 'Cancelled'];

        if ($id > 0 && in_array($status, $allowed, true)) {
            $this->booking->updateStatus($id, $status);
        }

        header('Location: ' . BASE_URL . '/admin/bookings');
        exit;
    }

    public function calendar(): void
    {
        $month = $_GET['month'] ?? date('Y-m');

        $from = $month . '-01';
        $to = date('Y-m-d', strtotime($from . ' +1 month'));

        $bookings = $this->booking->calendarBetween($from, $to);

        require __DIR__ . '/../Views/admin/bookings/calendar.php';
    }
}
