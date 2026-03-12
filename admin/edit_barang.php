<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Barang</title>

<style>

body{
    font-family: Arial, sans-serif;
    background-color: #ffe6f0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container{
    background-color: #fff0f5;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    width: 300px;
}

h2{
    text-align: center;
    color: #d63384;
}

label{
    font-weight: bold;
    color: #800040;
}

input{
    width: 100%;
    padding: 8px;
    margin: 5px 0 15px 0;
    border-radius: 8px;
    border: 1px solid #ffb6c1;
}

button{
    width: 100%;
    padding: 10px;
    background-color: #ff99cc;
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
}

button:hover{
    background-color: #ff66b2;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Barang</h2>

<form method="POST" action="../proses/barang_edit.php">

<input type="hidden" name="id" value="<?php echo $d['id_barang']; ?>">

<label>Nama</label>
<input type="text" name="nama" value="<?php echo $d['nama_barang']; ?>">

<label>Harga</label>
<input type="number" name="harga" value="<?php echo $d['harga']; ?>">

<label>Stok</label>
<input type="number" name="stok" value="<?php echo $d['stok']; ?>">

<button type="submit">Update</button>

</form>

</div>

</body>
</html>