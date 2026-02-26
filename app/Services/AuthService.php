<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\StudentProfile;
use PDO;

class AuthService
{
    public function __construct(
        private PDO $pdo,
        private User $userModel,
        private StudentProfile $studentProfileModel
    ) {}

    public function attemptLogin(string $email, string $password): ?array
    {
        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        return $user;
    }

    public function registerOwner(string $email, string $password): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        return $this->userModel->create($email, $hash, 'owner');
    }

    public function registerStudent(string $email, string $password, array $profile): int
    {
        $this->pdo->beginTransaction();
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $userId = $this->userModel->create($email, $hash, 'student');
            $this->studentProfileModel->create(array_merge($profile, ['user_id' => $userId]));
            $this->pdo->commit();
            return $userId;
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function login(array $user): void
    {
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
