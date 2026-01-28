<?php
require_once "koneksi.php";

if (isset($_POST['simpan'])) {
    $id = $_POST['id_barang'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $jenis = $_POST['jenis'];

    $sql = "INSERT INTO barang VALUES ('$id','$nama','$harga','$jenis')";
    $koneksi->query($sql);
    header("Location: tampiladmin.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body class="container">

<h2>Tambah Barang</h2>

<form method="POST" class="form-horizontal">

    <div class="form-group">
        <label class="col-sm-2 control-label">ID Barang</label>
        <div class="col-sm-4">
            <input type="text" name="id_barang" class="form-control" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Nama</label>
        <div class="col-sm-4">
            <input type="text" name="nama" class="form-control" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Harga</label>
        <div class="col-sm-4">
            <input type="text" name="harga" class="form-control" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Jenis</label>
        <div class="col-sm-4">
            <input type="text" name="jenis" class="form-control" required>
        </div>
    </div>

    <button type="submit" name="simpan" class="btn btn-success">
        <span class="glyphicon glyphicon-save"></span> Simpan
    </button>

    <a href="tampiladmin.php" class="btn btn-default">Kembali</a>

</form>

</body>
</html>
