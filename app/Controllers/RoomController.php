<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RoomType;
use App\Models\Booking;
use App\Models\Review;

class RoomController
{
    private RoomType $roomType;
    private Booking $booking;

    public function __construct()
    {
        $this->roomType = new RoomType();
        $this->booking = new Booking();
    }

    public function index(): void
    {
        $rooms = $this->roomType->all();

        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';
        $guests = (int) ($_GET['guests'] ?? 0);
        $minPrice = $_GET['min_price'] ?? '';
        $maxPrice = $_GET['max_price'] ?? '';

        // Filter in PHP rather than SQL here, since the room list is small
        // and we also need the availability check (which itself needs a
        // separate query per room) - keeping this readable beats
        // squeezing everything into one giant SQL statement.
        if ($guests > 0) {
            $rooms = array_filter($rooms, fn($r) => (int) $r['capacity'] >= $guests);
        }

        if ($minPrice !== '') {
            $rooms = array_filter($rooms, fn($r) => (float) $r['price_per_night'] >= (float) $minPrice);
        }

        if ($maxPrice !== '') {
            $rooms = array_filter($rooms, fn($r) => (float) $r['price_per_night'] <= (float) $maxPrice);
        }

        // If dates were given, attach a live availability count to each room
        if ($checkIn !== '' && $checkOut !== '') {
            foreach ($rooms as &$room) {
                $room['available'] = $this->booking->availableRooms(
                    (int) $room['id'],
                    $checkIn,
                    $checkOut
                );
            }
            unset($room);
        }

        require __DIR__ . '/../Views/rooms/index.php';
    }

    public function show(): void
    {
        $slug = $_GET['slug'] ?? '';

        $room = $this->roomType->findBySlug($slug);

        if (!$room) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        $gallery = $this->roomType->images((int) $room['id']);

        $reviewModel = new Review();
        $reviews = $reviewModel->approvedForRoomType((int) $room['id']);
        $averageRating = $reviewModel->averageRating((int) $room['id']);

        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';
        $availability = null;

        if ($checkIn !== '' && $checkOut !== '') {
            $availability = $this->booking->availableRooms((int) $room['id'], $checkIn, $checkOut);
        }

        require __DIR__ . '/../Views/rooms/show.php';
    }
}
