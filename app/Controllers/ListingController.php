<?php

declare(strict_types=1);

namespace App\Controllers;

class ListingController extends BaseController
{
    public function show(string $id): void
    {
        $listing = $this->listing->getWithAvailability((int) $id);
        if (!$listing) {
            http_response_code(404);
            $this->render('main', 'errors/404', ['pageTitle' => 'Not found']);
            return;
        }
        $occupied = (int) ($listing['occupied_spots'] ?? 0);
        $total = (int) $listing['total_spots'];
        $available = max(0, $total - $occupied);

        $tenants = $this->studentHousing->getTenantsForListing((int) $id);
        $roommatePreview = [];
        foreach ($tenants as $t) {
            $roommatePreview[] = [
                'age' => $t['age'],
                'origin_city' => $t['origin_city'],
                'governorate' => $t['governorate'],
                'cleanliness_level' => $t['cleanliness_level'],
                'sleep_schedule' => $t['sleep_schedule'],
                'smoking' => (bool) $t['smoking'],
            ];
        }

        $reviews = $this->review->getByListing((int) $id);
        $user = \App\Helpers\auth_user();
        $compatibilityScore = null;
        $isFavorite = false;
        if ($user && $user['role'] === 'student') {
            $profile = $this->studentProfile->findByUserId($user['id']);
            if ($profile) {
                $listingForScore = array_merge($listing, [
                    'university_city' => $listing['university_city'] ?? '',
                    'university_governorate' => $listing['university_governorate'] ?? '',
                ]);
                $compatibilityScore = $this->compatibility->score($profile, $listingForScore, $tenants);
            }
            $isFavorite = $this->favorite->isFavorite($user['id'], (int) $id);
        }

        $this->render('main', 'listing/show', [
            'pageTitle' => $listing['title'],
            'listing' => $listing,
            'availableSpots' => $available,
            'occupiedSpots' => $occupied,
            'totalSpots' => $total,
            'roommatePreview' => $roommatePreview,
            'reviews' => $reviews,
            'compatibilityScore' => $compatibilityScore,
            'isFavorite' => $isFavorite,
            'canApply' => $user && $user['role'] === 'student' && $available > 0 && !$this->application->hasPendingApplication($user['id'], (int) $id)
                && !$this->studentHousing->isInListing($user['id'], (int) $id),
        ]);
    }

    public function createForm(): void
    {
        $universities = $this->university->allOrdered();
        $this->render('main', 'listing/create', ['pageTitle' => 'Create listing', 'universities' => $universities]);
    }

    public function store(): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'owner') {
            $this->redirect('/dashboard');
            return;
        }
        $this->listing->create([
            'owner_id' => $user['id'],
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'university_id' => (int) ($_POST['university_id'] ?? 0),
            'price' => (float) ($_POST['price'] ?? 0),
            'total_spots' => (int) ($_POST['total_spots'] ?? 1),
            'allowed_gender' => $_POST['allowed_gender'] ?? 'mixed',
            'room_type' => $_POST['room_type'] ?? 'shared',
        ]);
        $this->redirect('/dashboard/listings');
    }
}
