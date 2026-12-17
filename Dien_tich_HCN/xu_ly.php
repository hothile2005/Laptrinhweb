<?php
if (isset($_POST['length'], $_POST['width'])
    && is_numeric($_POST['length'])
    && is_numeric($_POST['width'])) {
    $dien_tich = (float) $_POST['length'] * (float) $_POST['width'];
    echo "<h4>Diện tích hình chữ nhật là: " . $dien_tich . "</h4>";
    // if($dien_tich > 90) {
    //     $kq = "xuat sac";
    // }
    // elseif($dien_tich >80){
    //     $kq = "gioi";
    // }
    // elseif($dien_tich >70){
    //     $kq = "kha";
    // }
    // elseif($dien_tich >60){
    //     $kq = "trung binh";
    // }
    // elseif($dien_tich >50){
    //     $kq = "yeu";
    // } 
    // else {
    //     $kq = "nho qua";
    // }

    switch (true) {
    case $dien_tich > 90:
        $kq = 'xuat sac';
        break;

    case $dien_tich > 80:
        $kq = 'gioi';
        break;

    case $dien_tich > 70:
        $kq = 'kha';
        break;

    case $dien_tich > 60:
        $kq = 'trung binh';
        break;

    case $dien_tich > 50:
        $kq = 'yeu';
        break;

    default:
        $kq = 'nho qua';
}
    echo "Ket qua: " . $kq;
}
?>  