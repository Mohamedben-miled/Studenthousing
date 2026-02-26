<?php

declare(strict_types=1);

namespace App\Controllers;

class FavoriteController extends BaseController
{
    public function toggle(string $id): void
    {
        $user = \App\Helpers\auth_user();
        if (!$user || $user['role'] !== 'student') {
            $this->redirect('/listings/' . $id);
            return;
        }
        $this->favorite->toggle($user['id'], (int) $id);
        $this->redirect('/listings/' . $id);
    }
}
