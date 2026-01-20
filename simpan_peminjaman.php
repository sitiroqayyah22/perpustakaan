<?php
include 'koneksi.php';

$id_mahasiswa = $_POST['id_mahasiswa'];
$id_buku      = $_POST['id_buku'];
$id_petugas  = $_POST['id_petugas'];
$tgl_pinjam  = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];
$status      = $_POST['status'];

$query = mysqli_query($koneksi, "
    INSERT INTO tabel_peminjaman 
    (id_mahasiswa, id_buku, id_petugas, tgl_pinjam, tgl_kembali, status)
    VALUES
    ('$id_mahasiswa','$id_buku','$id_petugas','$tgl_pinjam','$tgl_kembali','$status')
");

if ($query) {
    header("Location: index.php");
} else {
    echo "Gagal menyimpan data";
}
?>
