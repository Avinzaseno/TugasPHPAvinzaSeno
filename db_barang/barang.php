<?php
include "koneksi.php";
?>

<h2 align="center">DATA BARANG</h2>
<table border="1" width="70%" align="center" cellpadding="5" cellspacing="0">
<tr bgcolor="#CCFF66">
    <th>Kode Barang</th>
    <th>Nama Barang</th>
    <th>Harga Barang</th>
    <th>Aksi</th>
</tr>

<?php
$query = mysqli_query($koneksi, "SELECT * FROM barang");
while ($data = mysqli_fetch_array($query)) {
?>
<tr align="center">
    <td><?php echo $data['kode_brg']; ?></td>
    <td><?php echo $data['nama_brg']; ?></td>
    <td>Rp <?php echo number_format($data['harga_brg'], 0, ',', '.'); ?></td>
    <td>
        <a href="edit.php?kode=<?php echo $data['kode_brg']; ?>">Edit</a> | 
        <a href="delete.php?kode=<?php echo $data['kode_brg']; ?>" onclick="return confirm('Yakin ingin hapus?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<br>
<center><a href="insert.php">+ Tambah Barang</a></center>
