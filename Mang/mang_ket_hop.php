<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $course = array(
        "frontend" => array( 'title'=> 'Khóa học lập trình frontend', 'fee' => 1200000),
        "PHP-MySQL" => array('title'=> "Khóa học lập trình PHP & MySQL", 'fee' => 1500000)
    );
    foreach ($course as $k => $v){
        echo "{$k}<br/>";
        echo "--{$v ['title']}<br/>";
        echo "--{$v ['fee']}<br/>";
    }
    ?>
</body>
</html>