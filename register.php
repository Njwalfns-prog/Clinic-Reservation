<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $hp       = $_POST['hp'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($cek) > 0){

        $pesan = "Email sudah digunakan!";

    }else{

        mysqli_query($conn,"
        INSERT INTO users(nama,email,password,no_hp,role)
        VALUES(
        '$nama',
        '$email',
        '$password',
        '$hp',
        'user'
        )
        ");

        echo "<script>
        alert('Register Berhasil');
        window.location='login.php';
        </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/auth.css">

</head>

<body>

<div class="login-card">

<div class="logo">

<i class="bi bi-person-plus-fill"></i>

</div>

<h2>Register Akun</h2>

<?php
if(isset($pesan)){
?>

<div class="alert alert-danger">

<?= $pesan; ?>

</div>

<?php
}
?>

<form method="POST">

<div class="mb-3">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>No HP</label>

<input
type="text"
name="hp"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
name="register"
class="btn btn-primary">

Daftar

</button>

<div class="link mt-3">

Sudah punya akun?

<a href="login.php">

Login

</a>

</div>

</form>

</div>

</body>

</html>