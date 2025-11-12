<?php
include "koneksi.php";
?>

<form method="get" action="">
    <center>
        <input type="text" name="keyword" placeholder="Cari Nama Barang...">
        <input type="submit" value="Cari">
    </center>
</form>
<br>

<table border="1" align="center" cellpadding="5" cellspacing="0" width="70%">
<tr bgcolor="#CCFF66">
    <th>Kode Barang</th>
    <th>Nama Barang</th>
    <th>Harga Barang</th>
</tr>

<?php
if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    $query = mysqli_query($koneksi, "SELECT * FROM barang WHERE nama_brg LIKE '%$keyword%'");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM barang");
}

while ($data = mysqli_fetch_array($query)) {
?>
<tr align="center">
    <td><?php echo $data['kode_brg']; ?></td>
    <td><?php echo $data['nama_brg']; ?></td>
    <td>Rp <?php echo number_format($data['harga_brg'], 0, ',', '.'); ?></td>
</tr>
<?php } ?>
</table>
