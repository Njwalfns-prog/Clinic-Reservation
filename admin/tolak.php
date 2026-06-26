<?php

include '../koneksi.php';
/** @var mysqli $conn */
$id=$_GET['id'];

mysqli_query($conn,"
UPDATE reservasi
SET status='Ditolak'
WHERE id_reservasi='$id'
");

header("Location: reservasi.php");