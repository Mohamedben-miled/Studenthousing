<?php

declare(strict_types=1);

namespace App\Middleware;

class AuthMiddleware
{
    public static function handle(): bool
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        return true;
    }
}
