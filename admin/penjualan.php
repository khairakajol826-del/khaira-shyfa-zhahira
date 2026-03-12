<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi Penjualan</title>

<style>
body{
font-family: Arial;
background:#ffe6f0;
text-align:center;
}

.container{
width:70%;
margin:auto;
background:#fff0f5;
padding:30px;
border-radius:10px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#ffb6c1;
padding:10px;
}

td{
padding:10px;
}

button{
background:#ff99cc;
border:none;
padding:8px 15px;
color:white;
border-radius:5px;
}
</style>

</head>
<body>

<div class="form-box">

<h2>Transaksi Penjualan</h2>

<form method="POST" action="../admin/tambah_penjualan.php">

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

<label>Pilih Barang</label>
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
<h3>Data Transaksi</h3>

<table>

<tr>
<th>No</th>
<th>Pelanggan</th>
<th>Barang</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Total</th>
</tr>

<?php

$no = 1;

$data = mysqli_query($koneksi,"
SELECT penjualan.*, pelanggan.nama_pelanggan, barang.nama_barang, barang.harga
FROM penjualan
JOIN pelanggan ON penjualan.id_pelanggan = pelanggan.id_pelanggan
JOIN barang ON penjualan.id_barang = barang.id_barang
");

while($d = mysqli_fetch_array($data)){

$total = $d['harga'] * $d['jumlah'];

?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama_pelanggan']; ?></td>
<td><?php echo $d['nama_barang']; ?></td>
<td>Rp <?php echo number_format($d['harga']); ?></td>
<td><?php echo $d['jumlah']; ?></td>
<td>Rp <?php echo number_format($total); ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>