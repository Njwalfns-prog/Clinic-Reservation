<?php

session_start();
include '../koneksi.php';
/** @var mysqli $conn */

$id_user = $_SESSION['id_user'];

$data = mysqli_query($conn,"
SELECT *
FROM reservasi r
JOIN dokter d
ON r.id_dokter=d.id_dokter
WHERE id_user='$id_user'
");
?>

<table border="1">

<tr>
<th>Dokter</th>
<th>Tanggal</th>
<th>Status</th>
</tr>

<?php while($r=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $r['nama_dokter']; ?></td>

<td><?= $r['tanggal']; ?></td>

<td><?= $r['status']; ?></td>

</tr>

<?php } ?>

</table>