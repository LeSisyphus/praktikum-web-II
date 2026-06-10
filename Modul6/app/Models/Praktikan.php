<?php

namespace App\Models;

class Praktikan
{
    public static function biodata(): array
    {
        return [
            'nama' => 'Muhammad Maulana Azhari',
            'nim' => '2410817210003',
            'prodi' => 'Teknologi Informasi',
            'gambar' => 'assets/img/profile.jpg',
            'hobi' => ['Dengar Musik', 'Baca Buku', 'Nonton Film', 'Kritik Prab'],
            'skill' => ['Memasak', 'Menyapu', 'Mencuci Piring', 'Laravel'],
            'email' => '2410817210003@mhs.ulm.ac.id',
            'deskripsi' => 'Mahasiswa Teknologi Informasi yang memiliki ketertarikan pada pengembangan website, desain antarmuka, dan manajemen proyek digital',
        ];
    }

    public static function pengalaman(): array
    {
        return [
            [
                'slug' => 'it-fest',
                'judul' => 'Menjadi Panitia IT Fest',
                'waktu' => 'Semester 3',
                'gambar' => 'assets/img/pengalaman-it-fest.svg',
                'ringkasan' => 'Berpartisipasi dalam kegiatan kepanitiaan dan belajar mengelola kebutuhan publikasi acara',
                'deskripsi' => 'Pengalaman menjadi bagian dari kegiatan IT Fest memberikan banyak pelajaran tentang kerja sama tim, komunikasi, dan tanggung jawab dalam menyelesaikan tugas kepanitiaan',
                'kesan' => 'Kegiatan ini sangat berkesan karena saya dapat belajar bekerja secara terstruktur, memahami ritme organisasi, dan mengenal banyak teman baru',
            ],
            [
                'slug' => 'asisten-praktikum-pemrograman-i',
                'judul' => 'Menjadi Asisten Praktikum Pemrograman I',
                'waktu' => 'Semester 3',
                'gambar' => 'assets/img/pengalaman-asisten-praktikum-pemrograman.svg',
                'ringkasan' => 'Mendampingi kegiatan praktikum Pemrograman I dan membantu mahasiswa memahami dasar-dasar pemrograman',
                'deskripsi' => 'Pengalaman menjadi asisten praktikum Pemrograman I memberikan kesempatan bagi saya untuk belajar menyampaikan materi dengan jelas, membantu mahasiswa ketika mengalami kendala dalam memahami sintaks dasar, serta mendampingi proses pengerjaan latihan praktikum',
                'kesan' => 'Kegiatan ini sangat berkesan karena saya dapat berbagi pemahaman dengan mahasiswa lain, melatih rasa tanggung jawab, dan menyadari bahwa mengajar juga menjadi salah satu cara terbaik untuk memperdalam ilmu.',
            ],
            [
                'slug' => 'tedxulm-front-end',
                'judul' => 'Bergabung dalam Tim Front-End TEDxULM',
                'waktu' => 'Semester 4',
                'gambar' => 'assets/img/pengalaman-tedxulm.svg',
                'ringkasan' => 'Mengerjakan tampilan website dengan Blade, TailwindCSS, dan koordinasi bersama tim desain dan backend',
                'deskripsi' => 'Bergabung dalam tim Front-End TEDxULM menjadi pengalaman penting karena saya belajar menerjemahkan desain UI menjadi tampilan website yang rapi dan responsif',
                'kesan' => 'Pengalaman ini membuat saya semakin tertarik dengan pengembangan front-end karena prosesnya menggabungkan logika, estetika, dan komunikasi tim',
            ],
            [
                'slug' => 'asisten-praktikum-pemrograman-web-i',
                'judul' => 'Menjadi Asisten Praktikum Pemrograman Web I',
                'waktu' => 'Semester 4',
                'gambar' => 'assets/img/pengalaman-asisten-praktikum-web.svg',
                'ringkasan' => 'Mendampingi kegiatan Praktikum Pemrograman Web I dan membantu mahasiswa memahami dasar pembuatan website',
                'deskripsi' => 'Pengalaman menjadi asisten praktikum Pemrograman Web I memberikan banyak pembelajaran tentang cara menyampaikan materi teknis secara sederhana dan terarah',
                'kesan' => 'Kegiatan ini berkesan karena saya dapat membagikan ilmu yang pernah saya pelajari',
            ],
        ];
    }

    public static function findPengalaman(string $slug): ?array
    {
        foreach (self::pengalaman() as $pengalaman) {
            if ($pengalaman['slug'] === $slug) {
                return $pengalaman;
            }
        }

        return null;
    }
}
