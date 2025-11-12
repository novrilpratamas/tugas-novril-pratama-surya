<!DOCTYPE html>
<html>
<head>
    <title>Cari Data Barang</title>
</head>
<body>
    <form method="get" action="">
        <table width="40%" border="0" align="center" cellpadding="5">
            <tr>
                <td colspan="2" align="center" bgcolor="#CCFF66">CARI DATA BARANG</td>
            </tr>
            <tr>
                <td width="34%">Kata Kunci</td>
                <td width="66%">
                    <input name="keyword" type="text" id="keyword" required>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="cari" id="cari" value="Cari">
                </td>
            </tr>
        </table>
    </form>

    <?php
    include 'koneksi.php';
    
    if(isset($_GET['cari'])) {
        $keyword = $_GET['keyword'];
        
        $query = mysqli_query($koneksi, "SELECT * FROM barang 
                                        WHERE kode_brg LIKE '%$keyword%' 
                                        OR nama_brg LIKE '%$keyword%' 
                                        OR harga_brg LIKE '%$keyword%'");
        
        $jumlah = mysqli_num_rows($query);
    ?>
    
    <br>
    <table width="80%" border="1" align="center" cellpadding="3" cellspacing="0">
        <tr>
            <td colspan="4" align="center" bgcolor="#CCFF66">
                HASIL PENCARIAN (<?php echo $jumlah; ?> data ditemukan)
            </td>
        </tr>
        <tr>
            <td width="5%" align="center" bgcolor="#F0F0F0">No</td>
            <td width="25%" align="center" bgcolor="#F0F0F0">Kode Barang</td>
            <td width="40%" align="center" bgcolor="#F0F0F0">Nama Barang</td>
            <td width="30%" align="center" bgcolor="#F0F0F0">Harga Barang</td>
        </tr>
        <?php
        if($jumlah > 0) {
            $no = 1;
            while($data = mysqli_fetch_array($query)) {
            ?>
            <tr>
                <td align="center"><?php echo $no++; ?></td>
                <td align="center"><?php echo $data['kode_brg']; ?></td>
                <td><?php echo $data['nama_brg']; ?></td>
                <td align="right">Rp. <?php echo number_format($data['harga_brg'], 0, ',', '.'); ?></td>
            </tr>
            <?php
            }
        } else {
            echo "<tr><td colspan='4' align='center'>Data tidak ditemukan</td></tr>";
        }
        ?>
    </table>
    <?php } ?>
    
    <br>
    <center><a href="Barang.php">Kembali ke Data Barang</a></center>
</body>
</html>