<?php

declare(strict_types=1);

namespace App\Models;

class StudentHousing extends Model
{
    protected string $table = 'student_housing';

    public function getOccupancyCount(int $listingId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM student_housing WHERE listing_id = ?");
        $stmt->execute([$listingId]);
        return (int) $stmt->fetchColumn();
    }

    public function add(int $studentId, int $listingId): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO student_housing (student_id, listing_id) VALUES (?, ?)");
        $stmt->execute([$studentId, $listingId]);
    }

    public function getTenantsForListing(int $listingId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT sh.*, sp.first_name, sp.age, sp.origin_city, sp.governorate, sp.cleanliness_level, sp.sleep_schedule, sp.smoking, sp.show_public_profile
             FROM student_housing sh
             JOIN student_profiles sp ON sp.user_id = sh.student_id
             WHERE sh.listing_id = ?"
        );
        $stmt->execute([$listingId]);
        return $stmt->fetchAll();
    }

    public function isInListing(int $studentId, int $listingId): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM student_housing WHERE student_id = ? AND listing_id = ?");
        $stmt->execute([$studentId, $listingId]);
        return (bool) $stmt->fetch();
    }
}
