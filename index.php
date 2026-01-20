<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT p.*, 
           m.nama AS nama_mahasiswa,
           b.judul AS judul_buku,
           t.nama_petugas
    FROM tabel_peminjaman p
    JOIN tabel_mahasiswa m ON p.id_mahasiswa = m.id_mahasiswa
    JOIN tabel_buku b ON p.id_buku = b.id_buku
    JOIN tabel_petugas t ON p.id_petugas = t.id_petugas
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>

    <!-- BOOTSTRAP (INI YANG BIKIN WARNA) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-3">Data Peminjaman Perpustakaan</h3>

    <a href="tambah_peminjaman.php" class="btn btn-primary mb-3">
        + Tambah Peminjaman
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Mahasiswa</th>
                <th>Buku</th>
                <th>Petugas</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $no = 1; 
        if (mysqli_num_rows($query) == 0) {
            echo "<tr><td colspan='8' class='text-center'>Belum ada data peminjaman</td></tr>";
        } else {
            while($data = mysqli_fetch_assoc($query)) { 
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['nama_mahasiswa'] ?></td>
                <td><?= $data['judul_buku'] ?></td>
                <td><?= $data['nama_petugas'] ?></td>
                <td><?= $data['tgl_pinjam'] ?></td>
                <td><?= $data['tgl_kembali'] ?></td>
                <td>
                    <span class="badge bg-success"><?= $data['status'] ?></span>
                </td>
                <td>
                    <a href="hapus_peminjaman.php?id=<?= $data['id_pinjam'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Hapus data?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php 
            } 
        } 
        ?>
        </tbody>
    </table>
</div>

</body>
</html>
