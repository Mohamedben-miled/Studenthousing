<?php

declare(strict_types=1);

namespace App\Models;

class Review extends Model
{
    protected string $table = 'reviews';

    public function getByListing(int $listingId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT r.*, sp.first_name FROM reviews r JOIN student_profiles sp ON sp.user_id = r.student_id WHERE r.listing_id = ? ORDER BY r.created_at DESC"
        );
        $stmt->execute([$listingId]);
        return $stmt->fetchAll();
    }

    public function create(int $studentId, int $listingId, int $rating, string $comment = ''): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO reviews (student_id, listing_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$studentId, $listingId, $rating, $comment]);
        return (int) $this->pdo->lastInsertId();
    }
}
