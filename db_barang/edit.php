<?php
include "koneksi.php";
$kode = $_GET['kode'];
$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_brg='$kode'");
$data = mysqli_fetch_array($query);
?>

<h2 align="center">Edit Data Barang</h2>
<form method="post" action="proses_edit.php">
    <table border="1" align="center" cellpadding="5">
        <tr>
            <td>Kode Barang</td>
            <td><input type="text" name="kode_brg" value="<?php echo $data['kode_brg']; ?>" readonly></td>
        </tr>
        <tr>
            <td>Nama Barang</td>
            <td><input type="text" name="nama_brg" value="<?php echo $data['nama_brg']; ?>"></td>
        </tr>
        <tr>
            <td>Harga Barang</td>
            <td><input type="text" name="harga_brg" value="<?php echo $data['harga_brg']; ?>"></td>
        </tr>
        <tr>
            <td colspan="2" align="center"><input type="submit" value="Update"></td>
        </tr>
    </table>
</form>
