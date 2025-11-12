<?php
include "koneksi.php";

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_brg'];
$harga = $_POST['harga_brg'];

$query = "INSERT INTO barang (kode_brg, nama_brg, harga_brg) VALUES ('$kode', '$nama', '$harga')";

if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil disimpan! <br><a href='barang.php'>Lihat Data</a>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
