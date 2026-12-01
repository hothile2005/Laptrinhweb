<?php
require_once __DIR__ . '/products_session.php';

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? '';

if ($action === 'add') {
    $id = trim($_POST['id'] ?? '');

if ($id === '' || isset($_SESSION['products'][$id])) {
    die('Mã sản phẩm bị trống hoặc đã tồn tại.');
}

    $_SESSION['products'][$id] = [
        'id' => $id,
        'name' => trim($_POST['name'] ?? ''),
        'price' => (float) ($_POST['price'] ?? 0),
        'image' => trim($_POST['image'] ?? '')
    ];
} elseif ($action === 'edit' && isset($_SESSION['products'][$id])) {
    $_SESSION['products'][$id]['name'] = trim($_POST['name'] ?? '');
    $_SESSION['products'][$id]['price'] = (float) ($_POST['price'] ?? 0);
    $_SESSION['products'][$id]['image'] = trim($_POST['image'] ?? '');
} elseif ($action === 'delete' && isset($_SESSION['products'][$id])) {
    unset($_SESSION['products'][$id]);
}

if ($action !== '') {
    header('Location: admin.php');
    exit;
}
$products = $_SESSION['products'];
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
    <form method="post">
        <input name="id" placeholder="Mã sản phẩm" required>
        <input type="hidden" name="action" value="add">
        <input name="name" placeholder="Tên sản phẩm" required>
        <input type="number" name="price" placeholder="Giá" min="0" required>
        <input type="url" name="image" placeholder="URL hình ảnh" required>
        <button type="submit">Thêm sản phẩm</button>
    </form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Hình ảnh</th>
            </tr>
            <th>Thao tác</th>
            
            <tbody>
                <?php foreach($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format($product['price'], 0, ',', '.') ?>đ</td>
                    <td>
                        <img src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                            width="100">
                    </td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id"
                                value="<?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <input name="name"
                                value="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <input type="number" name="price"
                                value="<?= (float) $product['price'] ?>" min="0" required>
                            <input type="url" name="image"
                                value="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <button type="submit">Lưu sửa</button>
                        </form>

                        <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id"
                                value="<?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
      
            </tbody>
       </thead>
    </table>
</body>
</html>