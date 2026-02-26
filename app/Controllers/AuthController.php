<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\GuestMiddleware;

class AuthController extends BaseController
{
    public function loginForm(): void
    {
        GuestMiddleware::handle();
        $this->render('main', 'auth/login', ['pageTitle' => 'Log in']);
    }

    public function login(): void
    {
        GuestMiddleware::handle();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!$email || !$password) {
            $this->render('main', 'auth/login', ['pageTitle' => 'Log in', 'error' => 'Email and password required.']);
            return;
        }
        $user = $this->auth->attemptLogin($email, $password);
        if (!$user) {
            $this->render('main', 'auth/login', ['pageTitle' => 'Log in', 'error' => 'Invalid credentials.']);
            return;
        }
        $this->auth->login($user);
        $this->redirect('/dashboard');
    }

    public function registerForm(): void
    {
        GuestMiddleware::handle();
        $universities = $this->university->allOrdered();
        $this->render('main', 'auth/register', ['pageTitle' => 'Register', 'universities' => $universities]);
    }

    public function register(): void
    {
        GuestMiddleware::handle();
        $role = $_POST['role'] ?? 'student';
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!$email || !$password) {
            $this->redirect('/register');
            return;
        }
        if ($role === 'owner') {
            $userId = $this->auth->registerOwner($email, $password);
            $user = $this->user->find($userId);
            if ($user) {
                $this->auth->login($user);
            }
        } else {
            $profile = [
                'first_name' => trim($_POST['first_name'] ?? ''),
                'gender' => $_POST['gender'] ?? 'male',
                'age' => (int) ($_POST['age'] ?? 0),
                'origin_city' => trim($_POST['origin_city'] ?? ''),
                'governorate' => trim($_POST['governorate'] ?? ''),
                'budget_min' => (float) ($_POST['budget_min'] ?? 0),
                'budget_max' => (float) ($_POST['budget_max'] ?? 0),
                'cleanliness_level' => $_POST['cleanliness_level'] ?? 'medium',
                'smoking' => isset($_POST['smoking']),
                'sleep_schedule' => $_POST['sleep_schedule'] ?? 'normal',
                'show_public_profile' => isset($_POST['show_public_profile']),
            ];
            $userId = $this->auth->registerStudent($email, $password, $profile);
            $user = $this->user->find($userId);
            if ($user) {
                $this->auth->login($user);
            }
        }
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        $this->auth->logout();
        $this->redirect('/');
    }
}
