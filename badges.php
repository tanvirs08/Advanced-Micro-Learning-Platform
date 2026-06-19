<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
$badges = fetch_all('SELECT * FROM badges ORDER BY id');
$earned = fetch_all('SELECT badge_id, earned_at FROM user_badges WHERE user_id=?', [$user['id']]);
$earnedMap = [];
foreach ($earned as $e) $earnedMap[$e['badge_id']] = $e['earned_at'];
include __DIR__ . '/includes/header.php';
?>
<section class="page-title"><p class="eyebrow">Achievement</p><h1>Badges & Rewards</h1></section>
<div class="badge-grid">
<?php foreach ($badges as $b): $has = isset($earnedMap[$b['id']]); ?>
    <article class="card badge-card <?= $has ? 'earned':'locked' ?>">
        <div class="badge-icon"><?= e($b['icon']) ?></div>
        <h3><?= e($b['name']) ?></h3>
        <p><?= e($b['description']) ?></p>
        <span class="pill <?= $has?'success':'muted' ?>"><?= $has ? 'Earned: ' . e(format_date($earnedMap[$b['id']])) : 'Locked' ?></span>
    </article>
<?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
