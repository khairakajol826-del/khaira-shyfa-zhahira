<?php
include "../config/koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

mysqli_query($koneksi,"UPDATE barang SET
nama_barang='$nama',
harga='$harga',
stok='$stok'
WHERE id_barang='$id'");

header("location:../admin/barang.php");
?>