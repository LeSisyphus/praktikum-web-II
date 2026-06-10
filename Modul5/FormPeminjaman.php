<?php
require_once "Model.php";

$mode = "tambah";
$peminjaman = [
    "id_peminjaman" => "",
    "id_member" => "",
    "id_buku" => "",
    "tgl_pinjam" => date("Y-m-d"),
    "tgl_kembali" => date("Y-m-d")
];

if (isset($_GET['id'])) {
    $mode = "ubah";
    $peminjaman = ambilPeminjamanById($_GET['id']);
}

if (isset($_POST['simpan'])) {
    $id_member = $_POST['id_member'];
    $id_buku = $_POST['id_buku'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];

    if ($_POST['id_peminjaman'] == "") {
        tambahPeminjaman($id_member, $id_buku, $tgl_pinjam, $tgl_kembali);
    } else {
        ubahPeminjaman($_POST['id_peminjaman'], $id_member, $id_buku, $tgl_pinjam, $tgl_kembali);
    }

    header("Location: Peminjaman.php");
    exit;
}

$dataMember = ambilSemuaMember();
$dataBuku = ambilSemuaBuku();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1><?= $mode == "tambah" ? "Tambah Peminjaman" : "Ubah Peminjaman"; ?></h1>
        <p>Pilih member dan buku yang dipinjam.</p>
    </header>

    <main class="container">
        <section class="card">
            <form method="POST" action="">
                <input type="hidden" name="id_peminjaman" value="<?= htmlspecialchars($peminjaman['id_peminjaman']); ?>">

                <div class="form-group">
                    <label for="id_member">Member</label>
                    <select id="id_member" name="id_member" required>
                        <option value="">-- Pilih Member --</option>
                        <?php while ($member = mysqli_fetch_assoc($dataMember)): ?>
                            <option value="<?= $member['id_member']; ?>" <?= $member['id_member'] == $peminjaman['id_member'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($member['nama_member']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_buku">Buku</label>
                    <select id="id_buku" name="id_buku" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php while ($buku = mysqli_fetch_assoc($dataBuku)): ?>
                            <option value="<?= $buku['id_buku']; ?>" <?= $buku['id_buku'] == $peminjaman['id_buku'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($buku['judul_buku']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tgl_pinjam">Tanggal Pinjam</label>
                    <input type="date" id="tgl_pinjam" name="tgl_pinjam" value="<?= htmlspecialchars($peminjaman['tgl_pinjam']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="tgl_kembali">Tanggal Kembali</label>
                    <input type="date" id="tgl_kembali" name="tgl_kembali" value="<?= htmlspecialchars($peminjaman['tgl_kembali']); ?>" required>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <a href="Peminjaman.php" class="btn btn-secondary">Batal</a>
            </form>
        </section>
    </main>
</body>
</html>
