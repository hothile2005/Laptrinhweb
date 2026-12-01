  <?php

     if (isset($_POST['tinh'])) {

         // Lấy dữ liệu từ input
         $namHoc = $_POST['namHoc'];
         $hk1 = $_POST['hk1'];
         $hk2 = $_POST['hk2'];

         // Tính điểm trung bình theo năm học
         switch ($namHoc) {

             case 1:
                 $diemTB = ($hk1 + $hk2) / 2;
                 break;

             case 2:
                 $diemTB = ($hk1 + $hk2 *2) / 3;
                 break;

         }

         // Xuất kết quả
         echo "<h3>Kết quả:</h3>";
         echo "Năm học: Năm " . $namHoc . "<br>";
         echo "Điểm trung bình: " . $diemTB;

     }

     ?>