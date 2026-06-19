<?php
require_once __DIR__ . '/includes/functions.php';
$featured = fetch_all('SELECT c.*, u.name AS creator FROM courses c LEFT JOIN users u ON c.created_by = u.id WHERE c.is_published = 1 ORDER BY c.created_at DESC LIMIT 6');
$stats = [
    'courses' => fetch_one('SELECT COUNT(*) AS total FROM courses WHERE is_published = 1')['total'] ?? 0,
    'lessons' => fetch_one('SELECT COUNT(*) AS total FROM lessons')['total'] ?? 0,
    'students' => fetch_one("SELECT COUNT(*) AS total FROM users WHERE role='student'")['total'] ?? 0,
    'results' => fetch_one('SELECT COUNT(*) AS total FROM quiz_results')['total'] ?? 0,
];
$announcements = fetch_all('SELECT a.*, u.name AS author FROM announcements a LEFT JOIN users u ON a.created_by=u.id ORDER BY a.created_at DESC LIMIT 3');
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-content">
    
        <h1>Advanced Micro Learning Platform for Skill Development</h1>
        <p>Short lessons, smart recommendations, quizzes, badges, certificates, lesson notes and discussion in one professional local-server project.</p>
        <div class="actions">
            <a class="btn" href="<?= e(app_url('courses.php')) ?>">Explore Courses</a>
            <a class="btn ghost" href="<?= e(app_url('register.php')) ?>">Create Account</a>
        </div>
    </div>
    <div class="hero-card glass">
        <h3>Advanced Features</h3>
        <ul class="check-list">
            <li>Role-based Admin/Instructor/Student panel</li>
            <li>Progress tracking and completion certificate</li>
            <li>Quiz result with pass mark and badge reward</li>
            <li>Lesson notes, bookmarks and discussion comments</li>
        </ul>
    </div>
</section>

<section class="stats-grid">
    <div class="stat"><span><?= e($stats['courses']) ?></span><p>Courses</p></div>
    <div class="stat"><span><?= e($stats['lessons']) ?></span><p>Lessons</p></div>
    <div class="stat"><span><?= e($stats['students']) ?></span><p>Students</p></div>
    <div class="stat"><span><?= e($stats['results']) ?></span><p>Quiz Attempts</p></div>
</section>

<section class="section-head">
    <div>
        <p class="eyebrow">Popular Courses</p>
        <h2>Start learning in small steps</h2>
    </div>
    <a class="link" href="<?= e(app_url('courses.php')) ?>">View all →</a>
</section>
<div class="course-grid">
    <?php foreach ($featured as $course): ?>
        <article class="card course-card">
            <div class="course-cover" style="--cover: <?= e($course['cover_color']) ?>"><?= e(substr($course['title'],0,2)) ?></div>
            <div class="pill-row"><span class="pill"><?= e($course['category']) ?></span><span class="pill muted"><?= e($course['difficulty']) ?></span></div>
            <h3><?= e($course['title']) ?></h3>
            <p><?= e(substr($course['description'], 0, 125)) ?>...</p>
            <div class="meta"><span>⏱ <?= e($course['duration']) ?></span><span>🎯 <?= e($course['target_stream']) ?></span></div>
            <a class="btn full" href="<?= e(app_url('course.php?id=' . $course['id'])) ?>">View Details</a>
        </article>
    <?php endforeach; ?>
</div>

<?php if ($announcements): ?>
<section class="section-head">
    <div>
        <p class="eyebrow">Notice Board</p>
        <h2>Latest Announcements</h2>
    </div>
</section>
<div class="list-card">
    <?php foreach ($announcements as $a): ?>
        <div class="list-row">
            <div><strong><?= e($a['title']) ?></strong><p><?= e($a['message']) ?></p></div>
            <span><?= e(format_date($a['created_at'])) ?></span>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
