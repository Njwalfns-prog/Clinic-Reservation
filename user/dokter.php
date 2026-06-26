<?php
include '../koneksi.php';
/** @var mysqli $conn */

$data = mysqli_query($conn,
"SELECT * FROM dokter");
?>

<h2>Daftar Dokter</h2>

<table border="1">

<tr>
<th>Nama</th>
<th>Spesialis</th>
<th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $d['nama_dokter']; ?></td>

<td><?= $d['spesialis']; ?></td>

<td>

<a href="booking.php?id=
<?= $d['id_dokter']; ?>
">

Booking

</a>

</td>

</tr>

<?php } ?>

</table>