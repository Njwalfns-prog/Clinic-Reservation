<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    $data = mysqli_fetch_assoc($query);
    if($data && $password == $data['password']){

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama']    = $data['nama'];
        $_SESSION['role']    = $data['role'];

        if ($data['role'] == "admin") {
            header("Location: admin/dashboard.php");
            exit;
        } else {
            header("Location: user/dashboard.php");
            exit;
        }
    } else {
        echo "<script>alert('Email atau Password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/auth.css">

</head>

<body>

    <div class="login-card">

        <div class="logo">
            <i class="bi bi-hospital"></i>
        </div>

        <h2>Login Klinik</h2>

        <form method="POST">

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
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
                name="login"
                class="btn btn-primary">

                Login

            </button>

            <div class="link mt-3">

                Belum punya akun?

                <a href="register.php">

                    Daftar

                </a>

            </div>

        </form>

    </div>

</body>

</html>