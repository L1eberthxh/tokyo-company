<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial">
    <link rel="stylesheet" href="/maincss/main.css">
    <title><?= isset($title) ? $title: 'каталог'?> </title>
    <body>
    <header class="header">    
    <div class="container">
        <div class="header-flex">
            <h2 class="logo">Tokyo Company</h2>
            <ul class="header-links">
                <li class="link"><a href="http://tokyo-company/">Home</a></li>
                <li class="link"><a href="#">About</a></li>
                <li class="link"><a href="#">Contact</a></li>
                <li class="link"><a href="#">Testimonials</a></li>
            </ul>
            <nav>
                <div class="header-links-btn">
                <button class="btn">Navigation &bigtriangledown;
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Testimonials</a></li>
                    </ul>
                </button>
            </div>
        </nav>
            <ul class="cart">
                
              <li><a href="../cart/cart.php"><img src="../media/Group(1).svg" alt="cart"></a></li>
                    <li><a href="http://tokyo-company/user.php" class="profile-link"><img src="../media/profile.png" alt="profile" class="profile-icon"></a></li>
                    <li><a href="#" class="button">Order Now</a></li>
            </ul>
    </div>
</header>
