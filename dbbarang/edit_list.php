<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Barang</title>
</head>
<body>
    <table width="80%" border="1" align="center" cellpadding="3" cellspacing="0">
        <tr>
            <td colspan="5" align="center" bgcolor="#CCFF66">EDIT DATA BARANG</td>
        </tr>
        <tr>
            <td width="5%" align="center" bgcolor="#F0F0F0">No</td>
            <td width="25%" align="center" bgcolor="#F0F0F0">Kode Barang</td>
            <td width="40%" align="center" bgcolor="#F0F0F0">Nama Barang</td>
            <td width="20%" align="center" bgcolor="#F0F0F0">Harga Barang</td>
            <td width="10%" align="center" bgcolor="#F0F0F0">Aksi</td>
        </tr>
        <?php
        include 'koneksi.php';
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM barang");
        while($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td align="center"><?php echo $no++; ?></td>
            <td align="center"><?php echo $data['kode_brg']; ?></td>
            <td><?php echo $data['nama_brg']; ?></td>
            <td align="right">Rp. <?php echo number_format($data['harga_brg'], 0, ',', '.'); ?></td>
            <td align="center">
                <a href="edit_form.php?kode=<?php echo $data['kode_brg']; ?>">Edit</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <center><a href="Barang.php">Kembali</a></center>
</body>
</html>