<?php
session_start();
require_once __DIR__ . '/../models/Booking.php';

if (isset($_POST['booking_submit'])) {

    $id_user    = $_SESSION['id_user'];
    $tanggal    = $_POST['tanggal'];
    $jam_mulai  = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $catatan    = $_POST['catatan'];

    // Cek jadwal bentrok
    $cek = Booking::cekBentrok($tanggal, $jam_mulai, $jam_selesai);

    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = "Maaf, jadwal sudah ditempati pengguna lain!";
        header("Location: ../../public/penyewa/form_booking.php");
        exit;
    }

    // Simpan booking
    $result = Booking::create($id_user, $tanggal, $jam_mulai, $jam_selesai, $catatan);

    if ($result) {
        $_SESSION['success'] = "Booking berhasil! Menunggu persetujuan.";
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat menyimpan booking.";
    }

    header("Location: ../../public/penyewa/form_booking.php");
    exit;
}
