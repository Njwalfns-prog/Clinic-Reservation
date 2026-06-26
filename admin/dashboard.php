<?php
session_start();
include '../koneksi.php';
/** @var mysqli $conn */

if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$dokter = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM dokter"));
$pasien = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='user'"));
$jadwal = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM jadwal"));

include'template/header.php';
include'template/sidebar.php';
?>


<div class="content">

<nav class="navbar navbar-light bg-white shadow-sm rounded px-3 mb-4">

<h5>
Selamat Datang,
<?= $_SESSION['nama']; ?>
</h5>

</nav>

<div class="row">

<div class="col-md-4">

<div class="card card-dashboard text-center p-3">

<h1 class="text-primary">
<?= $dokter ?>
</h1>

<h5>Total Dokter</h5>

</div>

</div>

<div class="col-md-4">

<div class="card card-dashboard text-center p-3">

<h1 class="text-success">
<?= $pasien ?>
</h1>

<h5>Total Pasien</h5>

</div>

</div>

<div class="col-md-4">

<div class="card card-dashboard text-center p-3">

<h1 class="text-danger">
<?= $jadwal ?>
</h1>

<h5>Total Jadwal</h5>

</div>

</div>

</div>

</div>

</body>
</html>