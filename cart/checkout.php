<link rel="stylesheet" href="style.css">
<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$db = "users";

$con = mysqli_connect($host, $username, $password, $db);


if (!isset($_SESSION['username'])) {
    header("Location: ../auth/registration_form.php");
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}



$total_price = 0;
$cart_items = [];

foreach ($_SESSION['cart'] as $product_id => $item) {
    $product_id = intval($product_id);
    $sql = "SELECT * FROM products WHERE product_id = $product_id";
    $result = mysqli_query($con, $sql);
    if ($result && $product = mysqli_fetch_assoc($result)) {
        $item_total = $product['price'] * intval($item['quantity']);
        $total_price += $item_total;
        $cart_items[] = [
            'product' => $product,
            'quantity' => $item['quantity'],
            'item_total' => $item_total
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа</title>
    <link rel="stylesheet" href="../maincss/style.css">
</head>
<body>

<h2>Оформление заказа</h2>

<form method="POST" action="process_order.php" >
    <h3>Товары:</h3>
    <div style="margin-bottom: 20px;">
        <?php foreach ($cart_items as $item): ?>
            <div style="display: flex; justify-content: space-between; padding: 10px; border-bottom: 1px solid #eee;">
                <span><?php echo htmlspecialchars($item['product']['name']); ?> × <?php echo $item['quantity']; ?></span>
                <span><?php echo $item['item_total']; ?> руб.</span>
            </div>
        <?php endforeach; ?>
        <div style="font-weight: bold; margin-top: 10px; text-align: right;">
            Итого: <?php echo $total_price; ?> руб.
        </div>
    </div>

    <h3>Доставка</h3>
    <label>Адрес доставки:<br>
        <textarea name="shipping_address" required style="width: 100%; height: 80px;"></textarea>
    </label><br><br>

    <label>Телефон:<br>
        <input type="text" name="phone" required placeholder="+7 (999) 123-45-67" pattern="\+?[0-9\s\-\(\)]{10,}" style="width: 100%; padding: 8px;">
    </label><br><br>

    <h3>Оплата</h3>
    <label><input type="radio" name="payment_method" value="cash" required> Наличными при получении</label><br>
    <label><input type="radio" name="payment_method" value="card"> Картой курьеру</label><br>
    <label><input type="radio" name="payment_method" value="online"> Онлайн (оплата на сайте)</label><br><br>

    <button type="submit" style="padding: 5px 10px; background: #007bff; color: white; 
    border: none; border-radius: 4px; margin-left: 5px;"> Оформить заказ </button>
</form>
</body>
</html>