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

$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([":id" => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("الطالب غير موجود.");
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_name = trim($_POST["student_name"] ?? "");
    $father_name = trim($_POST["father_name"] ?? "");
    $grandfather_name = trim($_POST["grandfather_name"] ?? "");
    $surname = trim($_POST["surname"] ?? "");
    $birth_date = $_POST["birth_date"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $class = filter_input(INPUT_POST, "class", FILTER_VALIDATE_INT);
    $guardian_phone = trim($_POST["guardian_phone"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if (
        $student_name === "" ||
        $father_name === "" ||
        $grandfather_name === "" ||
        $surname === "" ||
        $birth_date === "" ||
        !in_array($gender, ["ذكر", "أنثى"], true) ||
        !$class || $class < 1 || $class > 9
    ) {
        $error = "يرجى إدخال البيانات المطلوبة بشكل صحيح.";
    } else {
        try {
            $sql = "UPDATE students SET
                student_name = :student_name,
                father_name = :father_name,
                grandfather_name = :grandfather_name,
                surname = :surname,
                birth_date = :birth_date,
                gender = :gender,
                class = :class,
                guardian_phone = :guardian_phone,
                address = :address
                WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":student_name" => $student_name,
                ":father_name" => $father_name,
                ":grandfather_name" => $grandfather_name,
                ":surname" => $surname,
                ":birth_date" => $birth_date,
                ":gender" => $gender,
                ":class" => $class,
                ":guardian_phone" => $guardian_phone,
                ":address" => $address,
                ":id" => $id
            ]);

            $success = "تم تحديث بيانات الطالب بنجاح.";

            $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
            $stmt->execute([":id" => $id]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "حدث خطأ أثناء تحديث البيانات.";
        }
    }
}
?><!DOCTYPE html><html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات الطالب</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body><header class="topbar">
    <h2>🏫 نظام إدارة المدرسة</h2>
    <a href="view.php" class="logout">العودة للطلاب</a>
</header><main class="dashboard"><h1>تعديل بيانات الطالب</h1>

<?php if ($error): ?>
    <div class="error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<form method="POST" class="student-form">

    <label>اسم الطالب</label>
    <input type="text" name="student_name" required
    value="<?= htmlspecialchars($student["student_name"]) ?>">

    <label>اسم الأب</label>
    <input type="text" name="father_name" required
    value="<?= htmlspecialchars($student["father_name"]) ?>">

    <label>اسم الجد</label>
    <input type="text" name="grandfather_name" required
    value="<?= htmlspecialchars($student["grandfather_name"]) ?>">

    <label>اللقب</label>
    <input type="text" name="surname" required
    value="<?= htmlspecialchars($student["surname"]) ?>">

    <label>تاريخ الميلاد</label>
    <input type="date" name="birth_date" required
    value="<?= htmlspecialchars(date("Y-m-d", strtotime($student["birth_date"]))) ?>">

    <label>الجنس</label>
    <select name="gender" required>
        <option value="ذكر" <?= $student["gender"] === "ذكر" ? "selected" : "" ?>>ذكر</option>
        <option value="أنثى" <?= $student["gender"] === "أنثى" ? "selected" : "" ?>>أنثى</option>
    </select>

    <label>الصف الدراسي</label>
    <select name="class" required>
        <?php for ($i = 1; $i <= 9; $i++): ?>
            <option value="<?= $i ?>"
                <?= (int)$student["class"] === $i ? "selected" : "" ?>>
                الصف <?= $i ?>
            </option>
        <?php endfor; ?>
    </select>

    <label>رقم هاتف ولي الأمر</label>
    <input type="tel" name="guardian_phone"
    value="<?= htmlspecialchars($student["guardian_phone"] ?? "") ?>">

    <label>العنوان</label>
    <input type="text" name="address"
    value="<?= htmlspecialchars($student["address"] ?? "") ?>">

    <button type="submit">حفظ التعديلات</button>

</form>

</main></body>
</html>