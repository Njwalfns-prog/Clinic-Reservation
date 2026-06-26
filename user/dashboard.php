<?php
session_start();
include '../koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include 'template/header.php';
include 'template/sidebar.php';

$dokter = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM dokter"));
$reservasi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM reservasi WHERE id_user='" . $_SESSION['id_user'] . "'"));
?>

<div class="content">
    <h2 class="fw-bold mb-2">

        👋 Selamat Datang,
        <?= $_SESSION['nama']; ?>

    </h2>

    <p class="text-muted mb-5">

        Selamat datang di Clinic Reservation.
        Silakan gunakan menu di samping untuk melakukan reservasi dokter.

    </p>
    <div class="row g-4">

        <div class="col-lg-6">

            <div class="card dashboard-card">

                <div class="card-body text-center">

                    <i class="bi bi-person-badge display-4 text-primary"></i>

                    <h1><?= $dokter ?></h1>

                    <p>Total Dokter</p>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card dashboard-card">

                <div class="card-body text-center">

                    <i class="bi bi-calendar-check display-4 text-success"></i>

                    <h1><?= $reservasi ?></h1>

                    <p>Reservasi Saya</p>

                </div>

            </div>

        </div>

    </div>

    <h3 class="mt-5 mb-4 fw-bold">

        Dokter Tersedia

    </h3>

   <div class="row g-4">

        <?php

        $data = mysqli_query($conn, "SELECT * FROM dokter LIMIT 3");

        while ($d = mysqli_fetch_assoc($data)) {

        ?>

            <div class="col-lg-4">

                <div class="card doctor-card">

                    <div class="card-body text-center">

                        <i class="bi bi-person-circle doctor-icon"></i>

                        <h4><?= $d['nama_dokter']; ?></h4>

                        <p><?= $d['spesialis']; ?></p>

                        <a
                            href="booking.php?id=<?= $d['id_dokter']; ?>"
                            class="btn btn-primary">

                            <i class="bi bi-calendar-check"></i>
                            Booking

                        </a>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

<?php include 'template/footer.php'; ?>