<?php
require_once __DIR__ . '/../includes/functions.php';
require_roles(['admin','instructor']);
$stats = [
    'students' => fetch_one("SELECT COUNT(*) AS total FROM users WHERE role='student'")['total'] ?? 0,
    'courses' => fetch_one('SELECT COUNT(*) AS total FROM courses')['total'] ?? 0,
    'lessons' => fetch_one('SELECT COUNT(*) AS total FROM lessons')['total'] ?? 0,
    'quizzes' => fetch_one('SELECT COUNT(*) AS total FROM quizzes')['total'] ?? 0,
];
$courses = fetch_all('SELECT c.*, u.name AS creator FROM courses c LEFT JOIN users u ON c.created_by=u.id ORDER BY c.created_at DESC LIMIT 8');
$logs = fetch_all('SELECT al.*, u.name FROM activity_logs al JOIN users u ON u.id=al.user_id ORDER BY al.created_at DESC LIMIT 8');
include __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-head"><div><p class="eyebrow">Admin Panel</p><h1>Content Management Dashboard</h1></div><a class="btn" href="<?= e(app_url('admin/course_form.php')) ?>">+ Add Course</a></section>
<nav class="admin-tabs"><a href="<?= e(app_url('admin/index.php')) ?>">Overview</a><a href="<?= e(app_url('admin/courses.php')) ?>">Courses</a><a href="<?= e(app_url('admin/lesson_form.php')) ?>">Lessons</a><a href="<?= e(app_url('admin/quiz_form.php')) ?>">Quizzes</a><a href="<?= e(app_url('admin/announcements.php')) ?>">Announcements</a><?php if(user_role()==='admin'): ?><a href="<?= e(app_url('admin/users.php')) ?>">Users</a><?php endif; ?></nav>
<section class="stats-grid"><div class="stat"><span><?= e($stats['students']) ?></span><p>Students</p></div><div class="stat"><span><?= e($stats['courses']) ?></span><p>Courses</p></div><div class="stat"><span><?= e($stats['lessons']) ?></span><p>Lessons</p></div><div class="stat"><span><?= e($stats['quizzes']) ?></span><p>Quizzes</p></div></section>
<section class="grid-2">
    <div class="card"><h3>Recent Courses</h3><?php foreach($courses as $c): ?><div class="list-row"><div><strong><?= e($c['title']) ?></strong><p><?= e($c['category']) ?> • <?= e($c['difficulty']) ?></p></div><a class="btn small ghost" href="<?= e(app_url('admin/course_form.php?id='.$c['id'])) ?>">Edit</a></div><?php endforeach; ?></div>
    <div class="card"><h3>Activity Log</h3><?php foreach($logs as $l): ?><p class="activity">• <?= e($l['name']) ?>: <?= e($l['message']) ?> <small><?= e(format_date($l['created_at'])) ?></small></p><?php endforeach; ?></div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
