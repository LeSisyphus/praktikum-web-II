<?php

function koneksiDatabase()
{
    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $database = "prak501";
    $port = 3000;

    $koneksi = mysqli_connect($host, $username, $password, $database, $port);

    if (!$koneksi) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }

    mysqli_set_charset($koneksi, "utf8mb4");

    return $koneksi;
}