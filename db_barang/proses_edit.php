<?php
include "koneksi.php";

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_brg'];
$harga = $_POST['harga_brg'];

$query = "UPDATE barang SET nama_brg='$nama', harga_brg='$harga' WHERE kode_brg='$kode'";

if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil diupdate! <br><a href='barang.php'>Lihat Data</a>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
