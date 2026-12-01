<?php
session_start();

if (!isset($_SESSION['products'])) {
    require __DIR__ . '/san_pham.php';

    $_SESSION['products'] = [];

    foreach ($products as $id => $product) {
        $_SESSION['products'][$id] = [
            'id' => $id,
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image']
        ];
    }
}