<?php

declare(strict_types=1);

namespace App\Controllers;

class ColocationController extends BaseController
{
    public function createOffer(): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'student') {
            $this->redirect('/dashboard/colocation');
            return;
        }
        $listingId = (int) ($_POST['listing_id'] ?? 0);
        if ($listingId && $this->studentHousing->isInListing($user['id'], $listingId)) {
            $this->colocationOffer->create($user['id'], $listingId);
        }
        $this->redirect('/dashboard/colocation');
    }

    public function createRequest(string $offerId): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'student') {
            $this->redirect('/dashboard/colocation');
            return;
        }
        $this->colocationRequest->create((int) $offerId, $user['id']);
        $this->redirect('/dashboard/colocation');
    }

    public function respondToRequest(string $id): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'student') {
            $this->redirect('/dashboard/colocation');
            return;
        }
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['accepted', 'declined'], true)) {
            $this->colocationRequest->updateStatus((int) $id, $status);
        }
        $this->redirect('/dashboard/colocation');
    }
}
