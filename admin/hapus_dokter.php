<?php

include '../koneksi.php';
/** @var mysqli $conn */

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM dokter
WHERE id_dokter='$id'");

header("Location: dokter.php");