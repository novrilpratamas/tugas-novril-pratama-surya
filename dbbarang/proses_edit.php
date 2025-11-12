<?php
include 'koneksi.php';

if(isset($_POST['submit'])) {
    $kode_brg = $_POST['kode_brg'];
    $nama_brg = $_POST['nama_brg'];
    $harga_brg = $_POST['harga_brg'];
    
    $query = "UPDATE barang SET 
              nama_brg = '$nama_brg', 
              harga_brg = '$harga_brg' 
              WHERE kode_brg = '$kode_brg'";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: Barang.php?pesan=updated");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}
?>