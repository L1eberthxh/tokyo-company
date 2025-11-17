<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $product_id = intval($_POST['id']);
    $quantity = max(1, intval($_POST['quantity'] ?? 1));

    if (empty($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'quantity' => $quantity,
            'product_id' => $product_id
        ];
    }

    $return_url = $_POST['return_url'] ?? '../maincss/good.php';
    header("Location: $return_url");
    exit();
}

header("Location: ../maincss/good.php");
exit();
?>