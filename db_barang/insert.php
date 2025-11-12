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
                <td>Kode Barang</td>
                <td><input type="text" name="kode_brg" id="kode_brg"></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td><textarea name="nama_brg" id="nama_brg" cols="40" rows="2"></textarea></td>
            </tr>
            <tr>
                <td>Harga Barang</td>
                <td><input type="text" name="harga_brg" id="harga_brg"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="submit" value="Simpan">
                </td>
            </tr>
        </table>
    </form>
    <br>
    <a href="barang.php">+ View Barang</a>
</body>
</html>
