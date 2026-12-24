<?php
session_start();
require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM admins WHERE username = :username";
    $stmt = $conn->prepare($sql);
    $stmt->execute([":username" => $username]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?><!DOCTYPE html><html lang="ar" dir="rtl"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الإدارة</title>
    <link rel="stylesheet" href="assets/style.css">
</head><body><div class="login-container"><div class="login-box">

    <h1>🏫 إدارة المدرسة</h1>
    <p>مرحباً بك في نظام إدارة الطلاب</p>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>اسم المستخدم</label>
        <input type="text" name="username" required>

        <label>كلمة المرور</label>
        <input type="password" name="password" required>

        <button type="submit">تسجيل الدخول</button>

    </form>

</div>


</div></body>
</html>