<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Review;
use Core\Middleware;

class AdminReviewController
{
    private Review $review;

    public function __construct()
    {
        Middleware::admin();

        $this->review = new Review();
    }

    public function index(): void
    {
        $reviews = $this->review->all();

        require __DIR__ . '/../Views/admin/reviews/index.php';
    }

    public function updateStatus(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $status = $_GET['status'] ?? '';

        $allowed = ['Pending', 'Approved', 'Hidden'];

        if ($id > 0 && in_array($status, $allowed, true)) {
            $this->review->updateStatus($id, $status);
        }

        header('Location: ' . BASE_URL . '/admin/reviews');
        exit;
    }
}
