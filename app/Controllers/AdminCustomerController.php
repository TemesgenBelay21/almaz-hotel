<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Models\Booking;
use Core\Middleware;

class AdminCustomerController
{
    private User $user;
    private Booking $booking;

    public function __construct()
    {
        Middleware::admin();

        $this->user = new User();
        $this->booking = new Booking();
    }

    public function index(): void
    {
        $customers = $this->user->getAll();

        require __DIR__ . '/../Views/admin/customers/index.php';
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $customer = $this->user->findById($id);

        if (!$customer) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        $bookings = $this->booking->byUser($id);

        require __DIR__ . '/../Views/admin/customers/show.php';
    }
}
