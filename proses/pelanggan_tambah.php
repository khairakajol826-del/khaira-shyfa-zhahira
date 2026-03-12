<?php
include "../config/koneksi.php";

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];

mysqli_query($koneksi,"INSERT INTO pelanggan 
VALUES(NULL,'$nama','$alamat','$telepon')");

header("location:../admin/pelanggan.php");
?>