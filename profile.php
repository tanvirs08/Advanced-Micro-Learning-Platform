<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $interests = trim($_POST['interests'] ?? '');
    $skill = $_POST['skill_level'] ?? 'Beginner';
    $newPass = $_POST['new_password'] ?? '';
    if ($name) {
        if ($newPass) {
            if (strlen($newPass) < 6) flash('error', 'New password must be at least 6 characters.');
            else execute_sql('UPDATE users SET name=?, interests=?, skill_level=?, password_hash=? WHERE id=?', [$name, $interests, $skill, password_hash($newPass, PASSWORD_DEFAULT), $user['id']]);
        } else {
            execute_sql('UPDATE users SET name=?, interests=?, skill_level=? WHERE id=?', [$name, $interests, $skill, $user['id']]);
        }
        flash('success', 'Profile updated.');
        redirect_to('profile.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
    <form class="auth-card wide" method="post">
        <?= csrf_field() ?>
        <p class="eyebrow">Profile</p><h2>Update Learning Preference</h2>
        <label>Name<input name="name" value="<?= e($user['name']) ?>" required></label>
        <label>Email<input value="<?= e($user['email']) ?>" disabled></label>
        <label>Interests<input name="interests" value="<?= e($user['interests']) ?>"></label>
        <label>Skill Level<select name="skill_level"><?php foreach(['Beginner','Intermediate','Advanced'] as $s): ?><option <?= $user['skill_level']===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
        <label>New Password <small>(optional)</small><input type="password" name="new_password"></label>
        <button class="btn full" type="submit">Save Changes</button>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
