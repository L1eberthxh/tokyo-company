<?php
$host = "localhost";
$username = "root";
$password = "root";
$db = "users";

$con = mysqli_connect($host, $username, $password, $db);

?>
<?php
session_start();

    if ($_SERVER ["REQUEST_METHOD"] == "POST"){
        $query = "DELETE FROM users WHERE username = '". $_SESSION['username'] . "'";
        $result = mysqli_query($con, $query);
        session_destroy();
        header('Location: ../auth/registration_form.php');
    } else {
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подтверждение удаления аккаунта</title>
</head>
<body>
    <h2>Вы уверены, что хотите удалить свой аккаунт?</h2>
    <form method="POST" action="">
        <button type="submit">Удалить аккаунт</button>
        <a href="../user.php">Отмена</a> 
    </form>
</body>
</html>

<?php
}
?>
