<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
</head>
<body>
    <?php
    include 'koneksi.php';
    
    if(isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') {
        echo "<script>alert('Data berhasil disimpan!');</script>";
    }
    ?>
    
    <table width="80%" border="1" align="center" cellpadding="3" cellspacing="0">
        <tr>
            <td colspan="4" align="center" bgcolor="#CCFF66">DATA BARANG</td>
        </tr>
        <tr>
            <td width="5%" align="center" bgcolor="#F0F0F0">No</td>
            <td width="25%" align="center" bgcolor="#F0F0F0">Kode Barang</td>
            <td width="40%" align="center" bgcolor="#F0F0F0">Nama Barang</td>
            <td width="30%" align="center" bgcolor="#F0F0F0">Harga Barang</td>
        </tr>
        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM barang");
        while($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td align="center"><?php echo $no++; ?></td>
            <td align="center"><?php echo $data['kode_brg']; ?></td>
            <td><?php echo $data['nama_brg']; ?></td>
            <td align="right">Rp. <?php echo number_format($data['harga_brg'], 0, ',', '.'); ?></td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <center>
        <a href="insert.php">+ Add Barang</a> | 
        <a href="edit_list.php">Edit Data</a> | 
        <a href="search.php">Cari Data</a>
    </center>
</body>
</html>