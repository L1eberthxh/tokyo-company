<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование профиля</title>
    <link rel="stylesheet" href="../maincss/main.css">
    <link rel="stylesheet" href="../maincss/userprofile.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap');
    </style>
</head>
<body>
    <header class="header"></header>

    <div class="dashboard-container">
        <div class="sidebar-items"></div>
        <div class="profile-container">
            <h1 class="main-title">Редактирование профиля</h1>
            <form method="POST" action="editing.php">
                <div class="profile-section">
                    <div class="profile-card">
                        <label for="username"><strong>Имя:</strong></label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" required>
                    </div>
                    <div class="profile-card">
                        <label for="email"><strong>Email:</strong></label>
                        <input type="email" id="email" name="email" value="" required>
                    </div>
                    <div class="profile-card">
                        <label for="password"><strong>Пароль:</strong></label>
                        <input type="password" id="password" name="password" value="" required>
                    </div>

                    
                    
                
                    <button type="submit" class="main-button edit-btn">Сохранить изменения</button>
                    <a href="../user.php" class="main-button edit-btn" style="background-color: gray; margin-left: 10px;">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>