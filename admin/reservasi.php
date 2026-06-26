<?php
session_start();
include '../koneksi.php';
/** @var mysqli $conn */
if(!isset($_SESSION['id_user']) || $_SESSION['role']!="admin"){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn,"
SELECT
r.*,
u.nama,
d.nama_dokter
FROM reservasi r
JOIN users u ON r.id_user=u.id_user
JOIN dokter d ON r.id_dokter=d.id_dokter
ORDER BY r.id_reservasi DESC
");

include 'template/header.php';
include 'template/sidebar.php';
?>

<div class="content">

<div class="container">

<div class="card shadow p-4">

<h2 class="mb-4">
<i class="bi bi-journal-medical"></i>
Data Reservasi
</h2>

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>Pasien</th>
<th>Dokter</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Keluhan</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($r=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $r['nama']; ?></td>

<td><?= $r['nama_dokter']; ?></td>

<td><?= $r['tanggal']; ?></td>

<td><?= $r['jam']; ?></td>

<td><?= $r['keluhan']; ?></td>

<td>

<?php

if($r['status']=="Menunggu"){

echo "<span class='badge bg-warning text-dark'>Menunggu</span>";

}elseif($r['status']=="Disetujui"){

echo "<span class='badge bg-success'>Disetujui</span>";

}elseif($r['status']=="Ditolak"){

echo "<span class='badge bg-danger'>Ditolak</span>";

}else{

echo "<span class='badge bg-secondary'>".$r['status']."</span>";

}

?>

</td>

<td>

<?php if($r['status']=="Menunggu"){ ?>

<a
href="setujui.php?id=<?= $r['id_reservasi']; ?>"
class="btn btn-success btn-sm">

<i class="bi bi-check-circle"></i>

</a>

<a
href="tolak.php?id=<?= $r['id_reservasi']; ?>"
class="btn btn-danger btn-sm">

<i class="bi bi-x-circle"></i>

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

<?php include 'template/footer.php'; ?>