<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
$quiz_id = (int)($_GET['id'] ?? 0);
$quiz = fetch_one('SELECT q.*, c.title AS course_title, c.id AS course_id FROM quizzes q JOIN courses c ON c.id=q.course_id WHERE q.id=?', [$quiz_id]);
if (!$quiz) { flash('error', 'Quiz not found.'); redirect_to('courses.php'); }
if (!is_content_manager() && !is_enrolled($user['id'], $quiz['course_id'])) {
    flash('error', 'Please enroll in the course first.'); redirect_to('course.php?id=' . $quiz['course_id']);
}
$questions = fetch_all('SELECT * FROM questions WHERE quiz_id=? ORDER BY id ASC', [$quiz_id]);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $score = 0; $totalPoints = 0; $totalQuestions = count($questions);
    foreach ($questions as $q) {
        $totalPoints += (int)$q['points'];
        $answer = $_POST['question_' . $q['id']] ?? '';
        if ($answer === $q['correct_option']) $score += (int)$q['points'];
    }
    $percentage = $totalPoints > 0 ? round(($score / $totalPoints) * 100, 2) : 0;
    $passed = $percentage >= (float)$quiz['pass_mark'] ? 1 : 0;
    $resultId = insert_sql('INSERT INTO quiz_results (user_id, quiz_id, score, total_points, total_questions, percentage, passed) VALUES (?, ?, ?, ?, ?, ?, ?)', [$user['id'], $quiz_id, $score, $totalPoints, $totalQuestions, $percentage, $passed]);
    if ($percentage >= 80) award_badge($user['id'], 'Quiz Master');
    activity('Submitted quiz: ' . $quiz['title']);
    flash('success', 'Quiz submitted successfully.');
    redirect_to('result.php?id=' . $resultId);
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-title"><p class="eyebrow"><?= e($quiz['course_title']) ?></p><h1><?= e($quiz['title']) ?></h1><p>Pass Mark: <?= e($quiz['pass_mark']) ?>% • Time: <?= e($quiz['time_limit_minutes']) ?> minutes</p></section>
<form class="quiz-form" method="post">
    <?= csrf_field() ?>
    <?php foreach ($questions as $i => $q): ?>
        <div class="card question-card">
            <h3><?= $i+1 ?>. <?= e($q['question_text']) ?></h3>
            <?php foreach (['A'=>'option_a','B'=>'option_b','C'=>'option_c','D'=>'option_d'] as $key=>$field): ?>
                <label class="option"><input type="radio" name="question_<?= e($q['id']) ?>" value="<?= e($key) ?>" required> <span><?= e($key) ?>. <?= e($q[$field]) ?></span></label>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
    <button class="btn" type="submit">Submit Quiz</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
