<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_admin();
$pageTitle = 'لوحة التحكم';
$countProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$countUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
require 'partials/header.php';
?>
<h1>لوحة التحكم</h1>
<div class="grid">
 <section class="panel"><h3>إدارة المنتجات</h3><p>إضافة المنتجات وتعديلها وحذفها وعرضها.</p><a class="btn" href="products.php">فتح إدارة المنتجات</a></section>
 <section class="panel"><h3>إدارة المستخدمين</h3><p>إضافة حسابات المسؤولين والمستخدمين.</p><a class="btn" href="users.php">فتح إدارة المستخدمين</a></section>
 <section class="panel"><h3>عدد المنتجات</h3><h2><?= $countProducts ?></h2></section>
 <section class="panel"><h3>عدد المستخدمين</h3><h2><?= $countUsers ?></h2></section>
</div>
<?php require 'partials/footer.php'; ?>
