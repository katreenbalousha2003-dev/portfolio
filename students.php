<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Students</title>
</head>
<body>

<?php
$students = [
    ["name" => "Roaa", "grade" => 90, "age" => 22],
    ["name" => "Noor", "grade" => 77, "age" => 20],
    ["name" => "Sara", "grade" => 66, "age" => 19],
    ["name" => "Salma", "grade" => 88, "age" => 21],
    ["name" => "Noha", "grade" => 96, "age" => 22]
];

function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جداً";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}

$grades = array_column($students, "grade");

$highestGrade = max($grades);
$lowestGrade = min($grades);
$averageGrade = array_sum($grades) / count($grades);

$passedCount = 0;
foreach ($students as $student) {
    if ($student["grade"] >= 60) {
        $passedCount++;
    }
}
?>

<h2>Students Table</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Student Name</th>
        <th>Grade</th>
        <th>Age</th>
        <th>Status</th>
    </tr>

    <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student["name"]; ?></td>
            <td><?php echo $student["grade"]; ?></td>
            <td><?php echo $student["age"]; ?></td>
            <td><?php echo calculateStatus($student["grade"]); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Statistics</h2>

<p>Highest Grade: <?php echo $highestGrade; ?></p>
<p>Lowest Grade: <?php echo $lowestGrade; ?></p>
<p>Average Grade: <?php echo $averageGrade; ?></p>
<p>Number of Passed Students: <?php echo $passedCount; ?></p>

</body>
</html>