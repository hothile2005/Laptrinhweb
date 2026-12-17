<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <?php 
    
        include("hello.php");
    ?>

<body>
    
    <form action=" " method="post" name="hello">
        <input type="text" name="hi">
        <button type="submit">OK</button>
        <p>Kq: <?php hienthi($xinchao); ?> </p>
    </form>
</body>
</html>