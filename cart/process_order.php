<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$db = "users";
$con = mysqli_connect($host, $username, $password, $db);


if (!isset($_SESSION['username']) || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: ../maincss/catalog.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_SESSION['username'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $payment_method = $_POST['payment_method'];


$total_price = 0;
foreach ($_SESSION['cart'] as $product_id => $item) {
    $sql_product = "SELECT price FROM products WHERE product_id = '$product_id'";
    $result = mysqli_query($con, $sql_product);
    $row = mysqli_fetch_assoc($result);
}
}

$sql_order = "INSERT INTO orders (username, total_price, address, phone, payment_method, status)
                VALUES ('$username', '$total_price', '$address', '$phone', '$payment_method', 'новый')";

if (mysqli_query($con, $sql_order)) {
    $order_id = mysqli_insert_id($con);


foreach ($_SESSION['cart'] as $product_id => $item) {
    $sql_product = "SELECT price FROM products WHERE product_id = '$product_id'";
    $result = mysqli_query($con, $sql_product);
    if ($row = mysqli_fetch_assoc($result)) {
        $price = $row['price'];
        $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price)
                    VALUES ('$order_id', '$product_id', '{$item['quantity']}', '$price')";
        mysqli_query($con, $sql_item);
    }
}

unset($_SESSION['cart']);
?>

<div style="text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 8px; max-width: 600px; margin: 40px auto;">
    <h2 style="color: #28a745; margin-bottom: 20px;">Ваш заказ успешно оформлен!</h2>
<p style="font-size: 18px; margin-bottom: 30px;">
        Номер заказа: <strong>#<?= $order_id ?></strong><br>
        Мы свяжемся с вами для подтверждения доставки.
    </p>
<div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
        
        <a href="../maincss/catalog.php" style="padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
            Вернуться в каталог
        </a>
    </div>
</div>
<? } else {
    echo "Ошибка при оформлении заказа: " . mysqli_error($con);
    }

mysqli_close($con);