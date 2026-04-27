<?php
$students = [
    ["name" => "Ahmad", "grade" => 92, "age" => 20],
    ["name" => "Saja", "grade" => 85, "age" => 19],
    ["name" => "Lina", "grade" => 73, "age" => 21],
    ["name" => "Omar", "grade" => 66, "age" => 18],
    ["name" => "Ali", "grade" => 55, "age" => 22],
];

function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جدا";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}

$grades = array_column($students, 'grade');
$max = max($grades); 
$min = min($grades); 
$avg = array_sum($grades) / count($grades); 

$passed = 0;
foreach ($students as $s) {
    if ($s['grade'] >= 60) {
        $passed++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Students</title>
</head>
<body>

<h2>جدول الطلاب</h2>

<table border="1">
    <tr>
        <th>الاسم</th>
        <th>الدرجة</th>
        <th>العمر</th>
        <th>الحالة</th>
    </tr>

    <?php foreach ($students as $s): ?>
    <tr>
        <td><?php echo $s['name']; ?></td>
        <td><?php echo $s['grade']; ?></td>
        <td><?php echo $s['age']; ?></td>
        <td><?php echo calculateStatus($s['grade']); ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<h3>الإحصائيات:</h3>
<p>أعلى درجة: <?php echo $max; ?></p>
<p>أقل درجة: <?php echo $min; ?></p>
<p>معدل الدرجات: <?php echo $avg; ?></p>
<p>عدد الطلاب الناجحين: <?php echo $passed; ?></p>

</body>
</html>
