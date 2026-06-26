<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    $data = mysqli_fetch_assoc($query);

    if($data && $password == $data['password']){

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == "admin"){
            header("Location: admin/dashboard.php");
            exit;
        }else{
            header("Location: user/dashboard.php");
            exit;
        }

    }else{
        echo "Login gagal";
    }
}
?>

<form method="POST">

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login">
        Login
    </button>

</form>