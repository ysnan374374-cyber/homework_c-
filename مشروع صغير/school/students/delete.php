<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/database.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("رقم الطالب غير صحيح.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["confirm"]) || $_POST["confirm"] !== "yes") {
        header("Location: view.php");
        exit;
    }

    try {
        $stmt = $conn->prepare(
            "DELETE FROM students WHERE id = :id"
        );

        $stmt->execute([":id" => $id]);

        header("Location: view.php?deleted=1");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        die("تعذر حذف الطالب.");
    }
}

$stmt = $conn->prepare(
    "SELECT student_name, father_name FROM students WHERE id = :id"
);

$stmt->execute([":id" => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("الطالب غير موجود.");
}
?><!DOCTYPE html><html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد حذف الطالب</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body><header class="topbar">
    <h2>🏫 نظام إدارة المدرسة</h2>
    <a href="view.php" class="logout">العودة للطلاب</a>
</header><main class="dashboard"><div class="card">

    <h2>تأكيد حذف الطالب</h2>

    <p>
        هل أنت متأكد من حذف الطالب:
        <strong>
            <?= htmlspecialchars($student["student_name"]) ?>
            <?= htmlspecialchars($student["father_name"]) ?>
        </strong>؟
    </p>

    <form method="POST">

        <input type="hidden" name="confirm" value="yes">

        <button type="submit" class="delete-btn">
            نعم، احذف الطالب
        </button>

        <a href="view.php" class="logout">
            إلغاء
        </a>

    </form>

</div>

</main></body>
</html>