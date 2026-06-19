<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect_to('dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $interests = trim($_POST['interests'] ?? 'General');
    $skill = $_POST['skill_level'] ?? 'Beginner';
    if (!$name || !$email || !$password) {
        flash('error', 'Please fill all required fields.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Please enter a valid email address.');
    } elseif (strlen($password) < 6) {
        flash('error', 'Password must be at least 6 characters.');
    } elseif ($password !== $confirm) {
        flash('error', 'Passwords do not match.');
    } else {
        try {
            insert_sql('INSERT INTO users (name, email, password_hash, role, interests, skill_level) VALUES (?, ?, ?, ?, ?, ?)', [$name, $email, password_hash($password, PASSWORD_DEFAULT), 'student', $interests, $skill]);
            flash('success', 'Registration successful. Please login.');
            redirect_to('login.php');
        } catch (PDOException $e) {
            flash('error', 'Email already exists or database error occurred.');
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
    <form class="auth-card" method="post">
        <?= csrf_field() ?>
        <p class="eyebrow">Student Registration</p>
        <h2>Create your learning account</h2>
        <label>Name<input name="name" required placeholder="Your full name"></label>
        <label>Email<input type="email" name="email" required placeholder="you@example.com"></label>
        <label>Password<input type="password" name="password" required placeholder="Minimum 6 characters"></label>
        <label>Confirm Password<input type="password" name="confirm_password" required></label>
        <label>Interests<input name="interests" placeholder="Programming, Web, Data"></label>
        <label>Skill Level
            <select name="skill_level">
                <option>Beginner</option><option>Intermediate</option><option>Advanced</option>
            </select>
        </label>
        <button class="btn full" type="submit">Register</button>
        <p class="center">Already have account? <a href="<?= e(app_url('login.php')) ?>">Login</a></p>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
