<?php
require_once __DIR__ . '/../includes/functions.php';
require_roles(['admin','instructor']);
$courses = fetch_all('SELECT id, title FROM courses ORDER BY title');
$quizzes = fetch_all('SELECT q.*, c.title AS course_title, (SELECT COUNT(*) FROM questions WHERE quiz_id=q.id) AS question_count FROM quizzes q JOIN courses c ON c.id=q.course_id ORDER BY q.id DESC');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $courseId=(int)($_POST['course_id']??0); $title=trim($_POST['title']??''); $pass=(float)($_POST['pass_mark']??60); $time=(int)($_POST['time_limit_minutes']??10);
    if ($courseId && $title) { $qid=insert_sql('INSERT INTO quizzes (course_id,title,pass_mark,time_limit_minutes) VALUES (?,?,?,?)', [$courseId,$title,$pass,$time]); flash('success','Quiz created. Now add questions.'); redirect_to('admin/question_form.php?quiz_id='.$qid); }
    else flash('error','Please fill all required fields.');
}
include __DIR__ . '/../includes/header.php';
?>
<section class="grid-2"><form class="card" method="post"><?= csrf_field() ?><p class="eyebrow">Quiz</p><h2>Create Quiz</h2>
<label>Course<select name="course_id" required><option value="">Select course</option><?php foreach($courses as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['title']) ?></option><?php endforeach; ?></select></label>
<label>Quiz Title<input name="title" required></label><div class="form-grid"><label>Pass Mark %<input type="number" step="0.1" name="pass_mark" value="60"></label><label>Time Limit<input type="number" name="time_limit_minutes" value="10"></label></div><button class="btn full" type="submit">Create Quiz</button></form>
<div class="card"><h2>Existing Quizzes</h2><?php foreach($quizzes as $q): ?><div class="list-row"><div><strong><?= e($q['title']) ?></strong><p><?= e($q['course_title']) ?> • <?= e($q['question_count']) ?> questions</p></div><a class="btn small" href="<?= e(app_url('admin/question_form.php?quiz_id='.$q['id'])) ?>">Add Question</a></div><?php endforeach; ?></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
