<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM tabel_peminjaman WHERE id_pinjam='$id'");

header("Location: index.php");
?>
