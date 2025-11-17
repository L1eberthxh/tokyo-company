<?php
$title='Каталог';
include '../auth/config.php';
?>
<?php include 'good.php' ?>
<link rel="stylesheet" href="./catalog.css">
<div class="icon-stl">
    <?php
    $sql = "SELECT * FROM products";
    $products = mysqli_query($con, $sql);
    ?>
    

        <!-- <?php include '../templates/footer.php'; ?> -->



        

