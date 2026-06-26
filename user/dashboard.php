<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: ../login.php");
    exit;
}
?>

<h1>Dashboard User</h1>

<h3>Halo, <?= $_SESSION['nama']; ?></h3>

<a href="dokter.php">Lihat Dokter</a><br>
<a href="riwayat.php">Riwayat Reservasi</a><br>
<a href="../logout.php">Logout</a>