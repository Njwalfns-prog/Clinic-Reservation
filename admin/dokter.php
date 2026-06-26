<?php

session_start();
include '../koneksi.php';
/** @var mysqli $conn */

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $spesialis = $_POST['spesialis'];

    mysqli_query($conn,"
    INSERT INTO dokter(
        nama_dokter,
        spesialis
    )
    VALUES(
        '$nama',
        '$spesialis'
    )
    ");
}

$data = mysqli_query($conn,"SELECT * FROM dokter");

?>

<!DOCTYPE html>
<html>
<head>

<title>Kelola Dokter</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2 class="mb-4">Kelola Dokter</h2>

<div class="card p-4 mb-4">

<form method="POST">

<div class="mb-3">

<label>Nama Dokter</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Spesialis</label>

<input
type="text"
name="spesialis"
class="form-control"
required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-primary">

Tambah Dokter

</button>

</form>

</div>

<table class="table table-bordered table-striped">

<thead class="table-primary">

<tr>
<th>ID</th>
<th>Nama Dokter</th>
<th>Spesialis</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $d['id_dokter']; ?></td>

<td><?= $d['nama_dokter']; ?></td>

<td><?= $d['spesialis']; ?></td>

<td>

<a
href="hapus_dokter.php?id=<?= $d['id_dokter']; ?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>