<?php
session_start();
include '../koneksi.php';
/** @var mysqli $conn */

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE reservasi
SET status='Dibatalkan'
WHERE id_reservasi='$id'
");

header("Location: riwayat.php");
exit;
?>