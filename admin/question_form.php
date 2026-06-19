<?php
require_once __DIR__ . '/../includes/functions.php';
require_roles(['admin','instructor']);
$quiz_id = (int)($_GET['quiz_id'] ?? 0);
$quiz = fetch_one('SELECT q.*, c.title AS course_title FROM quizzes q JOIN courses c ON c.id=q.course_id WHERE q.id=?', [$quiz_id]);
if (!$quiz) { flash('error','Quiz not found.'); redirect_to('admin/quiz_form.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $fields = ['question_text','option_a','option_b','option_c','option_d','correct_option','explanation'];
    $data=[]; foreach($fields as $f) $data[$f]=trim($_POST[$f]??''); $points=(int)($_POST['points']??1);
    if (!$data['question_text'] || !$data['option_a'] || !$data['option_b'] || !$data['option_c'] || !$data['option_d']) flash('error','Please fill all required fields.');
    else { insert_sql('INSERT INTO questions (quiz_id,question_text,option_a,option_b,option_c,option_d,correct_option,explanation,points) VALUES (?,?,?,?,?,?,?,?,?)', [$quiz_id,$data['question_text'],$data['option_a'],$data['option_b'],$data['option_c'],$data['option_d'],$data['correct_option'],$data['explanation'],$points]); flash('success','Question added.'); redirect_to('admin/question_form.php?quiz_id='.$quiz_id); }
}
$questions = fetch_all('SELECT * FROM questions WHERE quiz_id=? ORDER BY id DESC', [$quiz_id]);
include __DIR__ . '/../includes/header.php';
?>
<section class="grid-2"><form class="card" method="post"><?= csrf_field() ?><p class="eyebrow"><?= e($quiz['course_title']) ?></p><h2>Add Question to <?= e($quiz['title']) ?></h2>
<label>Question<textarea name="question_text" rows="3" required></textarea></label><div class="form-grid"><label>Option A<input name="option_a" required></label><label>Option B<input name="option_b" required></label><label>Option C<input name="option_c" required></label><label>Option D<input name="option_d" required></label></div>
<div class="form-grid"><label>Correct Option<select name="correct_option"><option>A</option><option>B</option><option>C</option><option>D</option></select></label><label>Points<input type="number" name="points" value="1"></label></div><label>Explanation<textarea name="explanation" rows="3"></textarea></label><button class="btn full" type="submit">Add Question</button></form>
<div class="card"><h2>Questions</h2><?php foreach($questions as $q): ?><div class="question-mini"><strong><?= e($q['question_text']) ?></strong><p>Correct: <?= e($q['correct_option']) ?> • Points: <?= e($q['points']) ?></p></div><?php endforeach; ?></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
