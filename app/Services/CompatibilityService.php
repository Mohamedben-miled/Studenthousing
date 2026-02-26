<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Compatibility scoring engine.
 * Weights: same_origin_city 30, same_governorate 15, age_difference<=2 15, budget_overlap 20, same_cleanliness 10, same_sleep_schedule 10.
 */
class CompatibilityService
{
    private const WEIGHTS = [
        'same_origin_city' => 30,
        'same_governorate' => 15,
        'age_difference_less_equal_2' => 15,
        'budget_overlap' => 20,
        'same_cleanliness' => 10,
        'same_sleep_schedule' => 10,
    ];

    public function score(
        array $studentProfile,
        array $listing,
        array $listingTenants = []
    ): int {
        $total = 0;
        $maxPossible = array_sum(self::WEIGHTS);

        if (strtolower($studentProfile['origin_city'] ?? '') === strtolower($listing['university_city'] ?? '')) {
            $total += self::WEIGHTS['same_origin_city'];
        }
        if (strtolower($studentProfile['governorate'] ?? '') === strtolower($listing['university_governorate'] ?? '')) {
            $total += self::WEIGHTS['same_governorate'];
        }

        $listingPrice = (float) ($listing['price'] ?? 0);
        $budgetMin = (float) ($studentProfile['budget_min'] ?? 0);
        $budgetMax = (float) ($studentProfile['budget_max'] ?? 0);
        if ($budgetMax >= $listingPrice && $budgetMin <= $listingPrice) {
            $total += self::WEIGHTS['budget_overlap'];
        }

        foreach ($listingTenants as $tenant) {
            $ageDiff = abs((int) ($studentProfile['age'] ?? 0) - (int) ($tenant['age'] ?? 0));
            if ($ageDiff <= 2) {
                $total += self::WEIGHTS['age_difference_less_equal_2'];
                break;
            }
        }
        if (empty($listingTenants)) {
            $total += self::WEIGHTS['age_difference_less_equal_2'];
        }

        foreach ($listingTenants as $tenant) {
            if (($studentProfile['cleanliness_level'] ?? '') === ($tenant['cleanliness_level'] ?? '')) {
                $total += self::WEIGHTS['same_cleanliness'];
                break;
            }
        }
        if (empty($listingTenants)) {
            $total += self::WEIGHTS['same_cleanliness'];
        }

        foreach ($listingTenants as $tenant) {
            if (($studentProfile['sleep_schedule'] ?? '') === ($tenant['sleep_schedule'] ?? '')) {
                $total += self::WEIGHTS['same_sleep_schedule'];
                break;
            }
        }
        if (empty($listingTenants)) {
            $total += self::WEIGHTS['same_sleep_schedule'];
        }

        return (int) min(100, round($total / $maxPossible * 100));
    }

    /**
     * Rank applicants by compatibility (higher first).
     * @param array $applicants each must have profile-like fields
     * @param array $listing listing with university_city, university_governorate, price
     * @param array $listingTenants current tenants for age/cleanliness/sleep
     * @return array same applicants with 'compatibility_score' key, sorted by score desc
     */
    public function rankApplicants(array $applicants, array $listing, array $listingTenants): array
    {
        foreach ($applicants as &$app) {
            $app['compatibility_score'] = $this->score($app, $listing, $listingTenants);
        }
        usort($applicants, fn($a, $b) => ($b['compatibility_score'] ?? 0) <=> ($a['compatibility_score'] ?? 0));
        return $applicants;
    }
}
