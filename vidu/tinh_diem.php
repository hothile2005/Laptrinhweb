
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tính điểm trung bình</title>
</head>
<?php 
    include("tinh_diem1.php");
?>
<body>

    <h2>TÍNH ĐIỂM TRUNG BÌNH</h2>

    <form action="" method="POST">

        <!-- Chọn năm học -->
        <label>Năm học:</label>
        <select name="namHoc">
            <option value="1">Năm nhất</option>
            <option value="2">Năm hai</option>
        </select>

        <br><br>

        <!-- Nhập điểm -->
        <label>Điểm học kỳ 1:</label>
        <input type="number" name="hk1" step="0.1" min="0" max="10" required>

        <br><br>

        <label>Điểm học kỳ 2:</label>
        <input type="number" name="hk2" step="0.1" min="0" max="10" required>

        <br><br>

        <button type="submit" name="tinh">Tính điểm</button>
        

    </form>

</body>
</html>
