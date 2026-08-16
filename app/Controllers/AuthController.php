<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use Core\Auth;
use Core\Middleware;
use Core\Mailer;

class AuthController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function showLogin(): void
    {
        Middleware::guest();

        require __DIR__ . '/../Views/auth/login.php';
    }

    public function showRegister(): void
    {
        Middleware::guest();

        require __DIR__ . '/../Views/auth/register.php';
    }

    public function register(): void
    {
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $errors = [];

        if ($firstName === '' || $lastName === '') {
            $errors[] = 'Please enter your full name.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if ($this->user->findByEmail($email)) {
            $errors[] = 'An account with that email already exists.';
        }

        if (!empty($errors)) {

            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;

            header('Location: ' . BASE_URL . '/register');
            exit;
        }

        $created = $this->user->create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        if ($created) {

            Mailer::send(
                $email,
                $firstName,
                'Welcome to Almaz Hotel',
                "<h2>Welcome, {$firstName}!</h2>
                 <p>Your Almaz Hotel account has been created successfully.
                 You can now book a room, manage your reservations,
                 and leave reviews after your stay.</p>"
            );

            $newUser = $this->user->findByEmail($email);

            Auth::login($newUser);

            $_SESSION['just_registered'] = true;

            $_SESSION['success'] = ['Welcome to Almaz Hotel! Your account is ready.'];

            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        $_SESSION['errors'] = ['Something went wrong. Please try again.'];

        header('Location: ' . BASE_URL . '/register');
        exit;
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {

            $_SESSION['errors'] = ['Invalid email or password.'];

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        Auth::login($user);

        Mailer::send(
            $user['email'],
            $user['first_name'],
            'New Login to Your Almaz Hotel Account',
            "<h2>Hi {$user['first_name']},</h2>
             <p>We noticed a new login to your Almaz Hotel account on "
             . date('F j, Y \a\t g:i A') . ".</p>
             <p>If this wasn't you, please contact us immediately.</p>"
        );

        if ($user['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/admin');
        } else {
            header('Location: ' . BASE_URL . '/dashboard');
        }

        exit;
    }

    public function logout(): void
    {
        Auth::logout();

        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}