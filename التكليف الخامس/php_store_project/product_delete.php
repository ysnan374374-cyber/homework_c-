<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: products.php'); exit; }
$id=(int)($_POST['id'] ?? 0);
$stmt=$pdo->prepare("SELECT image FROM products WHERE id=?"); $stmt->execute([$id]); $p=$stmt->fetch();
if($p){ if($p['image'] && is_file($p['image'])) unlink($p['image']); $del=$pdo->prepare("DELETE FROM products WHERE id=?"); $del->execute([$id]); }
header('Location: products.php'); exit;
