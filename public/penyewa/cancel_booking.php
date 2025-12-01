<?php
session_start();
require_once "../../config/database.php";

if (!isset($_GET['id'])) {
    header("Location: riwayat_booking.php");
    exit;
}

$id_booking = $_GET['id'];
$id_user = $_SESSION['id_user'];

// Cek apakah booking milik user
$cek = mysqli_query($conn, "SELECT * FROM booking WHERE id_booking = $id_booking AND id_user = $id_user");

if (mysqli_num_rows($cek) == 0) {
    $_SESSION['error'] = "Aksi tidak diizinkan!";
    header("Location: riwayat_booking.php");
    exit;
}

// Update status menjadi cancel
mysqli_query($conn, "UPDATE booking SET status='cancel' WHERE id_booking=$id_booking");

$_SESSION['success'] = "Booking berhasil dibatalkan.";
header("Location: riwayat_booking.php");
exit;
    