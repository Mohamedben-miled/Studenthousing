<?php

declare(strict_types=1);

namespace App\Controllers;

class ApplicationController extends BaseController
{
    public function store(string $id): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'student') {
            $this->redirect('/listings/' . $id);
            return;
        }
        $listingId = (int) $id;
        $profile = $this->studentProfile->findByUserId($user['id']);
        if (!$profile) {
            $this->redirect('/listings/' . $id);
            return;
        }
        if (!$this->availability->canApply($user['id'], $listingId, $profile['gender'])) {
            $this->redirect('/listings/' . $id);
            return;
        }
        if ($this->application->hasPendingApplication($user['id'], $listingId)) {
            $this->redirect('/listings/' . $id);
            return;
        }
        $this->application->create($user['id'], $listingId, trim($_POST['message'] ?? ''));
        $this->redirect('/listings/' . $id);
    }

    public function accept(string $id): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'owner') {
            $this->redirect('/dashboard');
            return;
        }
        $app = $this->application->find((int) $id);
        if (!$app || !$this->availability->isListingAvailable((int) $app['listing_id'])) {
            $this->redirect('/dashboard/applications');
            return;
        }
        $listing = $this->listing->find((int) $app['listing_id']);
        if (!$listing || (int) $listing['owner_id'] !== $user['id']) {
            $this->redirect('/dashboard/applications');
            return;
        }
        $this->application->updateStatus((int) $id, 'accepted');
        $this->studentHousing->add((int) $app['student_id'], (int) $app['listing_id']);
        $this->redirect('/dashboard/applications');
    }

    public function reject(string $id): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'owner') {
            $this->redirect('/dashboard');
            return;
        }
        $app = $this->application->find((int) $id);
        if (!$app) {
            $this->redirect('/dashboard/applications');
            return;
        }
        $listing = $this->listing->find((int) $app['listing_id']);
        if (!$listing || (int) $listing['owner_id'] !== $user['id']) {
            $this->redirect('/dashboard/applications');
            return;
        }
        $this->application->updateStatus((int) $id, 'rejected');
        $this->redirect('/dashboard/applications');
    }
}
