<?php

declare(strict_types=1);

namespace App\Helpers;

function view(string $name, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    $path = dirname(__DIR__, 2) . '/views/' . str_replace('.', '/', $name) . '.php';
    if (file_exists($path)) {
        include $path;
    }
    return ob_get_clean();
}

function layout(string $name, array $data = [], ?string $content = null): void
{
    if ($content !== null) {
        $data['__content__'] = $content;
    }
    extract($data, EXTR_SKIP);
    $path = dirname(__DIR__, 2) . '/views/layouts/' . $name . '.php';
    if (file_exists($path)) {
        include $path;
    }
}

function e(?string $s): string
{
    return $s === null ? '' : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function url(string $path): string
{
    return $path;
}

function auth_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id' => (int) $_SESSION['user_id'],
        'email' => $_SESSION['user_email'] ?? '',
        'role' => $_SESSION['user_role'] ?? '',
    ];
}

function csrf_field(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($_SESSION['_csrf']) . '">';
}
