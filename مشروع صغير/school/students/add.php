<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_name = trim($_POST["student_name"]);
    $father_name = trim($_POST["father_name"]);
    $grandfather_name = trim($_POST["grandfather_name"]);
    $surname = trim($_POST["surname"]);
    $birth_date = $_POST["birth_date"];
    $gender = $_POST["gender"];
    $class = (int) $_POST["class"];
    $guardian_phone = trim($_POST["guardian_phone"]);
    $address = trim($_POST["address"]);

    if (
        $student_name === "" ||
        $father_name === "" ||
        $grandfather_name === "" ||
        $surname === "" ||
        $birth_date === "" ||
        !in_array($gender, ["ذكر", "أنثى"], true) ||
        $class < 1 || $class > 9
    ) {
        $error = "يرجى تعبئة البيانات المطلوبة بشكل صحيح.";
    } else {
        try {
            $sql = "INSERT INTO students
            (student_name, father_name, grandfather_name, surname,
             birth_date, gender, class, guardian_phone, address)
            VALUES
            (:student_name, :father_name, :grandfather_name, :surname,
             :birth_date, :gender, :class, :guardian_phone, :address)";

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
                ":address" => $address
            ]);

            $success = "تمت إضافة الطالب بنجاح.";

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "حدث خطأ أثناء حفظ بيانات الطالب.";
        }
    }
}
?><!DOCTYPE html><html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة طالب</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body><header class="topbar">
    <h2>🏫 نظام إدارة المدرسة</h2>
    <a href="../dashboard.php" class="logout">العودة للرئيسية</a>
</header><main class="dashboard"><h1>إضافة طالب جديد</h1>
<p>أدخل بيانات الطالب في الحقول التالية.</p>

<?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="POST" class="student-form">

    <label>اسم الطالب</label>
    <input type="text" name="student_name" required>

    <label>اسم الأب</label>
    <input type="text" name="father_name" required>

    <label>اسم الجد</label>
    <input type="text" name="grandfather_name" required>

    <label>اللقب</label>
    <input type="text" name="surname" required>

    <label>تاريخ الميلاد</label>
    <input type="date" name="birth_date" required>

    <label>الجنس</label>
    <select name="gender" required>
        <option value="">اختر الجنس</option>
        <option value="ذكر">ذكر</option>
        <option value="أنثى">أنثى</option>
    </select>

    <label>الصف الدراسي</label>
    <select name="class" required>
        <option value="">اختر الصف</option>
        <?php for ($i = 1; $i <= 9; $i++): ?>
            <option value="<?= $i ?>">الصف <?= $i ?></option>
        <?php endfor; ?>
    </select>

    <label>رقم هاتف ولي الأمر</label>
    <input type="tel" name="guardian_phone">

    <label>العنوان</label>
    <input type="text" name="address">

    <button type="submit">حفظ بيانات الطالب</button>

</form>

</main></body>
</html>