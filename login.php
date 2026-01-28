<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <!-- Bootstrap 3 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <style>
        body {
            background: #f0f0f0;
        }
        .login-box {
            width: 360px;
            margin: 80px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="login-box">
    <h3 class="text-center">Login Admin</h3>
    <hr>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form action="proses_login.php" method="POST">
        <div class="form-group">
            <label>Nama Admin</label>
            <input type="text" name="Nama" class="form-control" required autofocus>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="pasword" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
</div>
<center> <div class="col-md-4">
    <button class="btn btn-primary" onclick="window.location.href='index.php'">
        Kembali
    </button>
</div></center>
</body>
</html>
