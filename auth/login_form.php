<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
            font-family: Arial, sans-serif;
        }
        .login-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            margin-bottom: 25px;
            color: #333;
        }
        .input-group {
            margin-bottom: 20px;
            background-color: #d4d4d497;
            padding: 10px;
            border-radius: 10px;
            
        }
        input {
            width: 100%;
            padding: 8px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            background-color: transparent;
        }
        input:focus {
            outline: none;
            border-color: #e63946;
        }
        .login-btn {
            width: 65%;
            padding: 15px;
            background-color: #e63946;
            color: #fff;
            border: none;
            border-radius: 28px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        .login-btn:hover {
            background-color: #d00000;
        }
        .forgot-password {
            display: block;
            color: #e63946;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <form method="post" action="login.php">
    <div class="login-container">
        <h2>Log in</h2>
        <div class="input-group">
            <input type="text" id="email" name="username" placeholder="Email or username" required>
        </div>
        <div class="input-group">
            <input type="password" id="password" name="password" placeholder="Password" required>
        </div>
        <button class="login-btn">Log in</button></a>
        <a href="#" class="forgot-password">Forgot your password?</a>
    </div>
</form>
</body>
</html>
