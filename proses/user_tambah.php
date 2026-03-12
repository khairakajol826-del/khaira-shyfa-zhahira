<?php
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

mysqli_query($koneksi,"INSERT INTO user VALUES(NULL,'$username','$password')");

header("location:../admin/user.php");
?>