<?php

declare(strict_types=1);

namespace Core;

class Auth
{
    public static function login(array $user): void
    {
        $_SESSION['user'] = [

            'id'    => $user['id'],

            'name'  => $user['first_name'],

            'email' => $user['email'],

            'role'  => $user['role']

        ];
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return self::check() && $_SESSION['user']['role'] === 'admin';
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(

                session_name(),

                '',

                time() - 3600,

                $params['path'],

                $params['domain'],

                $params['secure'],

                $params['httponly']

            );
        }

        session_destroy();
    }
}
