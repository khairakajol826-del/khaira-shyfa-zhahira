<?php
include "../config/koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];

mysqli_query($koneksi,"UPDATE pelanggan SET
nama_pelanggan='$nama',
alamat='$alamat',
telepon='$telepon'
WHERE id_pelanggan='$id'");

header("location:../admin/pelanggan.php");
?>