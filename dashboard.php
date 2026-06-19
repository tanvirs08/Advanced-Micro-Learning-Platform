<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
if (is_content_manager()) {
    $adminStats = [
        'students' => fetch_one("SELECT COUNT(*) AS total FROM users WHERE role='student'")['total'] ?? 0,
        'courses' => fetch_one('SELECT COUNT(*) AS total FROM courses')['total'] ?? 0,
        'lessons' => fetch_one('SELECT COUNT(*) AS total FROM lessons')['total'] ?? 0,
        'results' => fetch_one('SELECT COUNT(*) AS total FROM quiz_results')['total'] ?? 0,
    ];
}
$enrolled = fetch_all('SELECT c.*, e.status, e.enrolled_at, e.completed_at FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.user_id=? ORDER BY e.enrolled_at DESC', [$user['id']]);
foreach ($enrolled as &$c) { $c['progress'] = course_progress($user['id'], $c['id']); $c['best_quiz'] = best_quiz_percentage($user['id'], $c['id']); }
$badges = fetch_all('SELECT b.*, ub.earned_at FROM user_badges ub JOIN badges b ON b.id=ub.badge_id WHERE ub.user_id=? ORDER BY ub.earned_at DESC LIMIT 5', [$user['id']]);
$results = fetch_all('SELECT qr.*, q.title AS quiz_title, c.title AS course_title FROM quiz_results qr JOIN quizzes q ON qr.quiz_id=q.id JOIN courses c ON q.course_id=c.id WHERE qr.user_id=? ORDER BY qr.submitted_at DESC LIMIT 5', [$user['id']]);
$recommended = recommendation_courses($user['id']);
$activities = fetch_all('SELECT * FROM activity_logs WHERE user_id=? ORDER BY created_at DESC LIMIT 6', [$user['id']]);
include __DIR__ . '/includes/header.php';
?>
<section class="dashboard-head">
    <div>
        <p class="eyebrow">Dashboard</p>
        <h1>Hello, <?= e($user['name']) ?> 👋</h1>
        <p>Role: <span class="pill"><?= e(ucfirst($user['role'])) ?></span> Skill Level: <span class="pill muted"><?= e($user['skill_level']) ?></span></p>
    </div>
    <?php if (is_content_manager()): ?><a class="btn" href="<?= e(app_url('admin/index.php')) ?>">Open Admin Panel</a><?php endif; ?>
</section>

<?php if (is_content_manager()): ?>
<section class="stats-grid">
    <div class="stat"><span><?= e($adminStats['students']) ?></span><p>Students</p></div>
    <div class="stat"><span><?= e($adminStats['courses']) ?></span><p>Courses</p></div>
    <div class="stat"><span><?= e($adminStats['lessons']) ?></span><p>Lessons</p></div>
    <div class="stat"><span><?= e($adminStats['results']) ?></span><p>Results</p></div>
</section>
<?php endif; ?>

<section class="grid-2">
    <div>
        <div class="section-head"><div><p class="eyebrow">My Courses</p><h2>Learning Progress</h2></div><a class="link" href="<?= e(app_url('courses.php')) ?>">Add course →</a></div>
        <div class="stack">
        <?php if (!$enrolled): ?><div class="empty">No enrolled course yet.</div><?php endif; ?>
        <?php foreach ($enrolled as $c): ?>
            <article class="card horizontal">
                <div class="course-cover small-cover" style="--cover: <?= e($c['cover_color']) ?>"><?= e(substr($c['title'],0,2)) ?></div>
                <div class="grow">
                    <h3><?= e($c['title']) ?></h3>
                    <div class="progress"><span style="width: <?= e($c['progress']) ?>%"></span></div>
                    <p><?= e($c['progress']) ?>% complete • Best Quiz: <?= e(number_format($c['best_quiz'],1)) ?>%</p>
                </div>
                <a class="btn small" href="<?= e(app_url('course.php?id=' . $c['id'])) ?>">Continue</a>
            </article>
        <?php endforeach; ?>
        </div>
    </div>
    <aside class="stack">
        <div class="card">
            <h3>Earned Badges</h3>
            <?php if (!$badges): ?><p>No badge yet. Complete lessons to earn badges.</p><?php endif; ?>
            <?php foreach ($badges as $b): ?><div class="badge-line"><span><?= e($b['icon']) ?></span><div><strong><?= e($b['name']) ?></strong><small><?= e(format_date($b['earned_at'])) ?></small></div></div><?php endforeach; ?>
            <a class="link" href="<?= e(app_url('badges.php')) ?>">View all badges →</a>
        </div>
        <div class="card">
            <h3>Recent Activity</h3>
            <?php foreach ($activities as $a): ?><p class="activity">• <?= e($a['message']) ?> <small><?= e(format_date($a['created_at'])) ?></small></p><?php endforeach; ?>
        </div>
    </aside>
</section>

<section class="section-head"><div><p class="eyebrow">Recommended</p><h2>Courses matched with your interest</h2></div></section>
<div class="course-grid compact">
<?php foreach ($recommended as $course): ?>
    <article class="card course-card">
        <div class="pill-row"><span class="pill"><?= e($course['category']) ?></span><span class="pill muted"><?= e($course['difficulty']) ?></span></div>
        <h3><?= e($course['title']) ?></h3>
        <p><?= e(substr($course['description'],0,100)) ?>...</p>
        <a class="btn small" href="<?= e(app_url('course.php?id='.$course['id'])) ?>">View</a>
    </article>
<?php endforeach; ?>
</div>

<section class="section-head"><div><p class="eyebrow">Quiz History</p><h2>Latest Results</h2></div></section>
<div class="list-card">
    <?php if (!$results): ?><div class="empty">No quiz result yet.</div><?php endif; ?>
    <?php foreach ($results as $r): ?>
        <div class="list-row"><div><strong><?= e($r['quiz_title']) ?></strong><p><?= e($r['course_title']) ?></p></div><span class="score <?= $r['passed'] ? 'pass':'fail' ?>"><?= e($r['percentage']) ?>%</span></div>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
