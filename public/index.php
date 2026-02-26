<?php

declare(strict_types=1);

use App\App;

$bootstrap = require dirname(__DIR__) . '/bootstrap.php';
App::set('pdo', $bootstrap['pdo']);
App::set('config', $bootstrap['config']);

$router = require dirname(__DIR__) . '/routes/web.php';

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
