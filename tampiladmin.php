<?php
require_once "koneksi.php";
$result = $koneksi->query("SELECT * FROM barang ORDER BY id_barang ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body class="container">

<h2 class="text-center">Data Barang</h2>
<a href="tambah.php" class="btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Tambah Barang</a>
<br><br>

<table class="table table-bordered table-striped">
    <thead>
        <tr class="info">
            <th>ID Barang</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Jenis</th>
            <th width="140">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id_barang'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['harga'] ?></td>
            <td><?= $row['jenis'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-warning btn-sm">
                    <span class="glyphicon glyphicon-pencil"></span>
                </a>

                <a href="hapus.php?id=<?= $row['id_barang'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus data?');">
                    <span class="glyphicon glyphicon-trash"></span>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
 <div class="col-md-4">
    <button class="btn btn-primary" onclick="window.location.href='dashboard.php'">
        Kembali
    </button>
</div>
</body>
</html>
