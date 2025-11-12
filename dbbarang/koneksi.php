<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "dbbarang";

$koneksi = mysqli_connect($hostname, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi Tidak Berhasil: " . mysqli_connect_error());
}
?>