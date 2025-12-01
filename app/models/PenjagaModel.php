<?php
require_once __DIR__ . '/../../config/database.php';

class PenjagaModel
{
    // TOTAL PEMASUKAN HARI INI
    public static function pemasukanHariIni()
    {
        global $conn;
        $today = date('Y-m-d');
        $sql = "SELECT SUM(pemasukan) AS total FROM keuangan WHERE tanggal = '$today'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }

    // TOTAL PENGELUARAN HARI INI
    public static function pengeluaranHariIni()
    {
        global $conn;
        $today = date('Y-m-d');
        $sql = "SELECT SUM(pengeluaran) AS total FROM keuangan WHERE tanggal = '$today'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }

    // BOOKING HARI INI
    public static function bookingHariIni()
    {
        global $conn;
        $today = date('Y-m-d');
        $sql = "SELECT COUNT(*) AS total FROM booking WHERE tanggal = '$today'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }

    // KERUSAKAN BARU (status 'baru')
    public static function kerusakanBaru()
    {
        global $conn;
        $sql = "SELECT COUNT(*) AS total FROM kerusakan WHERE status = 'baru'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }

    // DATA KEUANGAN TERBARU (5 data)
    public static function keuanganTerbaru()
    {
        global $conn;
        $sql = "SELECT * FROM keuangan ORDER BY tanggal DESC LIMIT 5";
        return mysqli_query($conn, $sql);
    }

    // DATA BOOKING HARI INI
    public static function bookingHariIniDetail()
    {
        global $conn;
        $today = date('Y-m-d');
        $sql = "SELECT b.*, u.nama 
                FROM booking b 
                JOIN users u ON b.id_user = u.id_user 
                WHERE b.tanggal = '$today' 
                ORDER BY b.jam_mulai";
        return mysqli_query($conn, $sql);
    }
}