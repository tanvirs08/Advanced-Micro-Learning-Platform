<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect_to('dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $user = fetch_one('SELECT * FROM users WHERE email = ?', [$email]);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        flash('error', 'Invalid email or password.');
    } elseif ($user['status'] !== 'active') {
        flash('error', 'Your account is blocked. Please contact admin.');
    } else {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        activity('Logged in');
        flash('success', 'Login successful.');
        redirect_to('dashboard.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
    <form class="auth-card" method="post">
        <?= csrf_field() ?>
        <p class="eyebrow">Welcome Back</p>
        <h2>Login to MicroLearn Pro</h2>
        <label>Email<input type="email" name="email" required placeholder="admin@microlearn.com"></label>
        <label>Password<input type="password" name="password" required placeholder="admin123"></label>
        <button class="btn full" type="submit">Login</button>
        <div class="demo-box">
            <strong>Demo Accounts</strong><br>
            Admin: admin@microlearn.com / admin123<br>
            Instructor: guide@microlearn.com / guide123<br>
            Student: student@example.com / student123
        </div>
        <p class="center">New user? <a href="<?= e(app_url('register.php')) ?>">Create account</a></p>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
