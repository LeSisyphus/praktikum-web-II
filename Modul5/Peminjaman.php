<?php
require_once "Model.php";

if (isset($_GET['hapus'])) {
    hapusPeminjaman($_GET['hapus']);
    header("Location: Peminjaman.php");
    exit;
}

$dataPeminjaman = ambilSemuaPeminjaman();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>Data Peminjaman</h1>
        <p>Halaman untuk melihat dan mengelola data peminjaman</p>
    </header>

    <main class="container">
        <section class="card">
            <div class="action-bar">
                <a href="Index.php" class="btn btn-secondary">Kembali</a>
                <a href="FormPeminjaman.php" class="btn btn-primary">Tambah Peminjaman</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($dataPeminjaman) > 0): ?>
                            <?php while ($peminjaman = mysqli_fetch_assoc($dataPeminjaman)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($peminjaman['id_peminjaman']); ?></td>
                                    <td><?= htmlspecialchars($peminjaman['nama_member']); ?></td>
                                    <td><?= htmlspecialchars($peminjaman['judul_buku']); ?></td>
                                    <td><?= htmlspecialchars($peminjaman['tgl_pinjam']); ?></td>
                                    <td><?= htmlspecialchars($peminjaman['tgl_kembali']); ?></td>
                                    <td>
                                        <a href="FormPeminjaman.php?id=<?= $peminjaman['id_peminjaman']; ?>" class="btn btn-warning btn-small">Ubah</a>
                                        <a href="Peminjaman.php?hapus=<?= $peminjaman['id_peminjaman']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty">Belum ada data peminjaman</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
