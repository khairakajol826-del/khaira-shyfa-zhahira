<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Pelanggan</title>

<style>

body{
    font-family: Arial, sans-serif;
    background-color: #ffe6f0;
    text-align: center;
}

.container{
    width: 70%;
    margin: 50px auto;
    background-color: #fff0f5;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h2{
    color: #d63384;
}

.tambah{
    display: inline-block;
    background-color: #ff99cc;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    margin-bottom: 15px;
}

.tambah:hover{
    background-color: #ff66b2;
}

table{
    width: 100%;
    border-collapse: collapse;
    background-color: white;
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

.aksi a{
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 8px;
    color: white;
    font-size: 14px;
}

.edit{
    background-color: #ff99cc;
}

.edit:hover{
    background-color: #ff66b2;
}

.hapus{
    background-color: #ff4d94;
}

.hapus:hover{
    background-color: #e60073;
}

</style>

</head>

<body>

<div class="container">

<h2>Data Pelanggan</h2>

<a href="tambah_pelanggan.php" class="tambah">Tambah Pelanggan</a>

<table border="1">

<tr>
<th>Nama</th>
<th>Alamat</th>
<th>Telepon</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($koneksi,"SELECT * FROM pelanggan");

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?php echo $d['nama_pelanggan']; ?></td>
<td><?php echo $d['alamat']; ?></td>
<td><?php echo $d['telepon']; ?></td>

<td class="aksi">

<a href="edit_pelanggan.php?id=<?php echo $d['id_pelanggan']; ?>" class="edit">Edit</a>

<a href="../proses/pelanggan_hapus.php?id=<?php echo $d['id_pelanggan']; ?>" class="hapus">Hapus</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>