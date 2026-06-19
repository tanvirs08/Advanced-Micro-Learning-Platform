<?php
require_once __DIR__ . '/includes/functions.php';
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$difficulty = trim($_GET['difficulty'] ?? '');
$stream = trim($_GET['stream'] ?? '');
$sql = 'SELECT c.*, u.name AS creator FROM courses c LEFT JOIN users u ON c.created_by = u.id WHERE c.is_published = 1';
$params = [];
if ($q) { $sql .= ' AND (c.title LIKE ? OR c.description LIKE ? OR c.category LIKE ?)'; $like = "%$q%"; $params = array_merge($params, [$like, $like, $like]); }
if ($category) { $sql .= ' AND c.category = ?'; $params[] = $category; }
if ($difficulty) { $sql .= ' AND c.difficulty = ?'; $params[] = $difficulty; }
if ($stream) { $sql .= ' AND c.target_stream = ?'; $params[] = $stream; }
$sql .= ' ORDER BY c.created_at DESC';
$courses = fetch_all($sql, $params);
$categories = fetch_all('SELECT DISTINCT category FROM courses WHERE is_published=1 ORDER BY category');
include __DIR__ . '/includes/header.php';
?>
<section class="page-title">
    <p class="eyebrow">Course Catalog</p>
    <h1>Find short professional courses</h1>
</section>
<form class="filter-bar" method="get">
    <input name="q" value="<?= e($q) ?>" placeholder="Search course/category...">
    <select name="category"><option value="">All Categories</option><?php foreach ($categories as $c): ?><option <?= $category===$c['category']?'selected':'' ?>><?= e($c['category']) ?></option><?php endforeach; ?></select>
    <select name="difficulty"><option value="">All Levels</option><?php foreach (['Beginner','Intermediate','Advanced'] as $d): ?><option <?= $difficulty===$d?'selected':'' ?>><?= e($d) ?></option><?php endforeach; ?></select>
    <select name="stream"><option value="">All Streams</option><?php foreach (['Science','Commerce','Arts','General'] as $s): ?><option <?= $stream===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select>
    <button class="btn" type="submit">Filter</button>
</form>
<div class="course-grid">
    <?php if (!$courses): ?><div class="empty">No course found.</div><?php endif; ?>
    <?php foreach ($courses as $course): ?>
        <article class="card course-card">
            <div class="course-cover" style="--cover: <?= e($course['cover_color']) ?>"><?= e(substr($course['title'],0,2)) ?></div>
            <div class="pill-row"><span class="pill"><?= e($course['category']) ?></span><span class="pill muted"><?= e($course['difficulty']) ?></span></div>
            <h3><?= e($course['title']) ?></h3>
            <p><?= e(substr($course['description'],0,130)) ?>...</p>
            <div class="meta"><span>⏱ <?= e($course['duration']) ?></span><span>🎯 <?= e($course['target_stream']) ?></span></div>
            <a class="btn full" href="<?= e(app_url('course.php?id=' . $course['id'])) ?>">Open Course</a>
        </article>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
