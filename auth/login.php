<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

body{
    font-family: Arial, sans-serif;
    background-color: #ffe6f0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-box{
    background-color: #fff0f5;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
    width: 300px;
}

h2{
    color: #d63384;
}

input{
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ffb6c1;
    margin-top: 5px;
}

button{
    background-color: #ff99cc;
    color: white;
    border: none;
    padding: 10px;
    width: 100%;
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

<div class="login-box">

<h2>Login Sistem Penjualan</h2>

<form method="POST" action="proses_login.php">

Username <br>
<input type="text" name="username"><br><br>

Password <br>
<input type="password" name="password"><br><br>

<button type="submit">Login</button>

</form>

</div>

</body>
</html>