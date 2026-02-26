<nav class="dashboard-nav">
    <a href="/dashboard/profile">Profile</a>
    <a href="/dashboard/my-applications" class="active">My applications</a>
    <a href="/dashboard/colocation">Colocation</a>
</nav>
<section class="dashboard-section">
    <h2>My applications</h2>
    <?php if (empty($applications)): ?>
        <p>You have no applications. <a href="/search">Search listings</a> to apply.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($applications as $a): ?>
                <div class="card">
                    <h3><a href="/listings/<?= (int)$a['listing_id'] ?>"><?= \App\Helpers\e($a['listing_title']) ?></a></h3>
                    <p class="meta"><?= \App\Helpers\e($a['university_name']) ?> · <?= number_format((float)$a['price']) ?> EGP · <?= \App\Helpers\e($a['room_type']) ?></p>
                    <p><strong>Status:</strong> <?= \App\Helpers\e($a['status']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
