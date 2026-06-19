<?php
require_once __DIR__ . '/../includes/functions.php';
require_roles(['admin','instructor']);
if ($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf(); $title=trim($_POST['title']??''); $message=trim($_POST['message']??''); if($title && $message) { insert_sql('INSERT INTO announcements (title,message,created_by) VALUES (?,?,?)', [$title,$message,current_user()['id']]); flash('success','Announcement posted.'); redirect_to('admin/announcements.php'); } else flash('error','Please fill all fields.'); }
$items = fetch_all('SELECT a.*, u.name FROM announcements a LEFT JOIN users u ON u.id=a.created_by ORDER BY a.created_at DESC');
include __DIR__ . '/../includes/header.php';
?>
<section class="grid-2"><form class="card" method="post"><?= csrf_field() ?><p class="eyebrow">Notice</p><h2>Add Announcement</h2><label>Title<input name="title" required></label><label>Message<textarea name="message" rows="5" required></textarea></label><button class="btn full" type="submit">Publish</button></form><div class="card"><h2>Announcements</h2><?php foreach($items as $a): ?><div class="list-row"><div><strong><?= e($a['title']) ?></strong><p><?= e($a['message']) ?></p></div><span><?= e(format_date($a['created_at'])) ?></span></div><?php endforeach; ?></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
