<?php
    class xe{
        public $mau;
        public $tocdo;

        function chay(){
            echo"xe dang chay voi toc do".$this->tocdo . "km/h";

        }

    }

$xe1 = new xe();
$xe1->mau="đỏ";
$xe1->tocdo=100;
$xe1->chay();  

echo "<br> xe có màu ". $xe1->mau ." và toc do " .$xe1->tocdo. "km/m";
?>
