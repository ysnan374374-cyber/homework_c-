<?php

require_once "db.php";

// جلب جميع الطلاب
$sql = "SELECT * FROM students ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">
    <title>عرض الطلاب</title>

    <style>

        body {
            font-family: Arial;
            background: #f0f2f5;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #234;
        }

        .students-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 900px;
            margin: 30px auto;
        }

        .student-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 0 10px #ccc;
        }

        .student-card img {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
        }

        .student-card h3 {
            color: #1677c8;
        }

        .student-card p {
            color: #555;
            margin: 10px;
        }

        .empty {
            text-align: center;
            color: #777;
            grid-column: 1 / -1;
        }

        @media(max-width: 600px) {
            .students-container {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

    <h1>قائمة الطلاب</h1>

    <div class="students-container">

        <?php if (count($students) > 0): ?>

            <?php foreach ($students as $student): ?>

                <div class="student-card">

                    <img
                        src="uploads/<?= htmlspecialchars(basename($student['image'])) ?>"
                        alt="صورة الطالب"
                    >

                    <h3>
                        <?= htmlspecialchars($student['name']) ?>
                    </h3>

                    <p>
                        الرقم الجامعي:
                        <?= htmlspecialchars($student['university_number']) ?>
                    </p>

                    <p>
                        التخصص:
                        <?= htmlspecialchars($student['major']) ?>
                    </p>

                    <p>
                        المستوى:
                        <?= htmlspecialchars($student['level']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="empty">لا يوجد طلاب مسجلون حتى الآن</p>

        <?php endif; ?>

    </div>

</body>
</html>