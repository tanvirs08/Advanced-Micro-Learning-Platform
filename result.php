<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
$id = (int)($_GET['id'] ?? 0);
$result = fetch_one('SELECT qr.*, q.title AS quiz_title, q.pass_mark, c.title AS course_title, c.id AS course_id FROM quiz_results qr JOIN quizzes q ON q.id=qr.quiz_id JOIN courses c ON c.id=q.course_id WHERE qr.id=? AND qr.user_id=?', [$id, $user['id']]);
if (!$result) { flash('error', 'Result not found.'); redirect_to('dashboard.php'); }
include __DIR__ . '/includes/header.php';
?>
<section class="result-card card <?= $result['passed'] ? 'passed':'failed' ?>">
    <p class="eyebrow">Quiz Result</p>
    <h1><?= e($result['quiz_title']) ?></h1>
    <div class="result-score"><?= e($result['percentage']) ?>%</div>
    <p><?= $result['passed'] ? 'Congratulations! You passed the quiz.' : 'You did not pass yet. Review lessons and try again.' ?></p>
    <div class="stats-grid small-stats">
        <div class="stat"><span><?= e($result['score']) ?></span><p>Score</p></div>
        <div class="stat"><span><?= e($result['total_points']) ?></span><p>Total Points</p></div>
        <div class="stat"><span><?= e($result['total_questions']) ?></span><p>Questions</p></div>
        <div class="stat"><span><?= e($result['pass_mark']) ?>%</span><p>Pass Mark</p></div>
    </div>
    <div class="actions center"><a class="btn" href="<?= e(app_url('course.php?id=' . $result['course_id'])) ?>">Back to Course</a><a class="btn ghost" href="<?= e(app_url('dashboard.php')) ?>">Dashboard</a></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
