<?php
session_start();
$host = "localhost";
$username = "root";
$password = "";
$db = "users";

$con = mysqli_connect($host, $username, $password, $db);


if (!isset($_SESSION['username'])) {
    header("Location: users.php");
    exit();
}



if (!$con) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newusername = mysqli_real_escape_string($con, $_POST['username']);
    $newemail = mysqli_real_escape_string($con, $_POST['email']);
    $newpassword = mysqli_real_escape_string($con, $_POST['password']);
    
    
    
    $sql = "UPDATE users SET username = '$newusername', password = '$newpassword', email = '$newemail' WHERE username = '" . $_SESSION['username'] . "'";
    
    if (mysqli_query($con, $sql)) {
        
        $_SESSION['username'] = $newusername;
        echo "Данные успешно обновлены!";
    } else {
        echo "Ошибка: " . mysqli_error($con);
    }
    
    mysqli_close($con);
    header("Location: ../user.php");
    exit();
}
?>