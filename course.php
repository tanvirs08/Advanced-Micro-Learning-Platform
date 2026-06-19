<?php
require_once __DIR__ . '/includes/functions.php';
$course_id = (int)($_GET['id'] ?? 0);
$course = fetch_one('SELECT c.*, u.name AS creator FROM courses c LEFT JOIN users u ON c.created_by=u.id WHERE c.id = ? AND (c.is_published=1 OR ?)', [$course_id, is_content_manager() ? 1 : 0]);
if (!$course) { flash('error', 'Course not found.'); redirect_to('courses.php'); }
$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    require_login();
    $action = $_POST['action'] ?? '';
    if ($action === 'enroll') {
        execute_sql('INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?, ?)', [$user['id'], $course_id]);
        refresh_learning_rewards($user['id'], $course_id);
        activity('Enrolled in ' . $course['title']);
        flash('success', 'Course enrolled successfully.');
    } elseif ($action === 'bookmark') {
        execute_sql('INSERT IGNORE INTO bookmarks (user_id, course_id) VALUES (?, ?)', [$user['id'], $course_id]);
        flash('success', 'Course bookmarked.');
    } elseif ($action === 'unbookmark') {
        execute_sql('DELETE FROM bookmarks WHERE user_id=? AND course_id=?', [$user['id'], $course_id]);
        flash('success', 'Bookmark removed.');
    }
    redirect_to('course.php?id=' . $course_id);
}
$lessons = fetch_all('SELECT * FROM lessons WHERE course_id=? ORDER BY order_number ASC', [$course_id]);
$quiz = fetch_one('SELECT * FROM quizzes WHERE course_id=? ORDER BY id DESC LIMIT 1', [$course_id]);
$enrolled = $user ? is_enrolled($user['id'], $course_id) : false;
$progress = $user ? course_progress($user['id'], $course_id) : 0;
$isBookmarked = $user ? fetch_one('SELECT id FROM bookmarks WHERE user_id=? AND course_id=?', [$user['id'], $course_id]) !== null : false;
foreach ($lessons as &$l) { $l['done'] = $user ? (fetch_one('SELECT is_completed FROM progress WHERE user_id=? AND lesson_id=? AND is_completed=1', [$user['id'], $l['id']]) !== null) : false; }
include __DIR__ . '/includes/header.php';
?>
<section class="course-hero card">
    <div class="course-cover big-cover" style="--cover: <?= e($course['cover_color']) ?>"><?= e(substr($course['title'],0,2)) ?></div>
    <div class="grow">
        <div class="pill-row"><span class="pill"><?= e($course['category']) ?></span><span class="pill muted"><?= e($course['difficulty']) ?></span><span class="pill muted"><?= e($course['target_stream']) ?></span></div>
        <h1><?= e($course['title']) ?></h1>
        <p><?= e($course['description']) ?></p>
        <div class="meta"><span>⏱ <?= e($course['duration']) ?></span><span>👤 <?= e($course['creator'] ?? 'Admin') ?></span><span>📚 <?= count($lessons) ?> lessons</span></div>
        <?php if ($user): ?>
            <div class="progress"><span style="width: <?= e($progress) ?>%"></span></div><small><?= e($progress) ?>% completed</small>
        <?php endif; ?>
    </div>
    <div class="course-actions">
        <?php if (!$user): ?>
            <a class="btn" href="<?= e(app_url('login.php')) ?>">Login to Enroll</a>
        <?php elseif (!$enrolled && !is_content_manager()): ?>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="enroll"><button class="btn" type="submit">Enroll Course</button></form>
        <?php else: ?>
            <span class="pill success">Enrolled</span>
            <?php if ($progress >= 100): ?><a class="btn ghost" href="<?= e(app_url('certificate.php?course_id=' . $course_id)) ?>">Certificate</a><?php endif; ?>
        <?php endif; ?>
        <?php if ($user): ?>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $isBookmarked ? 'unbookmark' : 'bookmark' ?>"><button class="btn ghost" type="submit"><?= $isBookmarked ? 'Remove Bookmark' : 'Bookmark' ?></button></form>
        <?php endif; ?>
    </div>
</section>

<section class="grid-2">
    <div>
        <div class="section-head"><div><p class="eyebrow">Lessons</p><h2>Course content</h2></div></div>
        <div class="stack">
        <?php foreach ($lessons as $l): ?>
            <article class="card lesson-row">
                <span class="lesson-no"><?= e($l['order_number']) ?></span>
                <div class="grow"><h3><?= e($l['title']) ?> <?= $l['done'] ? '✅' : '' ?></h3><p><?= e($l['estimated_minutes']) ?> min • <?= e(substr(strip_tags($l['content']),0,95)) ?>...</p></div>
                <?php if ($enrolled || is_content_manager()): ?><a class="btn small" href="<?= e(app_url('lesson.php?id=' . $l['id'])) ?>">Open</a><?php else: ?><span class="pill muted">Enroll first</span><?php endif; ?>
            </article>
        <?php endforeach; ?>
        </div>
    </div>
    <aside class="stack">
        <div class="card"><h3>Learning Objectives</h3><p><?= nl2br(e($course['objectives'])) ?></p></div>
        <?php if ($quiz): ?><div class="card"><h3>Course Quiz</h3><p><?= e($quiz['title']) ?></p><p>Pass Mark: <?= e($quiz['pass_mark']) ?>%</p><?php if ($enrolled || is_content_manager()): ?><a class="btn full" href="<?= e(app_url('quiz.php?id=' . $quiz['id'])) ?>">Take Quiz</a><?php endif; ?></div><?php endif; ?>
        <?php if ($course['external_link']): ?><div class="card"><h3>External Resource</h3><a class="link" target="_blank" href="<?= e($course['external_link']) ?>">Open Resource →</a></div><?php endif; ?>
    </aside>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
