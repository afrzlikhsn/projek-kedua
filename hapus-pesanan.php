<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM pesanan WHERE id_pesanan = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('Pesanan berhasil dihapus'); window.location='tampil-pesanan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus pesanan'); window.location='tampil-pesanan.php';</script>";
    }
} else {
    header("Location: tampil-pesanan.php");
    exit;
}
?>