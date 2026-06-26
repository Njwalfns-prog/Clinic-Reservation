<?php

session_start();
include '../koneksi.php';
/** @var mysqli $conn */
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['simpan'])){

    $dokter = $_POST['dokter'];
    $hari = $_POST['hari'];
    $mulai = $_POST['mulai'];
    $selesai = $_POST['selesai'];

    $query = mysqli_query($conn,"
    INSERT INTO jadwal(
    id_dokter,
    hari,
    jam_mulai,
    jam_selesai
    )
    VALUES(
    '$dokter',
    '$hari',
    '$mulai',
    '$selesai'
    )
    ");
       echo "
    <div class='alert alert-success'>
    Jadwal berhasil ditambahkan
    </div>
    ";
}

?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kelola Jadwal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">
<h2 class="mb-4">
Kelola Jadwal Dokter
</h2>

<div class="card p-4">

<form method="POST">

<div class="mb-3">

<label>Dokter</label>

<select
name="dokter"
class="form-select">

<?php

$data_dokter = mysqli_query(
$conn,
"SELECT * FROM dokter"
);

while($d = mysqli_fetch_assoc($data_dokter)){
?>

<option value="<?= $d['id_dokter']; ?>">

<?= $d['nama_dokter']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Hari</label>

<input
type="text"
name="hari"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jam Mulai</label>

<input
type="time"
name="mulai"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jam Selesai</label>

<input
type="time"
name="selesai"
class="form-control"
required>

</div>

<button
type="submit"
class="btn btn-primary"
name="simpan">

Tambah Jadwal

</button>

</form>

</div>

<hr>

<h4>Data Jadwal</h4>

<table class="table table-bordered table-striped table-hover">

<thead>

<tr>
<th>Dokter</th>
<th>Hari</th>
<th>Jam Mulai</th>
<th>Jam Selesai</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php

$data = mysqli_query($conn,"
SELECT *
FROM jadwal j
JOIN dokter d
ON j.id_dokter = d.id_dokter
");

while($j = mysqli_fetch_assoc($data)){
    
?>

<tr>

<td><?= $j['nama_dokter']; ?></td>

<td><?= $j['hari']; ?></td>

<td><?= $j['jam_mulai']; ?></td>

<td><?= $j['jam_selesai']; ?></td>

<td>

<a
href="hapus_jadwal.php?id=<?= $j['id_jadwal']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus jadwal ini?')">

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