<?php

declare(strict_types=1);

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index(): void
    {
        $featuredListings = $this->listing->getFeatured(6);
        $popularUniversities = $this->university->getPopularWithCount(6);
        $user = \App\Helpers\auth_user();
        $favoriteListingIds = [];
        if ($user && $user['role'] === 'student') {
            $favs = $this->favorite->getByStudent($user['id']);
            $favoriteListingIds = array_column($favs, 'listing_id');
        }
        $this->render('main', 'home/index', [
            'pageTitle' => 'Find your student home — and the right roommates',
            'isHomePage' => true,
            'featuredListings' => $featuredListings,
            'popularUniversities' => $popularUniversities,
            'user' => $user,
            'favoriteListingIds' => $favoriteListingIds,
        ]);
    }
}
