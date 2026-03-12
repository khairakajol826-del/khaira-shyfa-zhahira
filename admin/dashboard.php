<?php
session_start();

if(!isset($_SESSION['login'])){
header("location:../auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<style>

body{
    font-family: Arial, sans-serif;
    background-color: #ffe6f0;
    text-align: center;
}

.container{
    background-color: #fff0f5;
    width: 350px;
    margin: 100px auto;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h1{
    color: #d63384;
}

.menu a{
    display: block;
    background-color: #ff99cc;
    color: white;
    text-decoration: none;
    padding: 10px;
    margin: 10px 0;
    border-radius: 10px;
    font-weight: bold;
}

.menu a:hover{
    background-color: #ff66b2;
}

.logout{
    background-color: #ff4d94;
}

.logout:hover{
    background-color: #e60073;
}

</style>

</head>

<body>

<div class="container">

<h1>Dashboard Admin</h1>

<div class="menu">
<a href="barang.php">Data Barang</a>
<a href="pelanggan.php">Data Pelanggan</a>
<a href="penjualan.php">Transaksi</a>
<a href="../auth/logout.php" class="logout">Logout</a>
</div>

</div>

</body>
</html>