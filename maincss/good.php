<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "users");
if (!$con) die("Ошибка БД");

$page_title = "Каталог товаров";
?>

<?php include '../templates/header.php'; ?>

<div style="padding: 20px 0;">
    <form method="get" style="margin-bottom: 20px;">
        <select name="categoryselect">
            <option value="">Все категории</option>
            <?php
            $sql = "SELECT * FROM category";
            $category = mysqli_query($con, $sql);
            foreach ($category as $cat): ?>
                <option value="<?= $cat['category_id'] ?>" <?= (isset($_GET['categoryselect']) && $_GET['categoryselect'] == $cat['category_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="sort">
            <option value="">По умолчанию</option>
            <option value="price_asc" <?= ($_GET['sort'] ?? '') == 'price_asc' ? 'selected' : '' ?>>По возрастанию цены</option>
            <option value="price_desc" <?= ($_GET['sort'] ?? '') == 'price_desc' ? 'selected' : '' ?>>По убыванию цены</option>
        </select>
        <button type="submit" style="padding: 8px 16px;">Применить</button>
    </form>

    <?php
    $sql = "SELECT * FROM products";
    $sort = $_GET['sort'] ?? '';
    if ($sort === 'price_asc') $sql .= " ORDER BY price ASC";
    elseif ($sort === 'price_desc') $sql .= " ORDER BY price DESC";

    $categoryselect = $_GET['categoryselect'] ?? '';
    if (!empty($categoryselect)) {
        $categoryselect = intval($categoryselect);
        $sql .= " WHERE category_id = $categoryselect";
    }

    $products = mysqli_query($con, $sql);
    ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">

        <!-- <?php if (mysqli_num_rows($products) > 0): ?> -->
            
            <?php while ($product = mysqli_fetch_assoc($products)): ?>
                <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: white;">
                    <img src="<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: 180px; object-fit: cover;">
                    <div style="padding: 15px;">
                        <h3 style="margin: 0 0 10px; font-size: 18px;"><?= htmlspecialchars($product['name']) ?></h3>
                        <p style="margin: 0; font-weight: bold; color: #d32f2f;"><?= $product['price'] ?> руб.</p>
                        <form action="../cart/basket.php" method="POST" style="margin-top: 10px;">
                            <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
                            <input type="hidden" name="return_url" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                            <input type="number" name="quantity" value="1" min="1" max="99" style="width: 60px; padding: 5px;">
                            <button type="submit" name="action" value="add" style="padding: 8px 12px; background: #007bff; color: white; border: none; border-radius: 4px; margin-left: 5px;">
                                В корзину
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="grid-column: 1 / -1; text-align: center; color: #666;">Товары отсутствуют.</p>
        <?php endif; ?>
    </div>
</div>
