<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    $colors = array("red", "green", "blue");
    foreach ($colors as $color) {
        echo "<p style='color: $color;'> $color</p>";
    }
?>
</body>
</html>
