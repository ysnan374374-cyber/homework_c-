<?php
require_once __DIR__ . '/../config/helpers.php';
$pageTitle = $pageTitle ?? 'متجر المنتجات';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">متجر المنتجات</a>
  <nav>
    <a href="index.php">الرئيسية</a>
    <?php if (is_admin()): ?>
      <a href="admin.php">لوحة التحكم</a>
      <a href="products.php">إدارة المنتجات</a>
      <a href="users.php">إدارة المستخدمين</a>
    <?php endif; ?>
    <?php if (isset($_SESSION['user'])): ?>
      <span class="welcome">مرحباً، <?= e($_SESSION['user']['name']) ?></span>
      <a class="logout" href="logout.php">تسجيل خروج</a>
    <?php else: ?>
      <a href="login.php">دخول المسؤول</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
