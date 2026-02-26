<article class="listing-detail">
    <div class="gallery">
        <div class="main-img"></div>
        <div class="side-imgs">
            <div></div>
            <div></div>
        </div>
    </div>
    <div class="capacity-badge"><?= $occupiedSpots ?> / <?= $totalSpots ?> spots occupied · <?= $availableSpots ?> available</div>
    <h1><?= \App\Helpers\e($listing['title']) ?></h1>
    <p class="listing-card-meta"><?= \App\Helpers\e($listing['university_name']) ?> · <?= \App\Helpers\e($listing['room_type']) ?> · <?= \App\Helpers\e($listing['allowed_gender']) ?></p>
    <div class="price-block"><?= number_format((float)$listing['price']) ?> EGP/month</div>
    <p><?= nl2br(\App\Helpers\e($listing['description'])) ?></p>

    <?php if ($compatibilityScore !== null): ?>
        <p class="mt-1"><span class="compat-badge"><?= $compatibilityScore ?>% match</span></p>
    <?php endif; ?>

    <?php if (!empty($roommatePreview)): ?>
        <section class="roommate-summary">
            <h3>Current roommates (anonymous preview)</h3>
            <p>Age range, origin, and lifestyle only — no personal contact info.</p>
            <ul>
                <?php foreach ($roommatePreview as $r): ?>
                    <li>Age <?= (int)$r['age'] ?>, <?= \App\Helpers\e($r['origin_city']) ?>, <?= \App\Helpers\e($r['governorate']) ?> · <?= \App\Helpers\e($r['cleanliness_level']) ?> · <?= \App\Helpers\e($r['sleep_schedule']) ?> · <?= $r['smoking'] ? 'Smoker' : 'Non-smoker' ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <div class="mt-2">
        <?php if ($canApply ?? false): ?>
            <form method="post" action="/listings/<?= (int)$listing['id'] ?>/apply" class="form-group">
                <?= \App\Helpers\csrf_field() ?>
                <textarea name="message" placeholder="Message to owner (optional)" rows="2"></textarea>
                <button type="submit" class="btn btn-primary mt-1">Apply</button>
            </form>
        <?php elseif ($availableSpots <= 0): ?>
            <p>No spots available.</p>
        <?php endif; ?>

        <?php $user = \App\Helpers\auth_user(); if ($user && $user['role'] === 'student'): ?>
            <form method="post" action="/listings/<?= (int)$listing['id'] ?>/favorite" class="mt-1">
                <?= \App\Helpers\csrf_field() ?>
                <button type="submit" class="btn btn-secondary"><?= $isFavorite ? 'Remove from favorites' : 'Add to favorites' ?></button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (!empty($reviews)): ?>
        <section class="roommate-summary mt-2">
            <h3>Reviews</h3>
            <?php foreach ($reviews as $rev): ?>
                <p><strong><?= \App\Helpers\e($rev['first_name']) ?></strong> · <?= (int)$rev['rating'] ?> ★ · <?= \App\Helpers\e($rev['comment']) ?></p>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</article>
