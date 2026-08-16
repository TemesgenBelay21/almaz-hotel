<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Booking;
use Core\Middleware;

class AdminReportController
{
    private Booking $booking;

    public function __construct()
    {
        Middleware::admin();

        $this->booking = new Booking();
    }

    public function index(): void
    {
        $revenueByMonth = $this->booking->revenueByMonth();
        $mostBooked = $this->booking->mostBookedRoomType();

        $occupied = $this->booking->currentlyOccupiedRooms();
        $totalRooms = $this->booking->totalRoomsAvailableInHotel();
        $occupancyRate = $totalRooms > 0 ? round(($occupied / $totalRooms) * 100) : 0;

        require __DIR__ . '/../Views/admin/reports/index.php';
    }
}
