<?php
//session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/database.php";

$class = isset($_GET["class"]) ? (int)$_GET["class"] : 0;

if ($class < 1 || $class > 12) {
    header("Location: view.php");
    exit;
}

$search = trim($_GET["search"] ?? "");

$sql = "SELECT * FROM students WHERE class = ?";
$params = [$class];

if ($search !== "") {
    $sql .= " AND (
        student_name LIKE ?
        OR father_name LIKE ?
        OR grandfather_name LIKE ?
        OR surname LIKE ?
    )";

    $value = "%$search%";

    $params = array_merge($params, [
        $value,
        $value,
        $value,
        $value
    ]);
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = count($students);
?><!DOCTYPE html><html lang="ar" dir="rtl"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلاب الصف <?= $class ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head><body><header class="topbar">
    <h2>🏫 نظام إدارة المدرسة</h2>
    <a href="view.php" class="logout">الصفوف الدراسية</a>
</header><main class="dashboard"><h1>طلاب الصف <?= $class ?></h1>

<p>عدد الطلاب: <?= $total ?></p>

<form method="GET" class="search-form">

    <input type="hidden" name="class" value="<?= $class ?>">

    <input
        type="text"
        name="search"
        placeholder="ابحث باسم الطالب..."
        value="<?= htmlspecialchars($search) ?>"
    >

    <button type="submit">بحث</button>

    <a href="class_students.php?class=<?= $class ?>">
        عرض الكل
    </a>

</form>

<div class="table-container">

    <table class="students-table">

        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم الطالب</th>
                <th>اسم الأب</th>
                <th>اللقب</th>
                <th>الجنس</th>
                <th>هاتف ولي الأمر</th>
                <th>العمليات</th>
            </tr>
        </thead>

        <tbody>

            <?php if ($total > 0): ?>

                <?php foreach ($students as $student): ?>

                    <tr>
                        <td><?= (int)$student["id"] ?></td>

                        <td><?= htmlspecialchars($student["student_name"]) ?></td>

                        <td><?= htmlspecialchars($student["father_name"]) ?></td>

                        <td><?= htmlspecialchars($student["surname"]) ?></td>

                        <td><?= htmlspecialchars($student["gender"]) ?></td>

                        <td><?= htmlspecialchars($student["guardian_phone"] ?? "") ?></td>

                        <td>
                            <a class="edit-btn"
                               href="edit.php?id=<?= (int)$student["id"] ?>">
                                تعديل
                            </a>

                            <a class="delete-btn"
                               href="delete.php?id=<?= (int)$student["id"] ?>"
                               onclick="return confirm('هل أنت متأكد من حذف الطالب؟')">
                                حذف
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">لا يوجد طلاب في هذا الصف.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>

</main></body>
</html>