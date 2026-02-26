<?php

declare(strict_types=1);

namespace App\Models;

class Listing extends Model
{
    protected string $table = 'listings';

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO listings (owner_id, title, description, university_id, price, total_spots, allowed_gender, room_type, is_active) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['owner_id'],
            $data['title'],
            $data['description'],
            (int) $data['university_id'],
            $data['price'],
            (int) $data['total_spots'],
            $data['allowed_gender'],
            $data['room_type'],
            isset($data['is_active']) ? (int) $data['is_active'] : 1,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function getAvailableListings(int $universityId, ?string $gender = null, ?float $budgetMin = null, ?float $budgetMax = null, ?string $roomType = null): array
    {
        $sql = "SELECT l.*, u.name AS university_name, u.city AS university_city,
                (SELECT COUNT(*) FROM student_housing sh WHERE sh.listing_id = l.id) AS occupied_spots
                FROM listings l
                JOIN universities u ON u.id = l.university_id
                WHERE l.is_active = 1 AND l.university_id = ?
                AND (SELECT COUNT(*) FROM student_housing sh WHERE sh.listing_id = l.id) < l.total_spots";
        $params = [$universityId];

        if ($gender !== null && $gender !== '') {
            $sql .= " AND (l.allowed_gender = ? OR l.allowed_gender = 'mixed')";
            $params[] = $gender;
        }
        if ($budgetMin !== null && $budgetMin !== '') {
            $sql .= " AND l.price >= ?";
            $params[] = $budgetMin;
        }
        if ($budgetMax !== null && $budgetMax !== '') {
            $sql .= " AND l.price <= ?";
            $params[] = $budgetMax;
        }
        if ($roomType !== null && $roomType !== '') {
            $sql .= " AND l.room_type = ?";
            $params[] = $roomType;
        }

        $sql .= " ORDER BY l.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getWithAvailability(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT l.*, u.name AS university_name, u.city AS university_city, u.governorate AS university_governorate,
             (SELECT COUNT(*) FROM student_housing sh WHERE sh.listing_id = l.id) AS occupied_spots
             FROM listings l
             JOIN universities u ON u.id = l.university_id
             WHERE l.id = ?"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByOwner(int $ownerId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT l.*, u.name AS university_name,
             (SELECT COUNT(*) FROM student_housing sh WHERE sh.listing_id = l.id) AS occupied_spots
             FROM listings l
             JOIN universities u ON u.id = l.university_id
             WHERE l.owner_id = ? ORDER BY l.created_at DESC"
        );
        $stmt->execute([$ownerId]);
        return $stmt->fetchAll();
    }

    public function getFeatured(int $limit = 6): array
    {
        $limit = max(1, min(100, $limit));
        $stmt = $this->pdo->query(
            "SELECT l.*, u.name AS university_name, u.city AS university_city,
             (SELECT COUNT(*) FROM student_housing sh WHERE sh.listing_id = l.id) AS occupied_spots
             FROM listings l
             JOIN universities u ON u.id = l.university_id
             WHERE l.is_active = 1
             AND (SELECT COUNT(*) FROM student_housing sh WHERE sh.listing_id = l.id) < l.total_spots
             ORDER BY l.created_at DESC
             LIMIT " . $limit
        );
        return $stmt->fetchAll();
    }
}
