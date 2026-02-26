<?php

declare(strict_types=1);

namespace App\Models;

class ColocationRequest extends Model
{
    protected string $table = 'colocation_requests';

    public function create(int $offerId, int $studentId): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO colocation_requests (offer_id, student_id, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$offerId, $studentId]);
        return (int) $this->pdo->lastInsertId();
    }

    public function getByOfferOwner(int $studentId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT cr.*, co.listing_id, sp.first_name, sp.age, sp.origin_city, l.title AS listing_title
             FROM colocation_requests cr
             JOIN colocation_offers co ON co.id = cr.offer_id
             JOIN listings l ON l.id = co.listing_id
             JOIN student_profiles sp ON sp.user_id = cr.student_id
             WHERE co.student_id = ? AND cr.status = 'pending'
             ORDER BY cr.created_at DESC"
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->pdo->prepare("UPDATE colocation_requests SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
}
