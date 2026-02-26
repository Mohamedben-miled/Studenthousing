<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\Application;
use App\Models\ColocationOffer;
use App\Models\ColocationRequest;
use App\Models\Favorite;
use App\Models\Listing;
use App\Models\Review;
use App\Models\StudentHousing;
use App\Models\StudentProfile;
use App\Models\University;
use App\Models\User;
use App\Services\AuthService;
use App\Services\AvailabilityService;
use App\Services\CompatibilityService;
use PDO;

abstract class BaseController
{
    protected PDO $pdo;
    protected User $user;
    protected StudentProfile $studentProfile;
    protected Listing $listing;
    protected University $university;
    protected StudentHousing $studentHousing;
    protected Application $application;
    protected ColocationOffer $colocationOffer;
    protected ColocationRequest $colocationRequest;
    protected Favorite $favorite;
    protected Review $review;
    protected AuthService $auth;
    protected CompatibilityService $compatibility;
    protected AvailabilityService $availability;

    public function __construct()
    {
        $this->pdo = App::pdo();
        $this->user = new User($this->pdo);
        $this->studentProfile = new StudentProfile($this->pdo);
        $this->listing = new Listing($this->pdo);
        $this->university = new University($this->pdo);
        $this->studentHousing = new StudentHousing($this->pdo);
        $this->application = new Application($this->pdo);
        $this->colocationOffer = new ColocationOffer($this->pdo);
        $this->colocationRequest = new ColocationRequest($this->pdo);
        $this->favorite = new Favorite($this->pdo);
        $this->review = new Review($this->pdo);
        $this->auth = new AuthService($this->pdo, $this->user, $this->studentProfile);
        $this->compatibility = new CompatibilityService();
        $this->availability = new AvailabilityService($this->listing, $this->studentHousing);
    }

    protected function view(string $name, array $data = []): string
    {
        return \App\Helpers\view($name, $data);
    }

    protected function render(string $layout, string $view, array $data = []): void
    {
        $content = $this->view($view, $data);
        \App\Helpers\layout($layout, array_merge($data, ['__content__' => $content]));
    }

    protected function redirect(string $url, int $code = 302): void
    {
        header('Location: ' . $url, true, $code);
        exit;
    }
}
