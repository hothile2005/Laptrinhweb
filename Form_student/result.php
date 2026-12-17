<?php
require_once 'student.php';

$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$student = new Student($name, $age);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KET QUA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5 content-center radius-3 p-5 bg-white shadow-md">
        <h3 class="text-success text-info mb-4">Ket qua</h3>
        <?php $student->showInfo(); ?>
        <a href="index.php" class="btn btn-primary mt-3">Quay lai</a>
    </div>
</body>
</html>