<?php
session_start(); //Запуск сессии
include 'config.php'; //подключение к бд

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    //получение данных пользователя
    $query = "SELECT password FROM users WHERE username = '$username'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) >0){
        $row = mysqli_fetch_assoc($result);
        if ($row['password'] === $password) {
            $_SESSION['username'] = $username; //установка сессии переменной
            echo "Вход успешен! Добро пожаловать," .$_SESSION['username'] . "!";
        } else{
            echo "Неверное имя пользователя или пароль.";
    }
} else{
    echo "Пользователь не найден." ;
}

    mysqli_close($con) ; //закрытие соединения
} else {
    include 'login_form.php'; //отображение формы входа, если метод не POST
}

header("Location: http://tokyo-company/");
    exit();

?>