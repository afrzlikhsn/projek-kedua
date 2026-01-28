<?php
session_start();
require "koneksi.php";

$Nama    = $_POST['Nama'];
$pasword = $_POST['pasword'];

$query = "SELECT * FROM admin WHERE Nama='$Nama'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);

    if ($pasword === $row['pasword']) { 
        // password cocok (non-hash)
        $_SESSION['admin'] = $row['Nama'];
        header("Location: dashboard.php");
        exit;
    } else {
        $_SESSION['error'] = "Password salah!";
        header("Location: login.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Akun tidak ditemukan!";
    header("Location: login.php");
    exit;
}
?>
