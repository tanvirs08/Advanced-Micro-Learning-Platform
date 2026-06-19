<?php
require_once __DIR__ . '/../includes/functions.php';
require_roles(['admin','instructor']);
$id = (int)($_GET['id'] ?? 0);
$course = $id ? fetch_one('SELECT * FROM courses WHERE id=?', [$id]) : null;
if ($id && !$course) { flash('error', 'Course not found.'); redirect_to('admin/courses.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $title=trim($_POST['title']??''); $category=trim($_POST['category']??''); $description=trim($_POST['description']??''); $objectives=trim($_POST['objectives']??'');
    $duration=trim($_POST['duration']??''); $external=trim($_POST['external_link']??''); $stream=$_POST['target_stream']??'General'; $difficulty=$_POST['difficulty']??'Beginner'; $color=trim($_POST['cover_color']??'#2563eb'); $published=isset($_POST['is_published'])?1:0;
    if (!$title || !$category || !$description || !$duration) flash('error','Please fill all required fields.');
    else {
        if ($id) execute_sql('UPDATE courses SET title=?, slug=?, category=?, target_stream=?, difficulty=?, description=?, objectives=?, duration=?, external_link=?, cover_color=?, is_published=? WHERE id=?', [$title, slugify($title), $category, $stream, $difficulty, $description, $objectives, $duration, $external, $color, $published, $id]);
        else $id = insert_sql('INSERT INTO courses (title, slug, category, target_stream, difficulty, description, objectives, duration, external_link, cover_color, created_by, is_published) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [$title, slugify($title), $category, $stream, $difficulty, $description, $objectives, $duration, $external, $color, current_user()['id'], $published]);
        flash('success','Course saved successfully.'); redirect_to('admin/courses.php');
    }
}
include __DIR__ . '/../includes/header.php';
?>
<div class="auth-wrap"><form class="auth-card wide" method="post"><?= csrf_field() ?><p class="eyebrow">Course Form</p><h2><?= $course?'Edit':'Add' ?> Course</h2>
<label>Title<input name="title" required value="<?= e($course['title'] ?? '') ?>"></label>
<div class="form-grid"><label>Category<input name="category" required value="<?= e($course['category'] ?? '') ?>"></label><label>Duration<input name="duration" required value="<?= e($course['duration'] ?? '') ?>"></label></div>
<div class="form-grid"><label>Stream<select name="target_stream"><?php foreach(['Science','Commerce','Arts','General'] as $s): ?><option <?= ($course['target_stream']??'General')===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></label><label>Difficulty<select name="difficulty"><?php foreach(['Beginner','Intermediate','Advanced'] as $d): ?><option <?= ($course['difficulty']??'Beginner')===$d?'selected':'' ?>><?= e($d) ?></option><?php endforeach; ?></select></label></div>
<label>Description<textarea name="description" rows="5" required><?= e($course['description'] ?? '') ?></textarea></label>
<label>Objectives<textarea name="objectives" rows="4"><?= e($course['objectives'] ?? '') ?></textarea></label>
<div class="form-grid"><label>External Link<input name="external_link" value="<?= e($course['external_link'] ?? '') ?>"></label><label>Cover Color<input type="color" name="cover_color" value="<?= e($course['cover_color'] ?? '#2563eb') ?>"></label></div>
<label class="check"><input type="checkbox" name="is_published" <?= ($course['is_published'] ?? 1) ? 'checked' : '' ?>> Published</label>
<button class="btn full" type="submit">Save Course</button></form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
