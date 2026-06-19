<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
$lesson_id = (int)($_GET['id'] ?? 0);
$lesson = fetch_one('SELECT l.*, c.title AS course_title, c.id AS course_id FROM lessons l JOIN courses c ON c.id=l.course_id WHERE l.id=?', [$lesson_id]);
if (!$lesson) { flash('error', 'Lesson not found.'); redirect_to('courses.php'); }
if (!is_content_manager() && !is_enrolled($user['id'], $lesson['course_id'])) {
    flash('error', 'Please enroll in the course first.');
    redirect_to('course.php?id=' . $lesson['course_id']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'complete') {
        execute_sql('INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?, ?)', [$user['id'], $lesson['course_id']]);
        execute_sql('INSERT INTO progress (user_id, lesson_id, is_completed, completed_at) VALUES (?, ?, 1, NOW()) ON DUPLICATE KEY UPDATE is_completed=1, completed_at=NOW()', [$user['id'], $lesson_id]);
        refresh_learning_rewards($user['id'], (int)$lesson['course_id']);
        activity('Completed lesson: ' . $lesson['title']);
        flash('success', 'Lesson marked as complete.');
    } elseif ($action === 'note') {
        $note = trim($_POST['note'] ?? '');
        execute_sql('INSERT INTO lesson_notes (user_id, lesson_id, note) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE note=VALUES(note), updated_at=NOW()', [$user['id'], $lesson_id, $note]);
        flash('success', 'Private note saved.');
    } elseif ($action === 'comment') {
        $comment = trim($_POST['comment'] ?? '');
        if ($comment) {
            execute_sql('INSERT INTO lesson_comments (lesson_id, user_id, comment) VALUES (?, ?, ?)', [$lesson_id, $user['id'], $comment]);
            flash('success', 'Comment posted.');
        }
    }
    redirect_to('lesson.php?id=' . $lesson_id);
}
$isDone = fetch_one('SELECT id FROM progress WHERE user_id=? AND lesson_id=? AND is_completed=1', [$user['id'], $lesson_id]) !== null;
$keyPoints = array_filter(array_map('trim', explode('|', $lesson['key_points'])));
$note = fetch_one('SELECT note FROM lesson_notes WHERE user_id=? AND lesson_id=?', [$user['id'], $lesson_id]);
$comments = fetch_all('SELECT lc.*, u.name, u.role FROM lesson_comments lc JOIN users u ON u.id=lc.user_id WHERE lc.lesson_id=? ORDER BY lc.created_at DESC', [$lesson_id]);
include __DIR__ . '/includes/header.php';
?>
<a class="link" href="<?= e(app_url('course.php?id=' . $lesson['course_id'])) ?>">← Back to course</a>
<section class="grid-2 lesson-layout">
    <article class="card lesson-content">
        <p class="eyebrow"><?= e($lesson['course_title']) ?></p>
        <h1><?= e($lesson['title']) ?></h1>
        <div class="meta"><span>⏱ <?= e($lesson['estimated_minutes']) ?> min</span><span><?= $isDone ? '✅ Completed' : '🟡 In Progress' ?></span></div>
        <?php if ($lesson['video_url']): ?><div class="video-box"><a target="_blank" href="<?= e($lesson['video_url']) ?>">Watch video/resource</a></div><?php endif; ?>
        <p class="lesson-text"><?= nl2br(e($lesson['content'])) ?></p>
        <h3>Key Points</h3>
        <ul class="check-list"><?php foreach ($keyPoints as $point): ?><li><?= e($point) ?></li><?php endforeach; ?></ul>
        <?php if ($lesson['resource_link']): ?><a class="btn ghost" target="_blank" href="<?= e($lesson['resource_link']) ?>">Open Extra Resource</a><?php endif; ?>
        <?php if (!$isDone): ?><form method="post" class="mt"><?= csrf_field() ?><input type="hidden" name="action" value="complete"><button class="btn" type="submit">Mark as Complete</button></form><?php endif; ?>
    </article>
    <aside class="stack">
        <form class="card" method="post">
            <?= csrf_field() ?><input type="hidden" name="action" value="note">
            <h3>Private Notes</h3>
            <textarea name="note" rows="7" placeholder="Write your personal note..."> <?= e($note['note'] ?? '') ?></textarea>
            <button class="btn full" type="submit">Save Note</button>
        </form>
        <div class="card">
            <h3>Discussion</h3>
            <form method="post" class="comment-form"><?= csrf_field() ?><input type="hidden" name="action" value="comment"><textarea name="comment" rows="3" placeholder="Ask a question or share idea..."></textarea><button class="btn small" type="submit">Post</button></form>
            <div class="comments">
                <?php if (!$comments): ?><p>No discussion yet.</p><?php endif; ?>
                <?php foreach ($comments as $c): ?><div class="comment"><strong><?= e($c['name']) ?> <small><?= e($c['role']) ?></small></strong><p><?= e($c['comment']) ?></p><small><?= e(format_date($c['created_at'])) ?></small></div><?php endforeach; ?>
            </div>
        </div>
    </aside>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
