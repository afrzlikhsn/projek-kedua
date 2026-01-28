<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = $_POST['nama_pemesan'];
    $telepon= $_POST['telepon'];
    $email  = $_POST['email'];
    $produk = $_POST['produk'];
    $jumlah = $_POST['jumlah'];

    $sql = "INSERT INTO pesanan (nama_pemesan, telepon, email, produk, jumlah) 
            VALUES ('$nama', '$telepon', '$email', '$produk', '$jumlah')";
    $result = mysqli_query($koneksi, $sql);

    if ($result) {
        echo "<script>alert('Pesanan berhasil disimpan'); window.location='form-pesanan.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan pesanan');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pemesanan</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
      .navbar {
        background-color: #030303;
      }

      .navbar a:hover {
        color: #6f7177 !important;
        text-decoration: underline;
      }

      body {
        padding-top: 60px;
      }
      </style>
</head>
<body>
  <nav class="navbar navbar-default navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="index.html">afrizal fashion</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
         <ul class="nav navbar-nav navbar-right">
          <li><a href="index.php">Home<span class="glyphicon glyphicon-home"></span></a></li>
          <li><a href="about.php">T-shirt<span class="glyphicon glyphicon-shopping-cart"></span></a></a></li>
          <li ><a href="hoodie.php">Hoodie<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
          <li><a href="celana.php">celana<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
          <li class="active"><a href="form-pesanan.php">Pemesanan<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
          <li><a href="kontak.php">Contact<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
          <li><a href="tampilbarang.php">Produk<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
          <li><a href="login.php">Admin<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
 </ul>
        </ul>
      </div>
    </nav>
<div class="container mt-5">
  <h2 class="text-center">Form Pemesanan Produk</h2>
  <form method="POST" action="">
    <div class="form-group">
      <label>Nama Lengkap</label>
      <input type="text" name="nama_pemesan" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Telepon</label>
      <input type="text" name="telepon" class="form-control">
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control">
    </div>
    <div class="form-group">
      <label>Produk</label>
      <select name="produk" class="form-control" required>
         <option value="">-- Pilih Jenis pakaian --</option>
                <option value="Baju Carhartt  - Rp 200.000">Baju Carhartt  - Rp 200.000</option>
                <option value="T-shirt Polo Lacoste - Rp 150.000">T-shirt Polo Lacoste - Rp 150.000</option>
                <option value="T-shirt MarkGonjales - Rp 80.000">T-shirt MarkGonjales - Rp 80.000</option>
                <option value="T-shirt Nike - Rp 120.000">T-shirt Nike - Rp 120.000</option>
                <option value="T-shirt Umbro - Rp 80.000">T-shirt Umbro - Rp 80.000</option>
                <option value="T-shirt Jim Beam - Rp 80.000">T-shirt Jim Beam - Rp 80.000</option>
                <option value="T-shirt Uniqlo - Rp 110.000">T-shirt Uniqlo - Rp 110.000</option>
                <option value="T-shirt Kappa - Rp 120.000">T-shirt Kappa - Rp 120.000</option>
              <option value="Hoodie Dikies - Rp 230.000">Hoodie Dikies - Rp 230.000"</option>
<option value="hoodie pancoat - Rp 230.000">"hoodie pancoat - Rp 230.000</option>  <option value="hoodie adidas - Rp 220.000">hoodie adidas - Rp 220.000</option>
          <option value="hoodie kappa - Rp 230.000">hoodie kappa - Rp 230.000</option>
          <option value="Celana Carhart - Rp 100.000">Celana Carhart - Rp 100.000</option>
          <option value="celana denim GAP  - Rp 80.000">celana denim GAP  - Rp 80.000</option>
          
      </select>
    </div>
    <div class="form-group">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Pesan</button>
  </form>
</div>
</body>
</html>