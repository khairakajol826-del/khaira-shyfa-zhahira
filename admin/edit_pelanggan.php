<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pelanggan</title>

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
    width: 320px;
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

<h2>Edit Pelanggan</h2>

<form method="POST" action="../proses/pelanggan_edit.php">

<input type="hidden" name="id" value="<?php echo $d['id_pelanggan']; ?>">

<label>Nama</label>
<input type="text" name="nama" value="<?php echo $d['nama_pelanggan']; ?>">

<label>Alamat</label>
<input type="text" name="alamat" value="<?php echo $d['alamat']; ?>">

<label>Telepon</label>
<input type="text" name="telepon" value="<?php echo $d['telepon']; ?>">

<button type="submit">Update</button>

</form>

</div>

</body>
</html>