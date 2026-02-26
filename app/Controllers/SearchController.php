<?php

declare(strict_types=1);

namespace App\Controllers;

class SearchController extends BaseController
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $universityId = (int) ($_GET['university_id'] ?? 0);
        $gender = $_GET['gender'] ?? null;
        $budgetMin = !empty($_GET['budget_min']) ? (float) $_GET['budget_min'] : null;
        $budgetMax = !empty($_GET['budget_max']) ? (float) $_GET['budget_max'] : null;
        $roomType = $_GET['room_type'] ?? null;

        $universities = $this->university->allOrdered();
        $listings = [];
        if ($universityId > 0) {
            $listings = $this->listing->getAvailableListings($universityId, $gender, $budgetMin, $budgetMax, $roomType);
        } elseif ($q !== '') {
            $unis = $this->university->searchByNameOrCity($q);
            foreach ($unis as $u) {
                $listings = array_merge(
                    $listings,
                    $this->listing->getAvailableListings((int) $u['id'], $gender, $budgetMin, $budgetMax, $roomType)
                );
            }
        }

        $this->render('main', 'search/index', [
            'pageTitle' => 'Search housing',
            'listings' => $listings,
            'universities' => $universities,
            'filters' => [
                'q' => $q,
                'university_id' => $universityId,
                'gender' => $gender,
                'budget_min' => $budgetMin,
                'budget_max' => $budgetMax,
                'room_type' => $roomType,
            ],
        ]);
    }
}
