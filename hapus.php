<?php
require_once "koneksi.php";

$id = $_GET['id'];

$koneksi->query("DELETE FROM barang WHERE id_barang='$id'");
header("Location: tampiladmin.php");
?>
