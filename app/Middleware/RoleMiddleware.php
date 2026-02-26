<?php

declare(strict_types=1);

namespace App\Middleware;

class RoleMiddleware
{
    public static function handle(string $role): bool
    {
        $userRole = $_SESSION['user_role'] ?? null;
        if ($userRole !== $role) {
            header('Location: /dashboard');
            exit;
        }
        return true;
    }
}
