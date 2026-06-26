<?php
session_start();
include '../koneksi.php';
/** @var mysqli $conn */

if(!isset($_SESSION['id_user'])){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM dokter");

include 'template/header.php';
include 'template/sidebar.php';
?>

<div class="content">

<h2 class="mb-4">
<i class="bi bi-person-badge"></i>
Daftar Dokter
</h2>

<div class="row">

<?php while($d = mysqli_fetch_assoc($data)){ ?>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card doctor-card shadow">

<div class="card-body text-center">

<i class="bi bi-person-circle text-primary display-1"></i>

<h4 class="mt-3">
<?= $d['nama_dokter']; ?>
</h4>

<p class="text-muted">
<?= $d['spesialis']; ?>
</p>

<a
href="booking.php?id=<?= $d['id_dokter']; ?>"
class="btn btn-primary">

<i class="bi bi-calendar-check"></i>

Booking

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include 'template/footer.php'; ?>