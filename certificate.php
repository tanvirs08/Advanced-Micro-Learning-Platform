<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
$course_id = (int)($_GET['course_id'] ?? 0);
$course = fetch_one('SELECT * FROM courses WHERE id=?', [$course_id]);
if (!$course) { flash('error', 'Course not found.'); redirect_to('dashboard.php'); }
if (course_progress($user['id'], $course_id) < 100) { flash('error', 'Complete all lessons to unlock certificate.'); redirect_to('course.php?id=' . $course_id); }
$certificate = fetch_one('SELECT * FROM certificates WHERE user_id=? AND course_id=?', [$user['id'], $course_id]);
if (!$certificate) {
    $code = strtoupper('MLP-' . $course_id . '-' . $user['id'] . '-' . substr(bin2hex(random_bytes(4)),0,8));
    insert_sql('INSERT INTO certificates (user_id, course_id, certificate_code) VALUES (?, ?, ?)', [$user['id'], $course_id, $code]);
    $certificate = fetch_one('SELECT * FROM certificates WHERE user_id=? AND course_id=?', [$user['id'], $course_id]);
}
include __DIR__ . '/includes/header.php';
?>
<section class="certificate">
    <div class="certificate-inner">
        <p class="eyebrow">Certificate of Completion</p>
        <h1><?= e($user['name']) ?></h1>
        <p>has successfully completed the course</p>
        <h2><?= e($course['title']) ?></h2>
        <p>Issued on <?= e(format_date($certificate['issued_at'])) ?></p>
        <p class="cert-code">Certificate Code: <?= e($certificate['certificate_code']) ?></p>
        <button class="btn print-hide" onclick="window.print()">Print / Save PDF</button>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
