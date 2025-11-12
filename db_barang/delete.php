<?php
include "koneksi.php";

$kode = $_GET['kode'];
$query = "DELETE FROM barang WHERE kode_brg='$kode'";

if (mysqli_query($koneksi, $query)) {
    header("Location: barang.php");
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
