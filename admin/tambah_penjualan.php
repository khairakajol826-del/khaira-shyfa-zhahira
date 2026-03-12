<?php
include "../config/koneksi.php";

$pelanggan = $_POST['pelanggan'];
$barang = $_POST['barang'];
$jumlah = $_POST['jumlah'];

mysqli_query($koneksi,"INSERT INTO penjualan (id_pelanggan,id_barang,jumlah)
VALUES ('$pelanggan','$barang','$jumlah')");

header("location:../admin/penjualan.php");
?>