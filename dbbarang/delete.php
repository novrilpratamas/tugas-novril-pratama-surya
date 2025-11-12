<?php
include 'koneksi.php';

if(isset($_GET['kode'])) {
    $kode = $_GET['kode'];
    
    $query = "DELETE FROM barang WHERE kode_brg='$kode'";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: Barang.php?pesan=deleted");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}
?>