CREATE DATABASE IF NOT EXISTS prak501;
USE prak501;

CREATE TABLE IF NOT EXISTS `member` (
    id_member INT AUTO_INCREMENT PRIMARY KEY,
    nama_member VARCHAR(250) NOT NULL,
    nomor_member VARCHAR(15) NOT NULL,
    alamat TEXT NOT NULL,
    tgl_mendaftar DATETIME NOT NULL,
    tgl_terakhir_bayar DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul_buku VARCHAR(500) NOT NULL,
    penulis VARCHAR(500) NOT NULL,
    penerbit VARCHAR(250) NOT NULL,
    tahun_terbit INT NOT NULL
);

CREATE TABLE IF NOT EXISTS peminjaman (
    id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
    id_member INT NOT NULL,
    id_buku INT NOT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE NOT NULL,
    CONSTRAINT fk_peminjaman_member FOREIGN KEY (id_member) REFERENCES `member`(id_member) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_peminjaman_buku FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO `member` (nama_member, nomor_member, alamat, tgl_mendaftar, tgl_terakhir_bayar) VALUES
('Ahmad Rizky', 'MBR001', 'Jl. Merdeka No. 10', '2026-05-01 08:30:00', '2026-05-10'),
('Siti Aulia', 'MBR002', 'Jl. Veteran No. 15', '2026-05-02 09:00:00', '2026-05-11');

INSERT INTO buku (judul_buku, penulis, penerbit, tahun_terbit) VALUES
('Negeri Para Bedebah', 'Tere Liye', 'Gramedia', 2012),
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005);

INSERT INTO peminjaman (id_member, id_buku, tgl_pinjam, tgl_kembali) VALUES
(1, 1, '2026-05-12', '2026-05-19'),
(2, 2, '2026-05-13', '2026-05-20');
