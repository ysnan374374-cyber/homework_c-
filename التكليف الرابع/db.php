<?php

$host = "localhost";
$dbname = "studentsss_db";
$username = "root";
$password = "";

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "تم الاتصال بقاعدة البيانات بنجاح";

} catch (PDOException $e) {

    die("فشل الاتصال: " . $e->getMessage());

}

?>