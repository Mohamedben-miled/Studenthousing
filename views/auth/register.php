<div class="auth-box">
    <h1>Sign up</h1>
    <form method="post" action="/register">
        <?= \App\Helpers\csrf_field() ?>
        <div class="form-group">
            <label>I am</label>
            <select name="role" id="role">
                <option value="student">Student</option>
                <option value="owner">Owner</option>
            </select>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        <div id="student-fields">
            <div class="form-group">
                <label for="first_name">First name</label>
                <input type="text" id="first_name" name="first_name">
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select name="gender" id="gender">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" min="16" max="99" value="20">
            </div>
            <div class="form-group">
                <label for="origin_city">Origin city</label>
                <input type="text" id="origin_city" name="origin_city">
            </div>
            <div class="form-group">
                <label for="governorate">Governorate</label>
                <input type="text" id="governorate" name="governorate">
            </div>
            <div class="form-group">
                <label for="budget_min">Budget min (EGP)</label>
                <input type="number" id="budget_min" name="budget_min" min="0" step="100" value="0">
            </div>
            <div class="form-group">
                <label for="budget_max">Budget max (EGP)</label>
                <input type="number" id="budget_max" name="budget_max" min="0" step="100" value="0">
            </div>
            <div class="form-group">
                <label for="cleanliness_level">Cleanliness</label>
                <select name="cleanliness_level" id="cleanliness_level">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>
            <div class="form-group">
                <label for="sleep_schedule">Sleep schedule</label>
                <select name="sleep_schedule" id="sleep_schedule">
                    <option value="early">Early</option>
                    <option value="normal" selected>Normal</option>
                    <option value="late">Late</option>
                </select>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="smoking" value="1"> Smoking</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="show_public_profile" value="1" checked> Show public profile to roommates</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Sign up</button>
    </form>
    <p class="mt-2"><a href="/login">Already have an account?</a></p>
</div>
<script>
(function(){
    var role = document.getElementById('role');
    var studentFields = document.getElementById('student-fields');
    function toggle() {
        studentFields.style.display = role.value === 'student' ? 'block' : 'none';
    }
    role.addEventListener('change', toggle);
    toggle();
})();
</script>
