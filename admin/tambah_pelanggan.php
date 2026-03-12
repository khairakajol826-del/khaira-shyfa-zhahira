<!DOCTYPE html>
<html>
<head>
<title>Tambah Pelanggan</title>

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

<h2>Tambah Pelanggan</h2>

<form method="POST" action="../proses/pelanggan_tambah.php">

<label>Nama</label>
<input type="text" name="nama">

<label>Alamat</label>
<input type="text" name="alamat">

<label>Telepon</label>
<input type="text" name="telepon">

<button type="submit">Simpan</button>

</form>

</div>

</body>
</html>