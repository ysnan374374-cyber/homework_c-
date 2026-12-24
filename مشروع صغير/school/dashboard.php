<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/database.php";

$stmt = $conn->query("SELECT COUNT(*) FROM students");
$studentCount = $stmt->fetchColumn();
?><!DOCTYPE html><html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - إدارة المدرسة</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body><header class="topbar">
    <h2>🏫 نظام إدارة المدرسة</h2>
    <a href="logout.php" class="logout">تسجيل الخروج</a>
</header><main class="dashboard">
    <h1>مرحباً بك في لوحة التحكم</h1>
    <p>إدارة شؤون الطلاب المدرسية</p><section class="stats">
    <div class="card">
        <h3>إجمالي الطلاب</h3>
        <strong><?= htmlspecialchars((string)$studentCount) ?></strong>
    </div>
</section>

<section class="actions">
    <a href="students/add.php">إضافة طالب</a>
    <a href="students/view.php">عرض الطلاب والبحث</a>
</section>

</main></body>
</html>