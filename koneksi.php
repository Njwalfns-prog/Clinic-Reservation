<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "clinic_reservation"
);

if(!$conn){
    die("Koneksi gagal : ".mysqli_connect_error());
}
?>