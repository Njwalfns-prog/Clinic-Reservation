<?php

session_start();
include '../koneksi.php';
/** @var mysqli $conn */


if(!isset($_SESSION['id_user'])){
    die("Silakan login terlebih dahulu");
}

include 'template/header.php';
include 'template/sidebar.php';

if(!isset($_GET['id'])){
    header("Location: dokter.php");
    exit;
}

$id_dokter = $_GET['id'];

if(isset($_POST['booking'])){

    $id_user = $_SESSION['id_user'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $keluhan = $_POST['keluhan'];

    $query = mysqli_query($conn,"
    INSERT INTO reservasi(
        id_user,
        id_dokter,
        tanggal,
        jam,
        keluhan
    )
    VALUES(
        '$id_user',
        '$id_dokter',
        '$tanggal',
        '$jam',
        '$keluhan'
    )
    ");

    if(!$query){
        die(mysqli_error($conn));
    }

    echo "<script>
    alert('Booking berhasil');
    window.location='riwayat.php';
    </script>";
}
?>

<div class="content">

<div class="container">

<div class="card shadow p-4">

<h2 class="mb-4">

<i class="bi bi-calendar-check"></i>

Booking Dokter

</h2>

<form method="POST">

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jam</label>

<input
type="time"
name="jam"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Keluhan</label>

<textarea
name="keluhan"
class="form-control"
rows="4"
required></textarea>

</div>

<button
type="submit"
class="btn btn-primary"
name="booking">

<i class="bi bi-check-circle"></i>
Booking Sekarang

</button>

</form>

</div>

</div>

</div>

<?php include 'template/footer.php'; ?>
