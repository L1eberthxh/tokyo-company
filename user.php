<?php 
session_start();

$host = "localhost";
$username_db = "root";
$password_db = "";
$db = "users";

$con = mysqli_connect($host, $username_db, $password_db, $db);

if (!$con) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

$current_user = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username = '$current_user'";
$result = mysqli_query($con, $sql);
$user_data = mysqli_fetch_assoc($result);

mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Личный кабинет - Tokyo Company</title>
  <link rel="stylesheet" href="../maincss/main.css">
  <link rel="stylesheet" href="../maincss/userprofile.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap');
  </style>
</head>
<body>
  <header class="header">
    <div class="container">
      <div class="header-flex">
        <h2 class="logo">Tokyo Company</h2>
        <ul class="header-links">
          <li class="link"><a href="../index.php">Home</a></li>
          <li class="link"><a href="#">About</a></li>
          <li class="link"><a href="#">Contact</a></li>
          <li class="link"><a href="#">Testimonials</a></li>
        </ul>
        <nav>
          <div class="header-links-btn">
            <button class="btn">Navigation &bigtriangledown;
              <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">Testimonials</a></li>
              </ul>
            </button>
          </div>
        </nav>
        <ul class="cart">
          <li><img src="../media/Group(1).svg" alt="cart"></li>
          <li><a href="#" class="button">Order Now</a></li>
        </ul>
      </div>
    </div>
  </header>

  <div class="dashboard-container">
    <div class="sidebar-items">
      <a href="http://tokyo-company/" class="sidebar-item"><span class="icon">🏠</span> Main page</a>
      <a href="http://tokyo-company/cart/cart.php" class="sidebar-item"><span class="icon">📦</span> Orders</a>
      <a href="http://tokyo-company/maincss/catalog.php" class="sidebar-item"><span class="icon">📚</span> Catalog</a>
      <a href="user.php" class="sidebar-item active"><span class="icon">👤</span> Account Profile</a>
    </div>

    <!-- ПРОФИЛЬ -->
    <div class="profile-container">
      <h1 class="main-title">Profile</h1>
      <div class="profile-section">
        <div class="profile-card">
          <img src="../media/avatar.png" alt="Аватар" class="avatar">
          <div class="profile-info">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p>
          </div>
        </div>
        <div class="profile-card">
          <div class="profile-info">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?></p> 
          </div>
        </div>
        <div class="profile-card">
          <div class="profile-info">
            <p><strong>Registration Date:</strong> <?php echo date('d.m.Y', strtotime($user_data['created_at'])); ?></p>
          </div>
        </div>
        <a href="../maincss/editingform.php" class="main-button edit-btn">Редактировать</a>
        <a href="../maincss/deleteacc.php" class="main-button edit-btn delete-btn">Удалить аккаунт</a>
      </div> 
    </div>
  </div>
</body>
</html>