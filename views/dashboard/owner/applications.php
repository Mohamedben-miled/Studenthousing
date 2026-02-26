<nav class="dashboard-nav">
    <a href="/dashboard/listings">My listings</a>
    <a href="/dashboard/applications" class="active">Applications</a>
    <a href="/dashboard/listings/create" class="btn btn-primary">Create listing</a>
</nav>
<section class="dashboard-section">
    <h2>Applications (ranked by compatibility)</h2>
    <?php foreach ($applicationsByListing as $item):
        $listing = $item['listing'];
        $applicants = $item['applicants'];
        if (empty($applicants)) continue;
    ?>
        <h3><?= \App\Helpers\e($listing['title']) ?></h3>
        <table class="table-list">
            <thead>
                <tr>
                    <th>Score</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Age</th>
                    <th>Origin</th>
                    <th>Message</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applicants as $a): ?>
                    <tr>
                        <td class="applicant-score"><?= (int)($a['compatibility_score'] ?? 0) ?>%</td>
                        <td><?= \App\Helpers\e($a['first_name'] ?? '') ?></td>
                        <td><?= \App\Helpers\e($a['gender'] ?? '') ?></td>
                        <td><?= (int)($a['age'] ?? 0) ?></td>
                        <td><?= \App\Helpers\e($a['origin_city'] ?? '') ?>, <?= \App\Helpers\e($a['governorate'] ?? '') ?></td>
                        <td><?= \App\Helpers\e(mb_substr($a['message'] ?? '', 0, 80)) ?></td>
                        <td>
                            <form method="post" action="/applications/<?= (int)$a['id'] ?>/accept" style="display:inline">
                                <?= \App\Helpers\csrf_field() ?>
                                <button type="submit" class="btn btn-primary">Accept</button>
                            </form>
                            <form method="post" action="/applications/<?= (int)$a['id'] ?>/reject" style="display:inline">
                                <?= \App\Helpers\csrf_field() ?>
                                <button type="submit" class="btn btn-ghost">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>
    <?php
    $hasAny = false;
    foreach ($applicationsByListing as $item) { if (!empty($item['applicants'])) { $hasAny = true; break; } }
    if (!$hasAny): ?>
        <p>No pending applications.</p>
    <?php endif; ?>
</section>
