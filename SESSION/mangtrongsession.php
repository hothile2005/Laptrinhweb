<?php
session_start();
if (!isset($_SESSION['sanpham'])) {
    $_SESSION['sanpham']= [
        [
            "id" => "h1",
            "name" => "áo thun basic",
            "price" => 100000,
            "img" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRwaDWPPno3V9yzkR3gKD-9QYstP_vnMciCUpCKErc9Ww&s=10"
            ],
        [
            "id" => "h2",
            "name" => "quần jeans",
            "price" => 200000,
            "img" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRwaDWPPno3V9yzkR3gKD-9QYstP_vnMciCUpCKErc9Ww&s=10"
        ],
        [
            "id" => "h3",
            "name" => "áo sơ mi",
            "price" => 300000,
            "img" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRwaDWPPno3V9yzkR3gKD-9QYstP_vnMciCUpCKErc9Ww&s=10"
        ]
    ];

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h1 class="mb-4">Danh sách sản phẩm</h1>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($_SESSION['sanpham'] as $product): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img
                        src="<?= htmlspecialchars($product['img'], ENT_QUOTES, 'UTF-8') ?>"
                        class="card-img-top"
                        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                        style="height: 280px; object-fit: cover;">

                    <div class="card-body">
                        <h5 class="card-title">
                            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                        </h5>

                        <p class="card-text">
                            Mã: <?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p class="card-text fw-bold text-danger">
                            <?= number_format($product['price'], 0, ',', '.') ?>đ
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>