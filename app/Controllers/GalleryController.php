<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RoomType;

class GalleryController
{
    public function index(): void
    {
        $roomTypeModel = new RoomType();

        $roomTypes = $roomTypeModel->all();

        $images = [];

        foreach ($roomTypes as $room) {
            $images[] = [
                'src' => $room['image_main'],
                'caption' => $room['name']
            ];

            foreach ($roomTypeModel->images((int) $room['id']) as $extra) {
                $images[] = [
                    'src' => $extra['image_path'],
                    'caption' => $room['name']
                ];
            }
        }

        require __DIR__ . '/../Views/gallery/index.php';
    }
}
