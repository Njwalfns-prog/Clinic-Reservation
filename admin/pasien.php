<?php

session_start();
include '../koneksi.php';
/** @var mysqli $conn */

$data = mysqli_query($conn,
"SELECT * FROM users
WHERE role='user'");
?>

<h2>Data Pasien</h2>

<table class="table table-hover table-bordered">

<thead class="table-primary">

<tr>
<th>ID</th>
<th>Nama</th>
<th>Email</th>
<th>No HP</th>
</tr>

</thead>

<tbody>

<?php while($p=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $p['id_user']; ?></td>
<td><?= $p['nama']; ?></td>
<td><?= $p['email']; ?></td>
<td><?= $p['no_hp']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>