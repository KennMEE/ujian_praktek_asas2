<?php
include "koneksi.php";
if(isset($_POST["submit"])){

$username=$_POST["username"];
$email=$_POST["email"];
$password=$_POST["password"];

$query="INSERT INTO tb_users(username,email,password) VALUES ('$username','$email','$password')";
$eksekusi=mysqli_query($koneksi,$query);
}
?>
<center>
<form action="form.php" method="POST">
    <H3>SILAHKAN MENDAFTAR</H3>
    <label for="username"></label>
    <input type="text" name="username" placeholder="username"><br><br>
    <label for="email"></label>
    <input type="text" name="email" placeholder="email"><br><br>
    <label for="password"></label>
    <input type="text" name="password" placeholder="password"><br><br>
    <button type="submit" name="submit">daftar</button>
</form>
</center>