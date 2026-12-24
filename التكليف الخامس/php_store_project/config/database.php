<?php
$host = 'localhost';
$db   = 'php_store';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('تعذر الاتصال بقاعدة البيانات. تأكد من تشغيل MySQL وإنشاء قاعدة البيانات. التفاصيل: ' . htmlspecialchars($e->getMessage()));
}
