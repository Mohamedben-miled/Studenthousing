<div class="auth-box">
    <h1>Log in</h1>
    <?php if (!empty($error)): ?>
        <div class="error"><?= \App\Helpers\e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="/login">
        <?= \App\Helpers\csrf_field() ?>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?= \App\Helpers\e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Log in</button>
    </form>
    <p class="mt-2"><a href="/register">Create an account</a></p>
</div>
