<?php

include '../koneksi.php';
/** @var mysqli $conn*/

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM jadwal
WHERE id_jadwal='$id'"
);

header("Location: jadwal.php");
exit;