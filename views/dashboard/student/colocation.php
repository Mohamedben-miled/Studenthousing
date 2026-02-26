<nav class="dashboard-nav">
    <a href="/dashboard/profile">Profile</a>
    <a href="/dashboard/my-applications">My applications</a>
    <a href="/dashboard/colocation" class="active">Colocation</a>
</nav>
<section class="dashboard-section">
    <h2>Colocation</h2>
    <p>Offer to find roommates from your current listing, or respond to requests.</p>

    <h3>Incoming requests (for your offers)</h3>
    <?php if (empty($incomingRequests)): ?>
        <p>No pending requests.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($incomingRequests as $req): ?>
                <li>
                    <?= \App\Helpers\e($req['first_name']) ?> (<?= (int)$req['age'] ?>, <?= \App\Helpers\e($req['origin_city']) ?>) requested to colocate at <?= \App\Helpers\e($req['listing_title']) ?>.
                    <form method="post" action="/colocation/request/<?= (int)$req['id'] ?>/respond" style="display:inline">
                        <?= \App\Helpers\csrf_field() ?>
                        <input type="hidden" name="status" value="accepted">
                        <button type="submit" class="btn btn-primary">Accept</button>
                    </form>
                    <form method="post" action="/colocation/request/<?= (int)$req['id'] ?>/respond" style="display:inline">
                        <?= \App\Helpers\csrf_field() ?>
                        <input type="hidden" name="status" value="declined">
                        <button type="submit" class="btn btn-ghost">Decline</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h3 class="mt-2">My colocation offers</h3>
    <?php if (empty($myOffers)): ?>
        <p>You have no active colocation offers. After you are accepted into a listing, you can create an offer to find roommates.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($myOffers as $o): ?>
                <li><?= \App\Helpers\e($o['listing_title']) ?> (<?= \App\Helpers\e($o['university_name']) ?>) — <?= $o['is_active'] ? 'Active' : 'Inactive' ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
