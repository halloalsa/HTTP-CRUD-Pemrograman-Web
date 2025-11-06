<?php
require "koneksi.php";

$id = $_GET['id'] ?? 0;
$query = "DELETE FROM pendaftar WHERE ID = $id";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location='index.php';</script>";
}
?>
