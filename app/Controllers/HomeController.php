<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RoomType;
use App\Models\Review;

class HomeController
{
    public function index(): void
    {
        $roomTypeModel = new RoomType();
        $reviewModel = new Review();

        $roomTypes = $roomTypeModel->all();

        // Homepage only teases 3 featured room types, not the full list
        $featuredRooms = array_slice($roomTypes, 0, 3);

        $testimonials = $reviewModel->recentApproved(3);

        require __DIR__ . '/../Views/home/index.php';
    }

    public function about(): void
    {
        require __DIR__ . '/../Views/about/index.php';
    }

    public function faq(): void
    {
        require __DIR__ . '/../Views/faq/index.php';
    }
}
