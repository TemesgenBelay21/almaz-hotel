<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use Core\Auth;
use Core\Middleware;

class ProfileController
{
    private User $user;

    public function __construct()
    {
        Middleware::auth();

        $this->user = new User();
    }

    public function index(): void
    {
        $profile = $this->user->findById(Auth::id());

        require __DIR__ . '/../Views/profile/index.php';
    }

    public function update(): void
    {
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($firstName === '' || $lastName === '') {
            $_SESSION['errors'] = ['First and last name are required.'];
            header('Location: ' . BASE_URL . '/profile');
            exit;
        }

        $this->user->updateProfile(Auth::id(), [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $phone
        ]);

        $_SESSION['user']['name'] = $firstName;

        $_SESSION['success'] = ['Profile updated successfully.'];

        header('Location: ' . BASE_URL . '/profile');
        exit;
    }
}
