<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"
        INSERT INTO users(nama,email,password,no_hp)
        VALUES('$nama','$email','$password','$hp')
    ");

    header("Location: login.php");
}
?>

<form method="POST">

<input type="text" name="nama" placeholder="Nama">

<input type="email" name="email" placeholder="Email">

<input type="text" name="hp" placeholder="No HP">

<input type="password" name="password" placeholder="Password">

<button name="register">Daftar</button>

</form>