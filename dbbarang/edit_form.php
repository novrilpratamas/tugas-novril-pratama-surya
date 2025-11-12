<?php
include 'koneksi.php';

$kode = $_GET['kode'];
$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_brg='$kode'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
</head>
<body>
    <form method="post" action="proses_edit.php">
        <table width="40%" border="1" align="center" cellpadding="5" cellspacing="0">
            <tr>
                <td colspan="2" align="center" bgcolor="#CCFF66">EDIT DATA BARANG</td>
            </tr>
            <tr>
                <td width="34%">Kode Barang</td>
                <td width="66%">
                    <input name="kode_brg" type="text" id="kode_brg" value="<?php echo $data['kode_brg']; ?>" readonly>
                </td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td>
                    <textarea name="nama_brg" wrap="soft" id="nama_brg" cols="50" required><?php echo $data['nama_brg']; ?></textarea>
                </td>
            </tr>
            <tr>
                <td>Harga Barang</td>
                <td>
                    <input type="number" name="harga_brg" id="harga_brg" value="<?php echo $data['harga_brg']; ?>" required>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="submit" id="submit" value="Update">
                </td>
            </tr>
        </table>
    </form>
    <center><a href="edit_list.php">Kembali</a></center>
</body>
</html>