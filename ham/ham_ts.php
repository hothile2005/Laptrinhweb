<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        function chuoi($chu){
            $hello = "Xin chao" .$chu;
            return $hello;
        }
        echo chuoi(" PNV");


        function chuoi_kts(){
            echo "Xin chao cac ban PNV";
        }
        chuoi_kts();
    ?>
</body>
</html>