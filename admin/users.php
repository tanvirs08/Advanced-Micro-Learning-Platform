<?php
require_once __DIR__ . '/../includes/functions.php';
require_roles(['admin']);
if ($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf(); $id=(int)($_POST['id']??0); $role=$_POST['role']??'student'; $status=$_POST['status']??'active'; if($id && $id !== (int)current_user()['id']) { execute_sql('UPDATE users SET role=?, status=? WHERE id=?', [$role,$status,$id]); flash('success','User updated.'); } redirect_to('admin/users.php'); }
$users = fetch_all('SELECT * FROM users ORDER BY created_at DESC');
include __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-head"><div><p class="eyebrow">Admin</p><h1>Manage Users</h1></div></section>
<div class="list-card"><?php foreach($users as $u): ?><div class="list-row admin-row"><div><strong><?= e($u['name']) ?></strong><p><?= e($u['email']) ?> • <?= e($u['interests']) ?></p></div><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($u['id']) ?>"><select name="role"><?php foreach(['student','instructor','admin'] as $r): ?><option <?= $u['role']===$r?'selected':'' ?>><?= e($r) ?></option><?php endforeach; ?></select><select name="status"><option <?= $u['status']==='active'?'selected':'' ?>>active</option><option <?= $u['status']==='blocked'?'selected':'' ?>>blocked</option></select><button class="btn small" type="submit">Save</button></form></div><?php endforeach; ?></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
