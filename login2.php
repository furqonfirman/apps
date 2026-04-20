<?php
session_start();

if(isset($_SESSION['pegawai_id']) || $_SESSION['pegawai_id'] != '') {
    header("Location: home-menu.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('../apps/laporan/assets/img/bg3.png') no-repeat center center fixed;
            background-size: cover;
            color: white;
        }

        .title {
            text-align: center;
            margin-top: 40px;
            font-size: 40px;
            font-weight: bold;
            letter-spacing: 4px;
        }

        .login-box {
            width: 380px;
            margin: 60px auto;
            background: rgba(255, 255, 255, 0.15);
            padding: 25px;
            border-radius: 10px;
            backdrop-filter: blur(4px);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
        }

        .tab {
            display: flex;
            justify-content: space-around;
            margin-bottom: 25px;
            font-size: 18px;
            cursor: pointer;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.3);
        }

        .tab div {
            padding: 8px 20px;
        }

        .tab .active {
            border-bottom: 3px solid orange;
            font-weight: bold;
        }

        .login-title {
            text-align: center;
            margin-bottom: 15px;
            font-size: 22px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 4px;
            box-sizing: border-box;
            display: block;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: orange;
            border: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 0px;
        }

        .forgot {
            margin-top: 12px;
            text-align: center;
            font-size: 13px;
        }

        .social {
            text-align: center;
            margin-top: 15px;
        }

        .social i {
            margin: 0 8px;
            font-size: 20px;
            cursor: pointer;
            color: white;
        }

        footer {
            margin-top: 60px;
            text-align: center;
            font-size: 12px;
            opacity: 0.8;
            color: black !important;
            font-weight: bold;
        }
    </style>

</head>

<body>
    <?php
    include("alert.php");
    ?>

    <div class="title">LOGIN</div>

    <div class="login-box">

        <div class="tab">
            <div class="active">Login</div>
        </div>

        <form action="cek_login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="btn-login">LOGIN</button>

        </form>

    </div>

    <footer>
        <span>&copy;</span> <?= date('Y'); ?> <span>S</span>
    </footer>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</body>

</html>