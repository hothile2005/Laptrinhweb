<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form oop</title>
</head>
<body>
    <form action="form_xuly.php" method="POST">
        <input type="text" name="name" id="" placeholder="Nhap ten SV" required>
        <br>
        <input type="number" name="age" id="" placeholder="Nhap tuoi SV" required>
        <br>
        <button type="submit" name="submit">Submit</button>
        <p>
            <?php
            if (isset($student1)) {
                $student1->showInfo();
            }
            ?>
        </p>
    </form>
</body>
</html>