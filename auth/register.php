<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    //Вставка данных в таблицу пользователей
    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if (mysqli_query($con, $query)) {
        $_SESSION['username'] = $username; //установка сессионной переменной
        echo "Регистрация успешна! Добро пожаловать, " . $_SESSION['username'] . "!";
    } else {
        echo "Ошибка: " . mysqli_error($con);
    }
    mysqli_close($con); // Закрытие соединения
} else {
    include 'registration_form.php'; // Отображение формы регистрации, если метод не POST
}

header("Location: http://tokyo-company/");
    exit();



?>