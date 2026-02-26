<?php

declare(strict_types=1);

namespace App\Models;

class ColocationOffer extends Model
{
    protected string $table = 'colocation_offers';

    public function create(int $studentId, int $listingId): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO colocation_offers (student_id, listing_id, is_active) VALUES (?, ?, 1)");
        $stmt->execute([$studentId, $listingId]);
        return (int) $this->pdo->lastInsertId();
    }

    public function getByStudent(int $studentId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT co.*, l.title AS listing_title, l.price, u.name AS university_name
             FROM colocation_offers co
             JOIN listings l ON l.id = co.listing_id
             JOIN universities u ON u.id = l.university_id
             WHERE co.student_id = ? ORDER BY co.created_at DESC"
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public function getByListing(int $listingId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT co.*, sp.first_name, sp.age, sp.origin_city, sp.governorate, sp.cleanliness_level, sp.sleep_schedule
             FROM colocation_offers co
             JOIN student_profiles sp ON sp.user_id = co.student_id
             WHERE co.listing_id = ? AND co.is_active = 1"
        );
        $stmt->execute([$listingId]);
        return $stmt->fetchAll();
    }
}
