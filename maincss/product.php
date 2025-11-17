<div>
<?php session_start();
include 'config.php';
foreach ($data_result as $product): ?>
    <div class="icon-style3">
    <div class="icon-styles3">
        <h3><?php echo $product['name']; ?></h3>
        <p><?php echo $product['description']; ?></p>
        <p><?php echo $product['image']; ?></p>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
        