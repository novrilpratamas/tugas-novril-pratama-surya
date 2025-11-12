<?php
include 'koneksi.php';

if(isset($_POST['submit'])) {
    $kode_brg = $_POST['kode_brg'];
    $nama_brg = $_POST['nama_brg'];
    $harga_brg = $_POST['harga_brg'];
    
    $query = "INSERT INTO barang (kode_brg, nama_brg, harga_brg) 
              VALUES ('$kode_brg', '$nama_brg', '$harga_brg')";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: Barang.php?pesan=sukses");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}
?>