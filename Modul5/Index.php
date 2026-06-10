<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK501 - Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>Perpustakaan PRAK501</h1>
        <p>Aplikasi CRUD sederhana untuk data member, buku, dan peminjaman</p>
    </header>

    <main class="container">
        <section class="card">
            <h2>Menu Utama</h2>
            <p>Pilih data yang ingin dikelola</p>

            <div class="menu-grid">
                <a href="Member.php" class="menu-card">
                    <h3>Data Member</h3>
                    <p>Tambah, lihat, ubah, dan hapus data member perpustakaan</p>
                </a>

                <a href="Buku.php" class="menu-card">
                    <h3>Data Buku</h3>
                    <p>Kelola daftar buku yang tersedia di perpustakaan</p>
                </a>

                <a href="Peminjaman.php" class="menu-card">
                    <h3>Data Peminjaman</h3>
                    <p>Kelola data peminjaman buku oleh member</p>
                </a>
            </div>
        </section>
    </main>
</body>
</html>
