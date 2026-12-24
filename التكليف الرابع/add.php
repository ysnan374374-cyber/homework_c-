<?php

require_once "db.php";

$message = "";

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $number = $_POST['number'];
    $major = $_POST['major'];
    $level = $_POST['level'];

    // التحقق من وجود الصورة
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $imageName = $_FILES['image']['name'];
        $imageTmp = $_FILES['image']['tmp_name'];

        $extension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed)) {

            // إنشاء اسم عشوائي للصورة
            $newImage = uniqid() . "." . $extension;

            // نقل الصورة إلى مجلد uploads
            if (move_uploaded_file($imageTmp, "uploads/" . $newImage)) {

                // إضافة بيانات الطالب
                $sql = "INSERT INTO students
                (name, university_number, major, level, image)
                VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $name,
                    $number,
                    $major,
                    $level,
                    $newImage
                ]);

                $message = "تمت إضافة الطالب بنجاح";

            } else {
                $message = "فشل رفع الصورة";
            }

        } else {
            $message = "صيغة الصورة غير مسموحة";
        }

    } else {
        $message = "يرجى اختيار صورة الطالب";
    }
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إضافة طالب</title>

    <style>

        body {
            font-family: Arial;
            background: #f0f2f5;
            padding: 30px;
        }

        .container {
            width: 400px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #234;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #1677c8;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #095a9e;
        }

        .message {
            text-align: center;
            color: green;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>إضافة طالب جديد</h2>

    <p class="message">
        <?= htmlspecialchars($message) ?>
    </p>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="name"
        placeholder="اسم الطالب" required>

        <input type="text" name="number"
        placeholder="الرقم الجامعي" required>

        <input type="text" name="major"
        placeholder="التخصص" required>

        <input type="text" name="level"
        placeholder="المستوى الدراسي" required>

        <label>صورة الطالب:</label>

        <input type="file" name="image"
        accept="image/jpeg,image/png,image/webp" required>

        <button type="submit" name="add">
            إضافة الطالب
        </button>

    </form>

</div>
<button border="10px red solid"><a href="students.php"> all students</a></button>

</body>
</html>