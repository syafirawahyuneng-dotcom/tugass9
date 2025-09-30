<?php
$host = "localhost";
$user = "xirpl3-31"; // ganti sesuai user MySQL
$pass = "0087236877";     // ganti sesuai password MySQL
$db   = "db_xirpl3-31_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>