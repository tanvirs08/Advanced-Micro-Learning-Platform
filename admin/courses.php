<?php
require_once __DIR__ . '/../includes/functions.php';
require_roles(['admin','instructor']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'toggle' && $id) {
        execute_sql('UPDATE courses SET is_published = IF(is_published=1,0,1) WHERE id=?', [$id]);
        flash('success', 'Course publish status updated.');
    } elseif ($action === 'delete' && $id && user_role()==='admin') {
        execute_sql('DELETE FROM courses WHERE id=?', [$id]);
        flash('success', 'Course deleted.');
    }
    redirect_to('admin/courses.php');
}
$courses = fetch_all('SELECT c.*, u.name AS creator, (SELECT COUNT(*) FROM lessons WHERE course_id=c.id) AS lesson_count FROM courses c LEFT JOIN users u ON u.id=c.created_by ORDER BY c.created_at DESC');
include __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-head"><div><p class="eyebrow">Admin</p><h1>Manage Courses</h1></div><a class="btn" href="<?= e(app_url('admin/course_form.php')) ?>">+ Add Course</a></section>
<nav class="admin-tabs"><a href="<?= e(app_url('admin/index.php')) ?>">Overview</a><a href="<?= e(app_url('admin/lesson_form.php')) ?>">Add Lesson</a><a href="<?= e(app_url('admin/quiz_form.php')) ?>">Add Quiz</a></nav>
<div class="list-card">
<?php foreach($courses as $c): ?>
    <div class="list-row admin-row">
        <div><strong><?= e($c['title']) ?></strong><p><?= e($c['category']) ?> • <?= e($c['difficulty']) ?> • <?= e($c['lesson_count']) ?> lessons • <?= $c['is_published']?'Published':'Draft' ?></p></div>
        <div class="actions"><a class="btn small ghost" href="<?= e(app_url('admin/course_form.php?id='.$c['id'])) ?>">Edit</a><a class="btn small ghost" href="<?= e(app_url('admin/lesson_form.php?course_id='.$c['id'])) ?>">Lesson</a><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($c['id']) ?>"><input type="hidden" name="action" value="toggle"><button class="btn small" type="submit">Toggle</button></form><?php if(user_role()==='admin'): ?><form method="post" onsubmit="return confirm('Delete this course?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($c['id']) ?>"><input type="hidden" name="action" value="delete"><button class="btn small danger" type="submit">Delete</button></form><?php endif; ?></div>
    </div>
<?php endforeach; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
