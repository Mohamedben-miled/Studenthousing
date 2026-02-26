<div class="search-layout">
    <aside class="search-sticky search-filters">
        <form method="get" action="/search">
            <input type="hidden" name="q" value="<?= \App\Helpers\e($filters['q'] ?? '') ?>">
            <input type="hidden" name="university_id" value="<?= (int)($filters['university_id'] ?? 0) ?>">
            <h3>Filters</h3>
            <label>Gender</label>
            <select name="gender">
                <option value="">Any</option>
                <option value="male" <?= ($filters['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                <option value="female" <?= ($filters['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
            </select>
            <label>Budget min (EGP)</label>
            <input type="number" name="budget_min" value="<?= $filters['budget_min'] ?? '' ?>" min="0" step="100" placeholder="Min">
            <label>Budget max (EGP)</label>
            <input type="number" name="budget_max" value="<?= $filters['budget_max'] ?? '' ?>" min="0" step="100" placeholder="Max">
            <label>Room type</label>
            <select name="room_type">
                <option value="">Any</option>
                <option value="single" <?= ($filters['room_type'] ?? '') === 'single' ? 'selected' : '' ?>>Single</option>
                <option value="shared" <?= ($filters['room_type'] ?? '') === 'shared' ? 'selected' : '' ?>>Shared</option>
                <option value="apartment" <?= ($filters['room_type'] ?? '') === 'apartment' ? 'selected' : '' ?>>Apartment</option>
            </select>
            <button type="submit" class="btn btn-primary">Apply</button>
        </form>
    </aside>
    <div>
        <?php if (!empty($filters['q']) || !empty($filters['university_id'])): ?>
            <p class="mb-2"><?= count($listings) ?> listing(s) found.</p>
        <?php endif; ?>
        <div class="search-results-list">
            <?php foreach ($listings as $l):
                $occupied = (int)($l['occupied_spots'] ?? 0);
                $total = (int)($l['total_spots'] ?? 0);
                $available = max(0, $total - $occupied);
                if ($available <= 0) continue;
            ?>
                <a href="/listings/<?= (int)$l['id'] ?>" class="listing-card">
                    <div class="listing-card-image"></div>
                    <div class="listing-card-body">
                        <h3><?= \App\Helpers\e($l['title']) ?></h3>
                        <div class="listing-card-meta"><?= \App\Helpers\e($l['university_name'] ?? '') ?> · <?= \App\Helpers\e($l['room_type']) ?></div>
                        <div class="listing-card-price"><?= number_format((float)$l['price']) ?> EGP/month</div>
                        <div class="listing-card-spots"><?= $available ?> of <?= $total ?> spots available</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if (empty($listings) && (isset($filters['university_id']) && $filters['university_id'] > 0 || !empty($filters['q']))): ?>
            <p>No listings match. Try different filters or another university.</p>
        <?php endif; ?>
    </div>
</div>
