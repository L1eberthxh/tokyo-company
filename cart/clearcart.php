<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'clear') {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}
?>