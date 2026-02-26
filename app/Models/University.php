<?php

declare(strict_types=1);

namespace App\Models;

class University extends Model
{
    protected string $table = 'universities';

    public function searchByNameOrCity(string $q): array
    {
        $term = '%' . $q . '%';
        $stmt = $this->pdo->prepare("SELECT * FROM universities WHERE name LIKE ? OR city LIKE ? ORDER BY name LIMIT 20");
        $stmt->execute([$term, $term]);
        return $stmt->fetchAll();
    }

    public function allOrdered(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM universities ORDER BY governorate, city, name");
        return $stmt->fetchAll();
    }

    public function getPopularWithCount(int $limit = 6): array
    {
        $limit = max(1, min(100, $limit));
        $stmt = $this->pdo->query(
            "SELECT u.id, u.name, u.city, u.governorate,
             (SELECT COUNT(*) FROM listings l WHERE l.university_id = u.id AND l.is_active = 1
              AND (SELECT COUNT(*) FROM student_housing sh WHERE sh.listing_id = l.id) < l.total_spots) AS listing_count
             FROM universities u
             ORDER BY listing_count DESC, u.name
             LIMIT " . $limit
        );
        return $stmt->fetchAll();
    }
}
