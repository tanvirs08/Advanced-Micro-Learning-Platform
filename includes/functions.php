<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function app_url(string $path = ''): string
{
    return rtrim(APP_BASE, '/') . '/' . ltrim($path, '/');
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect_to(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        flash('error', 'Security token mismatch. Please try again.');
        redirect_to('index.php');
    }
}

function fetch_one(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

function fetch_all(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function execute_sql(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

function insert_sql(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int)db()->lastInsertId();
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $user = null;
    if ($user === null) {
        $user = fetch_one('SELECT id, name, email, role, interests, skill_level, status FROM users WHERE id = ?', [$_SESSION['user_id']]);
    }
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function user_role(): string
{
    return current_user()['role'] ?? 'guest';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please login first.');
        redirect_to('login.php');
    }
}

function require_roles(array $roles): void
{
    require_login();
    if (!in_array(user_role(), $roles, true)) {
        flash('error', 'You do not have permission to access this page.');
        redirect_to('dashboard.php');
    }
}

function is_content_manager(): bool
{
    return in_array(user_role(), ['admin', 'instructor'], true);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
    $text = trim($text, '-');
    return $text ?: 'course-' . time();
}

function course_progress(int $user_id, int $course_id): int
{
    $total = fetch_one('SELECT COUNT(*) AS total FROM lessons WHERE course_id = ?', [$course_id])['total'] ?? 0;
    if ((int)$total === 0) {
        return 0;
    }
    $completed = fetch_one('SELECT COUNT(*) AS completed FROM progress p JOIN lessons l ON p.lesson_id = l.id WHERE p.user_id = ? AND l.course_id = ? AND p.is_completed = 1', [$user_id, $course_id])['completed'] ?? 0;
    return (int)round(((int)$completed / (int)$total) * 100);
}

function is_enrolled(int $user_id, int $course_id): bool
{
    return fetch_one('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?', [$user_id, $course_id]) !== null;
}

function award_badge(int $user_id, string $badge_name): void
{
    $badge = fetch_one('SELECT id FROM badges WHERE name = ?', [$badge_name]);
    if ($badge) {
        execute_sql('INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (?, ?)', [$user_id, $badge['id']]);
    }
}

function refresh_learning_rewards(int $user_id, ?int $course_id = null): void
{
    $completedLessons = (int)(fetch_one('SELECT COUNT(*) AS total FROM progress WHERE user_id = ? AND is_completed = 1', [$user_id])['total'] ?? 0);
    if ($completedLessons >= 1) award_badge($user_id, 'Beginner Learner');
    if ($completedLessons >= 3) award_badge($user_id, 'Focused Learner');

    $enrolledCourses = (int)(fetch_one('SELECT COUNT(*) AS total FROM enrollments WHERE user_id = ?', [$user_id])['total'] ?? 0);
    if ($enrolledCourses >= 3) award_badge($user_id, 'Explorer');

    if ($course_id !== null && course_progress($user_id, $course_id) >= 100) {
        execute_sql("UPDATE enrollments SET status='completed', completed_at=NOW() WHERE user_id = ? AND course_id = ?", [$user_id, $course_id]);
        award_badge($user_id, 'Course Finisher');
    }
}

function best_quiz_percentage(int $user_id, int $course_id): float
{
    $row = fetch_one('SELECT MAX(qr.percentage) AS best FROM quiz_results qr JOIN quizzes q ON qr.quiz_id = q.id WHERE qr.user_id = ? AND q.course_id = ?', [$user_id, $course_id]);
    return (float)($row['best'] ?? 0);
}

function recommendation_courses(int $user_id, int $limit = 4): array
{
    $user = fetch_one('SELECT interests, skill_level FROM users WHERE id = ?', [$user_id]);
    if (!$user) return [];
    $interests = array_filter(array_map('trim', explode(',', strtolower($user['interests'] ?? ''))));
    $courses = fetch_all('SELECT c.* FROM courses c WHERE c.is_published = 1 AND c.id NOT IN (SELECT course_id FROM enrollments WHERE user_id = ?) ORDER BY c.created_at DESC', [$user_id]);
    usort($courses, function($a, $b) use ($interests, $user) {
        $scoreA = ($a['difficulty'] === $user['skill_level']) ? 2 : 0;
        $scoreB = ($b['difficulty'] === $user['skill_level']) ? 2 : 0;
        $hayA = strtolower($a['title'] . ' ' . $a['category'] . ' ' . $a['target_stream'] . ' ' . $a['description']);
        $hayB = strtolower($b['title'] . ' ' . $b['category'] . ' ' . $b['target_stream'] . ' ' . $b['description']);
        foreach ($interests as $interest) {
            if ($interest && strpos($hayA, $interest) !== false) $scoreA += 3;
            if ($interest && strpos($hayB, $interest) !== false) $scoreB += 3;
        }
        return $scoreB <=> $scoreA;
    });
    return array_slice($courses, 0, $limit);
}

function activity(string $message): void
{
    if (!empty($_SESSION['user_id'])) {
        execute_sql('INSERT INTO activity_logs (user_id, message) VALUES (?, ?)', [$_SESSION['user_id'], $message]);
    }
}

function format_date($date): string
{
    return $date ? date('M d, Y', strtotime($date)) : '-';
}
?>
