<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pesanan</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="text-center">Data Pesanan Produk</h2>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Pemesan</th>
        <th>Telepon</th>
        <th>Email</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Tanggal Pesan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");
      while ($row = mysqli_fetch_assoc($sql)) {
          echo "<tr>
                  <td>{$row['id_pesanan']}</td>
                  <td>{$row['nama_pemesan']}</td>
                  <td>{$row['telepon']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['produk']}</td>
                  <td>{$row['jumlah']}</td>
                  <td>{$row['tanggal_pesan']}</td>
                  <td>
                    <a href='hapus-pesanan.php?id={$row['id_pesanan']}' 
                       class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Yakin ingin menghapus pesanan ini?');\">
                       Hapus
                    </a>
                  </td>
                </tr>";
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>