<?php

session_start();

if(!isset($_SESSION['id_user'])){
    die("Silakan login terlebih dahulu");
}
include '../koneksi.php';
/** @var mysqli $conn */

$id_dokter = $_GET['id'];

if(isset($_POST['booking'])){

    $id_user = $_SESSION['id_user'];

    $tanggal = $_POST['tanggal'];

    $jam = $_POST['jam'];

    $keluhan = $_POST['keluhan'];

    $query = mysqli_query($conn,"
    INSERT INTO reservasi(
        id_user,
        id_dokter,
        tanggal,
        jam,
        keluhan
    )
    VALUES(
        '$id_user',
        '$id_dokter',
        '$tanggal',
        '$jam',
        '$keluhan'
    )
    ");

    if(!$query){
        die("Error: " . mysqli_error($conn));
    }

    echo "Booking berhasil";

} 

?>

<form method="POST">

    <p>Tanggal</p>
    <input type="date" name="tanggal" required>

    <p>Jam</p>
    <input type="time" name="jam" required>

    <p>Keluhan</p>
    <textarea name="keluhan" required></textarea>

    <br><br>

    <button type="submit" name="booking">
        Booking
    </button>

</form>