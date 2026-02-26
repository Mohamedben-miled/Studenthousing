<?php

declare(strict_types=1);

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index(): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user) {
            $this->redirect('/login');
            return;
        }
        if ($user['role'] === 'owner') {
            $this->redirect('/dashboard/listings');
            return;
        }
        $this->redirect('/dashboard/profile');
    }

    public function listings(): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'owner') {
            $this->redirect('/dashboard');
            return;
        }
        $listings = $this->listing->getByOwner($user['id']);
        $this->render('main', 'dashboard/owner/listings', [
            'pageTitle' => 'My listings',
            'listings' => $listings,
        ]);
    }

    public function applications(): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'owner') {
            $this->redirect('/dashboard');
            return;
        }
        $listings = $this->listing->getByOwner($user['id']);
        $applicationsByListing = [];
        foreach ($listings as $listing) {
            $applicants = $this->application->getByListing((int) $listing['id']);
            $tenants = $this->studentHousing->getTenantsForListing((int) $listing['id']);
            $listingWithUni = array_merge($listing, [
                'university_city' => $listing['university_name'] ?? '',
                'university_governorate' => '',
            ]);
            $applicants = $this->compatibility->rankApplicants($applicants, $listingWithUni, $tenants);
            $applicationsByListing[] = [
                'listing' => $listing,
                'applicants' => $applicants,
            ];
        }
        $this->render('main', 'dashboard/owner/applications', [
            'pageTitle' => 'Applications',
            'applicationsByListing' => $applicationsByListing,
        ]);
    }

    public function profile(): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'student') {
            $this->redirect('/dashboard');
            return;
        }
        $profile = $this->studentProfile->findByUserId($user['id']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $profile) {
            $this->studentProfile->update($user['id'], [
                'first_name' => trim($_POST['first_name'] ?? ''),
                'gender' => $_POST['gender'] ?? 'male',
                'age' => (int) ($_POST['age'] ?? 0),
                'origin_city' => trim($_POST['origin_city'] ?? ''),
                'governorate' => trim($_POST['governorate'] ?? ''),
                'budget_min' => (float) ($_POST['budget_min'] ?? 0),
                'budget_max' => (float) ($_POST['budget_max'] ?? 0),
                'cleanliness_level' => $_POST['cleanliness_level'] ?? 'medium',
                'smoking' => isset($_POST['smoking']),
                'sleep_schedule' => $_POST['sleep_schedule'] ?? 'normal',
                'show_public_profile' => isset($_POST['show_public_profile']),
            ]);
            $this->redirect('/dashboard/profile');
            return;
        }
        $this->render('main', 'dashboard/student/profile', [
            'pageTitle' => 'My profile',
            'profile' => $profile,
        ]);
    }

    public function myApplications(): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'student') {
            $this->redirect('/dashboard');
            return;
        }
        $applications = $this->application->getByStudent($user['id']);
        $this->render('main', 'dashboard/student/my-applications', [
            'pageTitle' => 'My applications',
            'applications' => $applications,
        ]);
    }

    public function colocation(): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'student') {
            $this->redirect('/dashboard');
            return;
        }
        $myOffers = $this->colocationOffer->getByStudent($user['id']);
        $incomingRequests = $this->colocationRequest->getByOfferOwner($user['id']);
        $this->render('main', 'dashboard/student/colocation', [
            'pageTitle' => 'Colocation',
            'myOffers' => $myOffers,
            'incomingRequests' => $incomingRequests,
        ]);
    }
}
