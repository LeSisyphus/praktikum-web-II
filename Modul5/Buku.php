<?php
require_once "Model.php";

if (isset($_GET['hapus'])) {
    hapusBuku($_GET['hapus']);
    header("Location: Buku.php");
    exit;
}

$dataBuku = ambilSemuaBuku();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>Data Buku</h1>
        <p>Halaman untuk melihat dan mengelola data buku</p>
    </header>

    <main class="container">
        <section class="card">
            <div class="action-bar">
                <a href="Index.php" class="btn btn-secondary">Kembali</a>
                <a href="FormBuku.php" class="btn btn-primary">Tambah Buku</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($dataBuku) > 0): ?>
                            <?php while ($buku = mysqli_fetch_assoc($dataBuku)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($buku['id_buku']); ?></td>
                                    <td><?= htmlspecialchars($buku['judul_buku']); ?></td>
                                    <td><?= htmlspecialchars($buku['penulis']); ?></td>
                                    <td><?= htmlspecialchars($buku['penerbit']); ?></td>
                                    <td><?= htmlspecialchars($buku['tahun_terbit']); ?></td>
                                    <td>
                                        <a href="FormBuku.php?id=<?= $buku['id_buku']; ?>" class="btn btn-warning btn-small">Ubah</a>
                                        <a href="Buku.php?hapus=<?= $buku['id_buku']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty">Belum ada data buku.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
