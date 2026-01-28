
<?php
// tampil_barang.php
require_once 'koneksi.php';

// ambil data dari tabel barang
$sql = "SELECT id_barang, nama, harga, jenis FROM barang ORDER BY id_barang ASC";
$result = $koneksi->query($sql);

if ($result === false) {
    die("Query error: " . $koneksi->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ce'es Trhifting </title>
     <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
   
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
    
      #carousel img {
       height: 800px; ;
       width: 100%;
      }
        body { font-family: Arial, Helvetica, sans-serif; padding: 20px; }
    table { border-collapse: collapse; width: 100%; max-width: 900px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background:#f4f4f4; }
    tr:nth-child(even){ background:#fbfbfb; }
     
     </style>
</head>
<body>
     <nav class="navbar navbar-default navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="index.html">Ce'es Trhifting</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
          <li ><a href="index.php">Home<span class="glyphicon glyphicon-home"></span></a></li>
          <li><a href="About.php">T-shirt<span class="glyphicon glyphicon-shopping-cart"></span></a></a></li>
          <li><a href="hoodie.php">Hoodie<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
          <li><a href="celana.php">celana<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
           <li><a href="form-pesanan.php">Pemesanan<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
          <li><a href="kontak.php">Contact<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
          <li class="active"><a href="tampilbarang.php">Produk<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
          <li><a href="login.php">Admin<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
        </ul>
        </ul>
      </div>
    </nav>
<h2>Daftar Barang</h2>
  <p>Total: <?php echo $result->num_rows; ?> record</p>

  <table>
    <thead>
      <tr>
        <th>ID Barang</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Jenis</th>
      </tr>
    </thead>
    <tbody>
    <?php if ($result->num_rows > 0): 
        while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['id_barang']); ?></td>
          <td><?php echo htmlspecialchars($row['nama']); ?></td>
          <td><?php echo htmlspecialchars($row['harga']); ?></td>
          <td><?php echo htmlspecialchars($row['jenis']); ?></td>
        </tr>
    <?php endwhile;
    else: ?>
      <tr><td colspan="4">Tidak ada data.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>

  <?php
  $result->free();
  $koneksi->close();
  ?>

<footer class="text-center p-3 mt-5">
  <p>&copy; 2025 Ce'es Trhifting All rights reserved.</p>
  <p>Instagram: @cees_trift | WhatsApp: 0859180466010</p>
</footer>
</body>
</html>
</body>
</html>