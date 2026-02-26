<?php

declare(strict_types=1);

use App\Router;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\ListingController;
use App\Controllers\SearchController;
use App\Controllers\DashboardController;
use App\Controllers\ApplicationController;
use App\Controllers\ColocationController;
use App\Controllers\FavoriteController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\RoleMiddleware;

$router = new Router();

$router->get('/', [HomeController::class, 'index'], 'home');
$router->get('/search', [SearchController::class, 'index'], 'search');
$router->get('/listings/{id}', [ListingController::class, 'show'], 'listing.show');

$router->get('/login', [AuthController::class, 'loginForm'], 'auth.login');
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm'], 'auth.register');
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout'], 'auth.logout');

$router->get('/dashboard', [DashboardController::class, 'index'], 'dashboard')->middleware(AuthMiddleware::class);
$router->get('/dashboard/listings', [DashboardController::class, 'listings'], 'dashboard.listings')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':owner');
$router->get('/dashboard/applications', [DashboardController::class, 'applications'], 'dashboard.applications')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':owner');
$router->get('/dashboard/profile', [DashboardController::class, 'profile'], 'dashboard.profile')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':student');
$router->get('/dashboard/my-applications', [DashboardController::class, 'myApplications'], 'dashboard.my-applications')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':student');
$router->get('/dashboard/colocation', [DashboardController::class, 'colocation'], 'dashboard.colocation')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':student');

$router->post('/listings/{id}/apply', [ApplicationController::class, 'store'], 'application.store')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':student');
$router->post('/applications/{id}/accept', [ApplicationController::class, 'accept'], 'application.accept')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':owner');
$router->post('/applications/{id}/reject', [ApplicationController::class, 'reject'], 'application.reject')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':owner');

$router->post('/listings/{id}/favorite', [FavoriteController::class, 'toggle'], 'favorite.toggle')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':student');
$router->post('/listings', [ListingController::class, 'store'], 'listing.store')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':owner');
$router->get('/dashboard/listings/create', [ListingController::class, 'createForm'], 'listing.create')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':owner');

$router->post('/colocation/offer', [ColocationController::class, 'createOffer'], 'colocation.offer')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':student');
$router->post('/colocation/request/{offerId}', [ColocationController::class, 'createRequest'], 'colocation.request')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':student');
$router->post('/colocation/request/{id}/respond', [ColocationController::class, 'respondToRequest'], 'colocation.respond')->middleware(AuthMiddleware::class, RoleMiddleware::class . ':student');

return $router;
