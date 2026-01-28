<?php
require_once "koneksi.php";

$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM barang WHERE id_barang='$id'")->fetch_assoc();

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $jenis = $_POST['jenis'];

    $koneksi->query("UPDATE barang SET 
        nama='$nama',
        harga='$harga',
        jenis='$jenis'
        WHERE id_barang='$id'
    ");

    header("Location: tampiladmin.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body class="container">

<h2>Edit Barang</h2>

<form method="POST" class="form-horizontal">

    <div class="form-group">
        <label class="col-sm-2 control-label">ID Barang</label>
        <div class="col-sm-4">
            <input type="text" class="form-control" value="<?= $data['id_barang'] ?>" disabled>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Nama</label>
        <div class="col-sm-4">
            <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Harga</label>
        <div class="col-sm-4">
            <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Jenis</label>
        <div class="col-sm-4">
            <input type="text" name="jenis" class="form-control" value="<?= $data['jenis'] ?>" required>
        </div>
    </div>

    <button type="submit" name="update" class="btn btn-warning">
        <span class="glyphicon glyphicon-refresh"></span> Update
    </button>

    <a href="tampiladmin.php" class="btn btn-default">Kembali</a>

</form>

</body>
</html>
