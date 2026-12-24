<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_admin();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??''); $username=trim($_POST['username']??'');
 $password=$_POST['password']??''; $role=$_POST['role']??'user';
 if($name===''||$username===''||strlen($password)<6||!in_array($role,['admin','user'],true)) $error='أدخل جميع البيانات، واجعل كلمة المرور 6 أحرف على الأقل.';
 else {
  try{$stmt=$pdo->prepare("INSERT INTO users(name,username,password,role) VALUES(?,?,?,?)");$stmt->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT),$role]);header('Location: users.php');exit;}
  catch(PDOException $e){$error='اسم المستخدم مستخدم مسبقاً.';}
 }
}
$pageTitle='إضافة مستخدم'; require 'partials/header.php';
?>
<div class="form-card">
<h2>إضافة مستخدم جديد</h2>
<?php if($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><div class="form-grid">
<div class="field"><label>اسم المستخدم الكامل</label><input name="name" required></div>
<div class="field"><label>اسم الدخول</label><input name="username" required></div>
<div class="field"><label>كلمة المرور</label><input type="password" name="password" minlength="6" required></div>
<div class="field"><label>نوع الحساب</label><select name="role"><option value="user">مستخدم عادي</option><option value="admin">مسؤول</option></select></div>
</div><br><div class="actions"><button class="btn-green">حفظ المستخدم</button><a class="btn" href="users.php">رجوع</a></div></form>
</div>
<?php require 'partials/footer.php'; ?>
