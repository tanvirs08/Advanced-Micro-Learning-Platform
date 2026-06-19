<?php
require_once __DIR__ . '/../includes/functions.php';
require_roles(['admin','instructor']);
$id = (int)($_GET['id'] ?? 0);
$lesson = $id ? fetch_one('SELECT * FROM lessons WHERE id=?', [$id]) : null;
$courses = fetch_all('SELECT id, title FROM courses ORDER BY title');
$selectedCourse = (int)($_GET['course_id'] ?? ($lesson['course_id'] ?? 0));
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $courseId=(int)($_POST['course_id']??0); $title=trim($_POST['title']??''); $content=trim($_POST['content']??''); $key=trim($_POST['key_points']??''); $video=trim($_POST['video_url']??''); $res=trim($_POST['resource_link']??''); $order=(int)($_POST['order_number']??1); $min=(int)($_POST['estimated_minutes']??8);
    if (!$courseId || !$title || !$content || !$key) flash('error','Please fill all required fields.');
    else { if ($id) execute_sql('UPDATE lessons SET course_id=?, title=?, content=?, key_points=?, video_url=?, resource_link=?, order_number=?, estimated_minutes=? WHERE id=?', [$courseId,$title,$content,$key,$video,$res,$order,$min,$id]); else insert_sql('INSERT INTO lessons (course_id,title,content,key_points,video_url,resource_link,order_number,estimated_minutes) VALUES (?,?,?,?,?,?,?,?)', [$courseId,$title,$content,$key,$video,$res,$order,$min]); flash('success','Lesson saved successfully.'); redirect_to('admin/courses.php'); }
}
include __DIR__ . '/../includes/header.php';
?>
<div class="auth-wrap"><form class="auth-card wide" method="post"><?= csrf_field() ?><p class="eyebrow">Lesson Form</p><h2><?= $lesson?'Edit':'Add' ?> Lesson</h2>
<label>Course<select name="course_id" required><option value="">Select course</option><?php foreach($courses as $c): ?><option value="<?= e($c['id']) ?>" <?= $selectedCourse==$c['id']?'selected':'' ?>><?= e($c['title']) ?></option><?php endforeach; ?></select></label>
<label>Title<input name="title" required value="<?= e($lesson['title'] ?? '') ?>"></label>
<label>Content<textarea name="content" rows="8" required><?= e($lesson['content'] ?? '') ?></textarea></label>
<label>Key Points <small>Separate by | symbol</small><textarea name="key_points" rows="4" required><?= e($lesson['key_points'] ?? '') ?></textarea></label>
<div class="form-grid"><label>Video URL<input name="video_url" value="<?= e($lesson['video_url'] ?? '') ?>"></label><label>Resource Link<input name="resource_link" value="<?= e($lesson['resource_link'] ?? '') ?>"></label></div>
<div class="form-grid"><label>Order Number<input type="number" name="order_number" value="<?= e($lesson['order_number'] ?? 1) ?>"></label><label>Estimated Minutes<input type="number" name="estimated_minutes" value="<?= e($lesson['estimated_minutes'] ?? 8) ?>"></label></div>
<button class="btn full" type="submit">Save Lesson</button></form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
