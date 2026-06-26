<?php

session_start();
include '../koneksi.php';
/** @var mysqli $conn */

include 'template/header.php';
include 'template/sidebar.php';

$id_user = $_SESSION['id_user'];

$data = mysqli_query($conn,"
SELECT *
FROM reservasi r
JOIN dokter d
ON r.id_dokter = d.id_dokter
WHERE id_user='$id_user'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Riwayat Reservasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/user.css">

</head>

<body>

<div class="sidebar">

<h3 class="text-center">
<i class="bi bi-hospital"></i>
Clinic
</h3>

<hr>

<a href="dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="dokter.php">
<i class="bi bi-person-badge"></i>
Dokter
</a>

<a href="booking.php">
<i class="bi bi-calendar-check"></i>
Booking
</a>

<a href="riwayat.php">
<i class="bi bi-clock-history"></i>
Riwayat
</a>

<a href="../logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<div class="content">

<div class="container">

<div class="card shadow p-4">

<h2 class="mb-4">
<i class="bi bi-clock-history"></i>
Riwayat Reservasi
</h2>

<table class="table table-hover table-bordered align-middle">

<thead class="table-primary">

<tr>
<th>Dokter</th>
<th>Tanggal</th>
<th>Status</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php while($r = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $r['nama_dokter']; ?></td>

<td><?= date('d M Y', strtotime($r['tanggal'])); ?></td>

<td>

<?php
if($r['status']=="Menunggu"){
    echo '<span class="badge bg-warning text-dark">Menunggu</span>';
}elseif($r['status']=="Disetujui"){
    echo '<span class="badge bg-success">Disetujui</span>';
}elseif($r['status']=="Ditolak"){
    echo '<span class="badge bg-danger">Ditolak</span>';
}else{
    echo '<span class="badge bg-secondary">'.$r['status'].'</span>';
}
?>

</td>

<td>

<?php if($r['status']=="Menunggu"){ ?>

<a
href="batal.php?id=<?= $r['id_reservasi']; ?>"
class="btn btn-warning btn-sm"
onclick="return confirm('Batalkan reservasi ini?')">

<i class="bi bi-x-circle"></i>
Batal

</a>

<?php }else{ ?>

-

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>