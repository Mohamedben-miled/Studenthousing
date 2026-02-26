<?php

declare(strict_types=1);

namespace App\Models;

class Favorite extends Model
{
    protected string $table = 'favorites';

    public function toggle(int $studentId, int $listingId): bool
    {
        $stmt = $this->pdo->prepare("SELECT id FROM favorites WHERE student_id = ? AND listing_id = ?");
        $stmt->execute([$studentId, $listingId]);
        $exists = $stmt->fetch();
        if ($exists) {
            $this->pdo->prepare("DELETE FROM favorites WHERE student_id = ? AND listing_id = ?")->execute([$studentId, $listingId]);
            return false;
        }
        $this->pdo->prepare("INSERT INTO favorites (student_id, listing_id) VALUES (?, ?)")->execute([$studentId, $listingId]);
        return true;
    }

    public function isFavorite(int $studentId, int $listingId): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM favorites WHERE student_id = ? AND listing_id = ?");
        $stmt->execute([$studentId, $listingId]);
        return (bool) $stmt->fetch();
    }

    public function getByStudent(int $studentId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT f.*, l.title, l.price, l.room_type, l.total_spots, u.name AS university_name,
             (SELECT COUNT(*) FROM student_housing sh WHERE sh.listing_id = l.id) AS occupied_spots
             FROM favorites f
             JOIN listings l ON l.id = f.listing_id
             JOIN universities u ON u.id = l.university_id
             WHERE f.student_id = ? ORDER BY f.id DESC"
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }
}
