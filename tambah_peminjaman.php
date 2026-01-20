<?php
include 'koneksi.php';

// Ambil data untuk dropdown
$mahasiswa = mysqli_query($koneksi, "SELECT * FROM tabel_mahasiswa");
$buku      = mysqli_query($koneksi, "SELECT * FROM tabel_buku WHERE stok > 0");
$petugas   = mysqli_query($koneksi, "SELECT * FROM tabel_petugas");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Peminjaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-3">Tambah Peminjaman</h3>

    <form method="POST" action="simpan_peminjaman.php">

        <div class="mb-3">
            <label>Mahasiswa</label>
            <select name="id_mahasiswa" class="form-control" required>
                <option value="">-- Pilih Mahasiswa --</option>
                <?php while ($m = mysqli_fetch_assoc($mahasiswa)) { ?>
                    <option value="<?= $m['id_mahasiswa'] ?>">
                        <?= $m['nama'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Buku</label>
            <select name="id_buku" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                <?php while ($b = mysqli_fetch_assoc($buku)) { ?>
                    <option value="<?= $b['id_buku'] ?>">
                        <?= $b['judul'] ?> (stok: <?= $b['stok'] ?>)
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Petugas</label>
            <select name="id_petugas" class="form-control" required>
                <option value="">-- Pilih Petugas --</option>
                <?php while ($p = mysqli_fetch_assoc($petugas)) { ?>
                    <option value="<?= $p['id_petugas'] ?>">
                        <?= $p['nama_petugas'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="dipinjam">Dipinjam</option>
                <option value="dikembalikan">Dikembalikan</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>

    </form>
</div>

</body>
</html>
