<?php
require_once "Model.php";

$mode = "tambah";
$buku = [
    "id_buku" => "",
    "judul_buku" => "",
    "penulis" => "",
    "penerbit" => "",
    "tahun_terbit" => ""
];

if (isset($_GET['id'])) {
    $mode = "ubah";
    $buku = ambilBukuById($_GET['id']);
}

if (isset($_POST['simpan'])) {
    $judul_buku = $_POST['judul_buku'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];

    if ($_POST['id_buku'] == "") {
        tambahBuku($judul_buku, $penulis, $penerbit, $tahun_terbit);
    } else {
        ubahBuku($_POST['id_buku'], $judul_buku, $penulis, $penerbit, $tahun_terbit);
    }

    header("Location: Buku.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1><?= $mode == "tambah" ? "Tambah Buku" : "Ubah Buku"; ?></h1>
        <p>Isi data buku dengan lengkap.</p>
    </header>

    <main class="container">
        <section class="card">
            <form method="POST" action="">
                <input type="hidden" name="id_buku" value="<?= htmlspecialchars($buku['id_buku']); ?>">

                <div class="form-group">
                    <label for="judul_buku">Judul Buku</label>
                    <input type="text" id="judul_buku" name="judul_buku" value="<?= htmlspecialchars($buku['judul_buku']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" value="<?= htmlspecialchars($buku['penulis']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="penerbit">Penerbit</label>
                    <input type="text" id="penerbit" name="penerbit" value="<?= htmlspecialchars($buku['penerbit']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" value="<?= htmlspecialchars($buku['tahun_terbit']); ?>" required>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <a href="Buku.php" class="btn btn-secondary">Batal</a>
            </form>
        </section>
    </main>
</body>
</html>
