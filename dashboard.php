<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <style>
        body {
            margin-top: 40px;
        }
        .menu-card {
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
            transition: 0.3s;
        }
        .menu-card:hover {
            background: #f5f5f5;
            cursor: pointer;
        }
    
    </style>
</head>
<body class="container">

    <h2>Halo, <?= $_SESSION['admin'] ?>!</h2>
    <a href="logout.php" class="btn btn-danger pull-right">Logout</a>
    <br><br>

    <h3>Menu Admin</h3>
    <div class="row">

       <div class="col-md-4">
    <button class="btn btn-primary" onclick="window.location.href='tampiladmin.php'">
        Kelola Barang
    </button>
</div>

       <div class="col-md-4">
    <button class="btn btn-primary" onclick="window.location.href='tampil-pesanan.php'">
        Kelola Pesanan
    </button>
</div>


</body>
</html>
