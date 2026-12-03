<?php
session_start();

if (!isset($_SESSION['sp'])) {
    $_SESSION['sp'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tensp = trim($_POST['tensp'] ?? '');
    $gia = trim($_POST['gia'] ?? '');

    if ($tensp !== '' && is_numeric($gia)) {
        $_SESSION['sp'][] = [
            'tensp' => $tensp,
            'gia' => $gia
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <input type="text" name="tensp" id="tensp" placeholder="Nhap ten san pham" required>
        <input type="number" name="gia" id="gia" placeholder="Nhap gia san pham" required>
        <input type="submit" value="Them san pham">
    </form>
    <h3>Thêm sản phẩm mới</h3>
    
        <ul>
            <?php foreach ($_SESSION['sp'] as $sp): ?>
                <li>
                    <?= htmlspecialchars($sp['tensp'], ENT_QUOTES, 'UTF-8') ?>
                    - <?= htmlspecialchars($sp['gia'], ENT_QUOTES, 'UTF-8') ?> VNĐ
                </li>
            <?php endforeach; ?>
        </ul>
    

</body>


</html>