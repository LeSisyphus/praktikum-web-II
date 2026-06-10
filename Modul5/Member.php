<?php
require_once "Model.php";

if (isset($_GET['hapus'])) {
    hapusMember($_GET['hapus']);
    header("Location: Member.php");
    exit;
}

$dataMember = ambilSemuaMember();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>Data Member</h1>
        <p>Halaman untuk melihat dan mengelola data member</p>
    </header>

    <main class="container">
        <section class="card">
            <div class="action-bar">
                <a href="Index.php" class="btn btn-secondary">Kembali</a>
                <a href="FormMember.php" class="btn btn-primary">Tambah Member</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Nomor</th>
                            <th>Alamat</th>
                            <th>Tgl Mendaftar</th>
                            <th>Tgl Terakhir Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($dataMember) > 0): ?>
                            <?php while ($member = mysqli_fetch_assoc($dataMember)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($member['id_member']); ?></td>
                                    <td><?= htmlspecialchars($member['nama_member']); ?></td>
                                    <td><?= htmlspecialchars($member['nomor_member']); ?></td>
                                    <td><?= htmlspecialchars($member['alamat']); ?></td>
                                    <td><?= htmlspecialchars($member['tgl_mendaftar']); ?></td>
                                    <td><?= htmlspecialchars($member['tgl_terakhir_bayar']); ?></td>
                                    <td>
                                        <a href="FormMember.php?id=<?= $member['id_member']; ?>" class="btn btn-warning btn-small">Ubah</a>
                                        <a href="Member.php?hapus=<?= $member['id_member']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="empty">Belum ada data member</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
