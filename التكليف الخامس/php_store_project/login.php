<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
if (isset($_SESSION['user'])) { header('Location: admin.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id,name,username,password,role FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'username'=>$user['username'],'role'=>$user['role']];
        header('Location: admin.php'); exit;
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
}
$pageTitle = 'تسجيل الدخول';
require 'partials/header.php';
?>
<div class="auth-card">
<h2>دخول لوحة التحكم</h2>
<?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
  <div class="field"><label>اسم المستخدم</label><input name="username" required></div><br>
  <div class="field"><label>كلمة المرور</label><input type="password" name="password" required></div><br>
  <button type="submit">تسجيل الدخول</button>
</form>
<p class="muted">الحساب الافتراضي بعد استيراد قاعدة البيانات</p>
</div>
<?php require 'partials/footer.php'; ?>
