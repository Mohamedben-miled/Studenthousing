<?php

declare(strict_types=1);

namespace App\Models;

class Application extends Model
{
    protected string $table = 'applications';

    public function create(int $studentId, int $listingId, string $message = ''): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO applications (student_id, listing_id, message, status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$studentId, $listingId, $message]);
        return (int) $this->pdo->lastInsertId();
    }

    public function getByListing(int $listingId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.*, sp.first_name, sp.gender, sp.age, sp.origin_city, sp.governorate, sp.budget_min, sp.budget_max, sp.cleanliness_level, sp.sleep_schedule, sp.smoking
             FROM applications a
             JOIN student_profiles sp ON sp.user_id = a.student_id
             WHERE a.listing_id = ? AND a.status = 'pending'
             ORDER BY a.created_at ASC"
        );
        $stmt->execute([$listingId]);
        return $stmt->fetchAll();
    }

    public function getByStudent(int $studentId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.*, l.title AS listing_title, l.price, l.room_type, u.name AS university_name
             FROM applications a
             JOIN listings l ON l.id = a.listing_id
             JOIN universities u ON u.id = l.university_id
             WHERE a.student_id = ? ORDER BY a.created_at DESC"
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public function hasPendingApplication(int $studentId, int $listingId): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM applications WHERE student_id = ? AND listing_id = ? AND status = 'pending'");
        $stmt->execute([$studentId, $listingId]);
        return (bool) $stmt->fetch();
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
}
