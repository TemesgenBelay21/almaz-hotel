<?php

declare(strict_types=1);

namespace Core;

class Middleware
{
    public static function guest(): void
    {
        if (Auth::check()) {

            header('Location: ' . BASE_URL . '/dashboard');
            exit;

        }
    }

    public static function auth(): void
    {
        if (!Auth::check()) {

            header('Location: ' . BASE_URL . '/login');
            exit;

        }
    }

    public static function admin(): void
    {
        self::auth();

        if (!Auth::isAdmin()) {

            http_response_code(403);

            die('403 - Access Denied');

        }
    }
}
