<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Listing;
use App\Models\StudentHousing;

/**
 * Availability is dynamic: available if COUNT(student_housing.listing_id) < listings.total_spots.
 * Never store 'full' status.
 */
class AvailabilityService
{
    public function __construct(
        private Listing $listingModel,
        private StudentHousing $studentHousingModel
    ) {}

    public function getAvailableSpots(int $listingId): int
    {
        $listing = $this->listingModel->find($listingId);
        if (!$listing) {
            return 0;
        }
        $occupied = $this->studentHousingModel->getOccupancyCount($listingId);
        return max(0, (int) $listing['total_spots'] - $occupied);
    }

    public function isListingAvailable(int $listingId): bool
    {
        return $this->getAvailableSpots($listingId) > 0;
    }

    public function canApply(int $studentId, int $listingId, string $studentGender): bool
    {
        if (!$this->isListingAvailable($listingId)) {
            return false;
        }
        $listing = $this->listingModel->find($listingId);
        if (!$listing) {
            return false;
        }
        $allowed = $listing['allowed_gender'] ?? '';
        return $allowed === 'mixed' || $allowed === $studentGender;
    }
}
