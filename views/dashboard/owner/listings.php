<nav class="dashboard-nav">
    <a href="/dashboard/listings" class="active">My listings</a>
    <a href="/dashboard/applications">Applications</a>
    <a href="/dashboard/listings/create" class="btn btn-primary">Create listing</a>
</nav>
<section class="dashboard-section">
    <h2>My listings</h2>
    <?php if (empty($listings)): ?>
        <p>You have no listings yet. <a href="/dashboard/listings/create">Create one</a>.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($listings as $l):
                $occupied = (int)($l['occupied_spots'] ?? 0);
                $total = (int)($l['total_spots'] ?? 0);
                $available = max(0, $total - $occupied);
            ?>
                <div class="card">
                    <h3><a href="/listings/<?= (int)$l['id'] ?>"><?= \App\Helpers\e($l['title']) ?></a></h3>
                    <p class="meta"><?= \App\Helpers\e($l['university_name']) ?> · <?= number_format((float)$l['price']) ?> EGP</p>
                    <p><strong><?= $occupied ?> / <?= $total ?></strong> spots occupied · <strong><?= $available ?></strong> available</p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
