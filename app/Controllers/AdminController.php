<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Booking;
use App\Models\RoomType;
use App\Models\User;
use Core\Middleware;

class AdminController
{
    public function index(): void
    {
        Middleware::admin();

        $bookingModel = new Booking();
        $userModel = new User();
        $roomTypeModel = new RoomType();

        $todayCheckins = $bookingModel->countTodayCheckins();
        $todayCheckouts = $bookingModel->countTodayCheckouts();

        $occupied = $bookingModel->currentlyOccupiedRooms();
        $totalRooms = $bookingModel->totalRoomsAvailableInHotel();
        $occupancyRate = $totalRooms > 0 ? round(($occupied / $totalRooms) * 100) : 0;

        $revenueThisMonth = $bookingModel->revenueThisMonth();

        $totalBookings = $bookingModel->countAll();
        $totalCustomers = $userModel->countAll();
        $totalRoomTypes = count($roomTypeModel->allForAdmin());

        require __DIR__ . '/../Views/admin/dashboard.php';
    }
}
