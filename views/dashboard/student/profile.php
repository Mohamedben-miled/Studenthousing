<nav class="dashboard-nav">
    <a href="/dashboard/profile" class="active">Profile</a>
    <a href="/dashboard/my-applications">My applications</a>
    <a href="/dashboard/colocation">Colocation</a>
</nav>
<section class="dashboard-section">
    <h2>My profile</h2>
    <?php if ($profile): ?>
        <form method="post" action="/dashboard/profile" class="auth-box" style="max-width: 480px;">
            <?= \App\Helpers\csrf_field() ?>
            <div class="form-group">
                <label for="first_name">First name</label>
                <input type="text" id="first_name" name="first_name" value="<?= \App\Helpers\e($profile['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select name="gender" id="gender">
                    <option value="male" <?= ($profile['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                    <option value="female" <?= ($profile['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" value="<?= (int)($profile['age'] ?? 0) ?>" min="16" max="99">
            </div>
            <div class="form-group">
                <label for="origin_city">Origin city</label>
                <input type="text" id="origin_city" name="origin_city" value="<?= \App\Helpers\e($profile['origin_city']) ?>">
            </div>
            <div class="form-group">
                <label for="governorate">Governorate</label>
                <input type="text" id="governorate" name="governorate" value="<?= \App\Helpers\e($profile['governorate']) ?>">
            </div>
            <div class="form-group">
                <label for="budget_min">Budget min (EGP)</label>
                <input type="number" id="budget_min" name="budget_min" value="<?= (float)($profile['budget_min'] ?? 0) ?>" min="0" step="100">
            </div>
            <div class="form-group">
                <label for="budget_max">Budget max (EGP)</label>
                <input type="number" id="budget_max" name="budget_max" value="<?= (float)($profile['budget_max'] ?? 0) ?>" min="0" step="100">
            </div>
            <div class="form-group">
                <label for="cleanliness_level">Cleanliness</label>
                <select name="cleanliness_level" id="cleanliness_level">
                    <option value="low" <?= ($profile['cleanliness_level'] ?? '') === 'low' ? 'selected' : '' ?>>Low</option>
                    <option value="medium" <?= ($profile['cleanliness_level'] ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="high" <?= ($profile['cleanliness_level'] ?? '') === 'high' ? 'selected' : '' ?>>High</option>
                </select>
            </div>
            <div class="form-group">
                <label for="sleep_schedule">Sleep schedule</label>
                <select name="sleep_schedule" id="sleep_schedule">
                    <option value="early" <?= ($profile['sleep_schedule'] ?? '') === 'early' ? 'selected' : '' ?>>Early</option>
                    <option value="normal" <?= ($profile['sleep_schedule'] ?? '') === 'normal' ? 'selected' : '' ?>>Normal</option>
                    <option value="late" <?= ($profile['sleep_schedule'] ?? '') === 'late' ? 'selected' : '' ?>>Late</option>
                </select>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="smoking" value="1" <?= !empty($profile['smoking']) ? 'checked' : '' ?>> Smoking</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="show_public_profile" value="1" <?= !empty($profile['show_public_profile']) ? 'checked' : '' ?>> Show public profile to roommates</label>
            </div>
            <button type="submit" class="btn btn-primary">Save profile</button>
        </form>
    <?php else: ?>
        <p>Profile not found.</p>
    <?php endif; ?>
</section>
