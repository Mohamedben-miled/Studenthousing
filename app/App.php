<?php

declare(strict_types=1);

namespace App;

use PDO;

class App
{
    private static array $container = [];

    public static function set(string $key, object|array $value): void
    {
        self::$container[$key] = $value;
    }

    public static function get(string $key): object|array
    {
        if (!isset(self::$container[$key])) {
            throw new \RuntimeException("Container key '{$key}' not found.");
        }
        return self::$container[$key];
    }

    public static function pdo(): PDO
    {
        return self::get('pdo');
    }
}
