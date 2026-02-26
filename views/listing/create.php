<div class="auth-box" style="max-width: 520px;">
    <h1>Create listing</h1>
    <form method="post" action="/listings">
        <?= \App\Helpers\csrf_field() ?>
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" required></textarea>
        </div>
        <div class="form-group">
            <label for="university_id">University</label>
            <select id="university_id" name="university_id" required>
                <option value="">Select university</option>
                <?php foreach ($universities as $u): ?>
                    <option value="<?= (int)$u['id'] ?>"><?= \App\Helpers\e($u['name']) ?> (<?= \App\Helpers\e($u['city']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="price">Price (EGP/month)</label>
            <input type="number" id="price" name="price" required min="0" step="100">
        </div>
        <div class="form-group">
            <label for="total_spots">Total spots</label>
            <input type="number" id="total_spots" name="total_spots" required min="1" value="2">
        </div>
        <div class="form-group">
            <label for="allowed_gender">Allowed gender</label>
            <select id="allowed_gender" name="allowed_gender">
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="mixed" selected>Mixed</option>
            </select>
        </div>
        <div class="form-group">
            <label for="room_type">Room type</label>
            <select id="room_type" name="room_type">
                <option value="single">Single</option>
                <option value="shared" selected>Shared</option>
                <option value="apartment">Apartment</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Create listing</button>
    </form>
</div>
