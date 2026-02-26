<?php

declare(strict_types=1);

namespace App\Middleware;

class GuestMiddleware
{
    public static function handle(): bool
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }
        return true;
    }
}
