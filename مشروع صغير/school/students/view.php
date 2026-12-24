<!-- <?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/database.php";

$search = trim($_GET["search"] ?? "");
if ($search !== "") {

    $sql = "SELECT * FROM students
            WHERE student_name LIKE ?
            OR father_name LIKE ?
            OR grandfather_name LIKE ?
            OR surname LIKE ?
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);

    $value = "%$search%";

    $stmt->execute([
        $value,
        $value,
        $value,
        $value
    ]);

} else {

    $sql = "SELECT * FROM students ORDER BY id DESC";
    $stmt = $conn->query($sql);

}
// if ($search !== "") {
//     $sql = "SELECT * FROM students
//     WHERE student_name LIKE :search
//    OR father_name LIKE :search
//    OR grandfather_name LIKE :search
//    OR surname LIKE :search
//             ORDER BY id DESC";

//     $stmt = $conn->prepare($sql);
//     $stmt->execute([":search" => "%$search%"]);
// } 
// else {
//     $sql = "SELECT * FROM students ORDER BY id DESC";
//     $stmt = $conn->query($sql);
// }

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = count($students);
$deleted = isset($_GET["deleted"]) && $_GET["deleted"] == "1";
?><!DOCTYPE html><html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض الطلاب</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body><header class="topbar">
    <h2>🏫 نظام إدارة المدرسة</h2>
    <a href="../dashboard.php" class="logout">الرئيسية</a>
</header><main class="dashboard"><h1>سجل الطلاب</h1>

<p>إجمالي النتائج: <?= $total ?> طالب</p>

<?php if ($deleted): ?>
    <div class="success">تم حذف الطالب بنجاح.</div>
<?php endif; ?>
<form method="GET" class="search-form">
    <input
        type="text"
        name="search"
        placeholder="ابحث باسم الطالب..."
        value="<?= htmlspecialchars($search) ?>"
    >
    <button type="submit">بحث</button>
    <a href="view.php">عرض الكل</a>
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
                <th>الصف</th>
                <th>هاتف ولي الأمر</th>
                <th>العمليات</th>
            </tr>
        </thead>

        <tbody>
            <?php if ($total > 0): ?>

                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= (int)$student["id"] ?></td>

                        <td>
                            <?= htmlspecialchars($student["student_name"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($student["father_name"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($student["surname"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($student["gender"]) ?>
                        </td>

                        <td>
                            الصف <?= (int)$student["class"] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($student["guardian_phone"] ?? "") ?>
                        </td>

                        <td>
                            <a class="edit-btn"
                               href="edit.php?id=<?= (int)$student["id"] ?>">
                                تعديل
                            </a>

                            <a class="delete-btn"
                               href="delete.php?id=<?= (int)$student["id"] ?>">
                                حذف
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">لا توجد نتائج.</td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>
</div>

</main></body>
</html> -->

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

// جلب عدد الطلاب في كل صف
$sql = "SELECT class, COUNT(*) AS total
        FROM students
        GROUP BY class
        ORDER BY class ASC";

$stmt = $conn->query($sql);
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// تحويل النتائج إلى مصفوفة
$classCounts = [];

foreach ($classes as $row) {
    $classCounts[$row["class"]] = $row["total"];
}

// إجمالي الطلاب
$totalStudents = array_sum($classCounts);

// عدد الصفوف
$totalClasses = 12;
?><!DOCTYPE html><html lang="ar" dir="rtl"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفوف الدراسية</title>
    <link rel="stylesheet" href="../assets/style.css">
</head><body><header class="topbar">
    <h2>🏫 نظام إدارة المدرسة</h2>
    <a href="../dashboard.php" class="logout">الرئيسية</a>
</header><main class="dashboard"><h1>الصفوف الدراسية</h1>

<p>إجمالي الطلاب: <?= $totalStudents ?></p>

<div class="classes-container">

    <?php for ($i = 1; $i <= $totalClasses; $i++): ?>

        <?php $count = $classCounts[$i] ?? 0; ?>

        <div class="class-card">

            <h2>الصف <?= $i ?></h2>

            <p>
                عدد الطلاب:
                <strong><?= $count ?></strong>
            </p>

            <a href="class_students.php?class=<?= $i ?>">
                عرض الطلاب
            </a>

        </div>

    <?php endfor; ?>

</div>

</main></body>
</html>