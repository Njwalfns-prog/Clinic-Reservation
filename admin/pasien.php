<?php
session_start();
include '../koneksi.php';
/** @var mysqli $conn */

if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM users WHERE role='user'");

include 'template/header.php';
include 'template/sidebar.php';
?>

<div class="content">

<h2 class="mb-4">Data Pasien</h2>

<div class="card shadow p-4">

<table class="table table-bordered table-striped">

<thead class="table-primary">

<tr>
<th>ID</th>
<th>Nama</th>
<th>Email</th>
<th>No HP</th>
</tr>

</thead>

<tbody>

<?php while($p = mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= $p['id_user']; ?></td>
<td><?= $p['nama']; ?></td>
<td><?= $p['email']; ?></td>
<td><?= $p['no_hp']; ?></td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php include 'template/footer.php'; ?>