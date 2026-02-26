<?php

declare(strict_types=1);

namespace App\Models;

class StudentProfile extends Model
{
    protected string $table = 'student_profiles';

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO student_profiles (user_id, first_name, gender, age, origin_city, governorate, budget_min, budget_max, cleanliness_level, smoking, sleep_schedule, show_public_profile) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['user_id'],
            $data['first_name'],
            $data['gender'],
            (int) $data['age'],
            $data['origin_city'],
            $data['governorate'],
            $data['budget_min'],
            $data['budget_max'],
            $data['cleanliness_level'] ?? 'medium',
            !empty($data['smoking']) ? 1 : 0,
            $data['sleep_schedule'] ?? 'normal',
            !empty($data['show_public_profile']) ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $userId, array $data): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE student_profiles SET first_name=?, gender=?, age=?, origin_city=?, governorate=?, budget_min=?, budget_max=?, cleanliness_level=?, smoking=?, sleep_schedule=?, show_public_profile=? WHERE user_id=?"
        );
        $stmt->execute([
            $data['first_name'],
            $data['gender'],
            (int) $data['age'],
            $data['origin_city'],
            $data['governorate'],
            $data['budget_min'],
            $data['budget_max'],
            $data['cleanliness_level'] ?? 'medium',
            !empty($data['smoking']) ? 1 : 0,
            $data['sleep_schedule'] ?? 'normal',
            !empty($data['show_public_profile']) ? 1 : 0,
            $userId,
        ]);
    }

    public function getPublicPreview(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT age, origin_city, governorate, cleanliness_level, sleep_schedule, smoking FROM student_profiles WHERE user_id = ? AND show_public_profile = 1"
        );
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
