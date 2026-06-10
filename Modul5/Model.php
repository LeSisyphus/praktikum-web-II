<?php
require_once "Koneksi.php";

function ambilSemuaMember()
{
    $koneksi = koneksiDatabase();
    $query = "SELECT * FROM `member` ORDER BY id_member DESC";
    return mysqli_query($koneksi, $query);
}

function ambilMemberById($id_member)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM `member` WHERE id_member = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_member);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function tambahMember($nama_member, $nomor_member, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "INSERT INTO `member` (nama_member, nomor_member, alamat, tgl_mendaftar, tgl_terakhir_bayar) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $nama_member, $nomor_member, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar);
    return mysqli_stmt_execute($stmt);
}

function ubahMember($id_member, $nama_member, $nomor_member, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "UPDATE `member` SET nama_member = ?, nomor_member = ?, alamat = ?, tgl_mendaftar = ?, tgl_terakhir_bayar = ? WHERE id_member = ?");
    mysqli_stmt_bind_param($stmt, "sssssi", $nama_member, $nomor_member, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar, $id_member);
    return mysqli_stmt_execute($stmt);
}

function hapusMember($id_member)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "DELETE FROM `member` WHERE id_member = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_member);
    return mysqli_stmt_execute($stmt);
}

function ambilSemuaBuku()
{
    $koneksi = koneksiDatabase();
    $query = "SELECT * FROM buku ORDER BY id_buku DESC";
    return mysqli_query($koneksi, $query);
}

function ambilBukuById($id_buku)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE id_buku = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_buku);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function tambahBuku($judul_buku, $penulis, $penerbit, $tahun_terbit)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "INSERT INTO buku (judul_buku, penulis, penerbit, tahun_terbit) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi", $judul_buku, $penulis, $penerbit, $tahun_terbit);
    return mysqli_stmt_execute($stmt);
}

function ubahBuku($id_buku, $judul_buku, $penulis, $penerbit, $tahun_terbit)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "UPDATE buku SET judul_buku = ?, penulis = ?, penerbit = ?, tahun_terbit = ? WHERE id_buku = ?");
    mysqli_stmt_bind_param($stmt, "sssii", $judul_buku, $penulis, $penerbit, $tahun_terbit, $id_buku);
    return mysqli_stmt_execute($stmt);
}

function hapusBuku($id_buku)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "DELETE FROM buku WHERE id_buku = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_buku);
    return mysqli_stmt_execute($stmt);
}

function ambilSemuaPeminjaman()
{
    $koneksi = koneksiDatabase();
    $query = "SELECT peminjaman.*, `member`.nama_member, buku.judul_buku
              FROM peminjaman
              INNER JOIN `member` ON peminjaman.id_member = `member`.id_member
              INNER JOIN buku ON peminjaman.id_buku = buku.id_buku
              ORDER BY peminjaman.id_peminjaman DESC";
    return mysqli_query($koneksi, $query);
}

function ambilPeminjamanById($id_peminjaman)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_peminjaman);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function tambahPeminjaman($id_member, $id_buku, $tgl_pinjam, $tgl_kembali)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "INSERT INTO peminjaman (id_member, id_buku, tgl_pinjam, tgl_kembali) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiss", $id_member, $id_buku, $tgl_pinjam, $tgl_kembali);
    return mysqli_stmt_execute($stmt);
}

function ubahPeminjaman($id_peminjaman, $id_member, $id_buku, $tgl_pinjam, $tgl_kembali)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "UPDATE peminjaman SET id_member = ?, id_buku = ?, tgl_pinjam = ?, tgl_kembali = ? WHERE id_peminjaman = ?");
    mysqli_stmt_bind_param($stmt, "iissi", $id_member, $id_buku, $tgl_pinjam, $tgl_kembali, $id_peminjaman);
    return mysqli_stmt_execute($stmt);
}

function hapusPeminjaman($id_peminjaman)
{
    $koneksi = koneksiDatabase();
    $stmt = mysqli_prepare($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_peminjaman);
    return mysqli_stmt_execute($stmt);
}
?>
