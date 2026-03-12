<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("location:../auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Halaman User</title>

<style>

body{
    font-family: Arial, sans-serif;
    background-color: #ffe6f0;
    text-align: center;
}

h1{
    color: #d63384;
}

h2{
    color: #c2185b;
}

a{
    background-color: #ff99cc;
    padding: 8px 15px;
    text-decoration: none;
    color: white;
    border-radius: 10px;
    font-weight: bold;
}

a:hover{
    background-color: #ff66b2;
}

table{
    margin: auto;
    border-collapse: collapse;
    width: 60%;
    background-color: #fff0f5;
}

th{
    background-color: #ffb6c1;
    color: #800040;
    padding: 10px;
}

td{
    padding: 10px;
}

tr:nth-child(even){
    background-color: #ffe6f2;
}

</style>

</head>

<body>

<h1>Selamat Datang di Sistem Penjualan</h1>

<br>

<a href="../auth/logout.php">Logout</a>

<h2>Daftar Barang</h2>

<table border="1">

<tr>
<th>Nama Barang</th>
<th>Harga</th>
<th>Stok</th>
</tr>

<?php

$data = mysqli_query($koneksi,"SELECT * FROM barang");

while($d = mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $d['nama_barang']; ?></td>
<td><?php echo $d['harga']; ?></td>
<td><?php echo $d['stok']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>