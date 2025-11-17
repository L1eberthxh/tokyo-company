<?php include '../templates/header.php'; ?>
<?php
session_start();
$host = "localhost";
$username = "root";
$password = "";
$db = "users";

$con = mysqli_connect($host, $username, $password, $db);


$page_title = "Корзина";

$total_price = 0;
?>

<div style="padding: 20px 0; max-width: 900px; margin: 0 auto;">

<?php if (!empty($_SESSION['cart'])): ?>
    <h2>Ваша корзина:</h2>
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <?php
        foreach ($_SESSION['cart'] as $product_id => $item):
            $product_id = intval($product_id);
            $sql = "SELECT * FROM products WHERE product_id = $product_id";
            $result = mysqli_query($con, $sql);
            $product = mysqli_fetch_assoc($result);
            if ($product):
                $item_total = $product['price'] * $item['quantity'];
                $total_price += $item_total;
        ?>
                <div style="display: flex; align-items: center; gap: 15px; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <img src="<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100px; height: auto; border-radius: 6px;">
                    <div style="flex: 1;">
                        <strong><?= htmlspecialchars($product['name']) ?></strong><br>
                       <strong style= "font-size: 18px;"><?= $item_total ?> руб.</strong>
                    </div>
                    <form action="cartupdate.php" method="POST" style="display: inline;">
                        <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" style="width: 60px; padding: 5px; text-align: center;">
                        <button type="submit" style="padding: 5px 10px; background: #007bff; color: white; border: none; border-radius: 4px; margin-left: 5px;">
                            Обновить
                        </button>
                    </form>
                </div>
        <?php
            endif;
        endforeach;
        ?>
        
    </div>

    <div style="margin: 25px 0; font-size: 22px; font-weight: bold; text-align: right; color: #d32f2f;">
        Итого: <?= $total_price ?> руб.
    </div>

    <div style="display: flex; gap: 15px; justify-content: flex-end; flex-wrap: wrap;">
        <form method="POST" action="clearcart.php">
            <button type="submit" name="action" value="clear" style="padding: 12px 20px; background: #dc3545; color: white; border: none; border-radius: 4px;">
                Очистить корзину
            </button>
        </form>

        <a href="checkout.php" style="padding: 12px 24px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
            Перейти к оформлению
        </a>
    </div>

<?php else: ?>
    <div style="text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 8px;">
        <h3>Корзина пуста</h3>
        <p style="color: #666; margin: 15px 0;">Добавьте товары из каталога</p>
        <a href="../maincss/good.php" style="color: #007bff; text-decoration: underline; font-weight: bold;">Вернуться в каталог</a>
    </div>
<?php endif; ?>

</div>

