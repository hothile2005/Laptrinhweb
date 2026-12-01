<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    $colors = array("Le"=> 21, "Phat"=> 19, "Thoa"=> 19);
    foreach ($colors as $key => $value) {
        echo "<p> $key: $value</p>";
    }
?>
</body>
</html>