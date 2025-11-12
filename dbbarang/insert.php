<!DOCTYPE html>
<html>
<head>
    <title>Input Data Barang</title>
</head>
<body>
    <form method="post" action="proses_simpan.php">
        <table width="40%" border="1" align="center" cellpadding="5" cellspacing="0">
            <tr>
                <td colspan="2" align="center" bgcolor="#CCFF66">DATA BARANG</td>
            </tr>
            <tr>
                <td width="34%">Kode Barang</td>
                <td width="66%"><input name="kode_brg" type="text" id="kode_brg" required></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td><textarea name="nama_brg" wrap="soft" id="nama_brg" cols="50" required></textarea></td>
            </tr>
            <tr>
                <td>Harga Barang</td>
                <td><input type="number" name="harga_brg" id="harga_brg" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="submit" id="submit" value="Simpan">
                </td>
            </tr>
        </table>
    </form>
    <center><a href="Barang.php">+ View Barang</a></center>
</body>
</html>