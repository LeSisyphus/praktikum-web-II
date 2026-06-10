<?php
require_once "Model.php";

$mode = "tambah";
$member = [
    "id_member" => "",
    "nama_member" => "",
    "nomor_member" => "",
    "alamat" => "",
    "tgl_mendaftar" => date("Y-m-d\TH:i"),
    "tgl_terakhir_bayar" => date("Y-m-d")
];

if (isset($_GET['id'])) {
    $mode = "ubah";
    $member = ambilMemberById($_GET['id']);
    $member['tgl_mendaftar'] = date("Y-m-d\TH:i", strtotime($member['tgl_mendaftar']));
}

if (isset($_POST['simpan'])) {
    $nama_member = $_POST['nama_member'];
    $nomor_member = $_POST['nomor_member'];
    $alamat = $_POST['alamat'];
    $tgl_mendaftar = str_replace("T", " ", $_POST['tgl_mendaftar']) . ":00";
    $tgl_terakhir_bayar = $_POST['tgl_terakhir_bayar'];

    if ($_POST['id_member'] == "") {
        tambahMember($nama_member, $nomor_member, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar);
    } else {
        ubahMember($_POST['id_member'], $nama_member, $nomor_member, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar);
    }

    header("Location: Member.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1><?= $mode == "tambah" ? "Tambah Member" : "Ubah Member"; ?></h1>
        <p>Isi data member dengan lengkap.</p>
    </header>

    <main class="container">
        <section class="card">
            <form method="POST" action="">
                <input type="hidden" name="id_member" value="<?= htmlspecialchars($member['id_member']); ?>">

                <div class="form-group">
                    <label for="nama_member">Nama Member</label>
                    <input type="text" id="nama_member" name="nama_member" value="<?= htmlspecialchars($member['nama_member']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="nomor_member">Nomor Member</label>
                    <input type="text" id="nomor_member" name="nomor_member" value="<?= htmlspecialchars($member['nomor_member']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" required><?= htmlspecialchars($member['alamat']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="tgl_mendaftar">Tanggal Mendaftar</label>
                    <input type="datetime-local" id="tgl_mendaftar" name="tgl_mendaftar" value="<?= htmlspecialchars($member['tgl_mendaftar']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="tgl_terakhir_bayar">Tanggal Terakhir Bayar</label>
                    <input type="date" id="tgl_terakhir_bayar" name="tgl_terakhir_bayar" value="<?= htmlspecialchars($member['tgl_terakhir_bayar']); ?>" required>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <a href="Member.php" class="btn btn-secondary">Batal</a>
            </form>
        </section>
    </main>
</body>
</html>
