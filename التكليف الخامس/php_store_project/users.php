<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_admin();
$users=$pdo->query("SELECT id,name,username,role,created_at FROM users ORDER BY id DESC")->fetchAll();
$pageTitle='إدارة المستخدمين';
require 'partials/header.php';
?>
<div class="panel">
 <div class="actions" style="justify-content:space-between;align-items:center"><h2>إدارة المستخدمين</h2><a class="btn btn-green" href="user_form.php">+ إضافة مستخدم</a></div>
 <div class="table-wrap"><table><thead><tr><th>#</th><th>اسم المستخدم الكامل</th><th>اسم الدخول</th><th>نوع الحساب</th><th>تاريخ الإنشاء</th><th>حذف</th></tr></thead><tbody>
 <?php foreach($users as $u): ?><tr><td><?= $u['id'] ?></td><td><?= e($u['name']) ?></td><td><?= e($u['username']) ?></td><td><?= $u['role']==='admin'?'مسؤول':'مستخدم' ?></td><td><?= e($u['created_at']) ?></td><td>
 <?php if($u['id']!=$_SESSION['user']['id']): ?><form method="post" action="user_delete.php" onsubmit="return confirm('حذف هذا الحساب؟')"><input type="hidden" name="id" value="<?= $u['id'] ?>"><button class="btn-red">حذف</button></form><?php else: ?>الحساب الحالي<?php endif; ?>
 </td></tr><?php endforeach; ?>
 </tbody></table></div>
</div>
<?php require 'partials/footer.php'; ?>
