<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi Penjualan</title>

<style>

body{
font-family:Arial;
background:#ffe6f0;
}

.container{
width:80%;
margin:auto;
margin-top:30px;
}

.form-box{
background:white;
width:350px;
padding:30px;
border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
margin-bottom:30px;
}

h2{
color:#d63384;
}

label{
display:block;
margin-top:15px;
font-weight:bold;
}

select,input{
width:100%;
padding:10px;
margin-top:5px;
border-radius:6px;
border:1px solid #ffb6c1;
}

button{
margin-top:15px;
width:100%;
padding:10px;
background:#ff99cc;
border:none;
border-radius:6px;
color:white;
font-weight:bold;
cursor:pointer;
}

button:hover{
background:#ff66b2;
}

table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:10px;
overflow:hidden;
}

th{
background:#ffb6c1;
padding:12px;
}

td{
padding:10px;
text-align:center;
}

tr:nth-child(even){
background:#fff0f5;
}

</style>

</head>
<body>

<div class="container">

<h2>Transaksi Penjualan</h2>

<div class="form-box">

<form method="POST" action="../proses/penjualan_tambah.php">

<label>Pelanggan</label>
<select name="pelanggan">

<?php
$p = mysqli_query($koneksi,"SELECT * FROM pelanggan");
while($pel = mysqli_fetch_array($p)){
?>

<option value="<?php echo $pel['id_pelanggan']; ?>">
<?php echo $pel['nama_pelanggan']; ?>
</option>

<?php } ?>

</select>

<label>Barang</label>
<select name="barang">

<?php
$b = mysqli_query($koneksi,"SELECT * FROM barang");
while($bar = mysqli_fetch_array($b)){
?>

<option value="<?php echo $bar['id_barang']; ?>">
<?php echo $bar['nama_barang']; ?>
</option>

<?php } ?>

</select>

<label>Jumlah</label>
<input type="number" name="jumlah" min="1" required>

<button type="submit">Simpan Transaksi</button>

</form>

</div>

<h2>Data Transaksi</h2>

<table border="1">

<tr>
<th>No</th>
<th>Pelanggan</th>
<th>Barang</th>
<th>Jumlah</th>
</tr>

<?php

$no=1;

$data = mysqli_query($koneksi,"
SELECT *
FROM penjualan
JOIN pelanggan ON penjualan.id_pelanggan = pelanggan.id_pelanggan
JOIN barang ON penjualan.id_barang = barang.id_barang
");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama_pelanggan']; ?></td>
<td><?php echo $d['nama_barang']; ?></td>
<td><?php echo $d['jumlah']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>