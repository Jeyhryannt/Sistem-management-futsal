<?php
require_once __DIR__ . '/../../config/database.php';

class Owner
{
    // --- PEMASUKAN BULANAN ---
    public static function pemasukanBulanan()
    {
        global $conn;
        $month = date("m");
        $sql = "SELECT SUM(pemasukan) AS total FROM keuangan 
                WHERE MONTH(tanggal) = '$month'";
        return mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    }

    // --- PENGELUARAN BULANAN ---
    public static function pengeluaranBulanan()
    {
        global $conn;
        $month = date("m");
        $sql = "SELECT SUM(pengeluaran) AS total FROM keuangan 
                WHERE MONTH(tanggal) = '$month'";
        return mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    }

    // --- BOOKING BULANAN ---
    public static function bookingBulanan()
    {
        global $conn;
        $month = date("m");
        $sql = "SELECT COUNT(*) AS total FROM booking 
                WHERE MONTH(tanggal) = '$month'";
        return mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    }

    // --- KERUSAKAN BULANAN ---
    public static function kerusakanBulanan()
    {
        global $conn;
        $month = date("m");
        $sql = "SELECT COUNT(*) AS total FROM kerusakan 
                WHERE MONTH(tanggal_lapor) = '$month'";
        return mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    }

    // --- LAPORAN KEUANGAN ---
    public static function getLaporanKeuangan()
    {
        global $conn;
        $sql = "SELECT * FROM keuangan ORDER BY tanggal DESC";
        return mysqli_query($conn, $sql);
    }

    public static function totalPemasukanKeseluruhan()
    {
        global $conn;
        $sql = "SELECT SUM(pemasukan) AS total FROM keuangan";
        return mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    }

    public static function totalPengeluaranKeseluruhan()
    {
        global $conn;
        $sql = "SELECT SUM(pengeluaran) AS total FROM keuangan";
        return mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    }

    // --- LAPORAN BOOKING ---
    public static function getLaporanBooking()
    {
        global $conn;
        $sql = "SELECT b.*, u.nama 
                FROM booking b
                JOIN users u ON b.id_user = u.id_user
                ORDER BY b.tanggal DESC";
        return mysqli_query($conn, $sql);
    }

    public static function totalBooking()
    {
        global $conn;
        $sql = "SELECT COUNT(*) AS total FROM booking";
        return mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    }

    // --- LAPORAN KERUSAKAN ---
    public static function getLaporanKerusakan()
    {
        global $conn;
        $sql = "SELECT k.*, u.nama 
                FROM kerusakan k
                JOIN users u ON k.id_user = u.id_user
                ORDER BY tanggal_lapor DESC";
        return mysqli_query($conn, $sql);
    }

    public static function totalKerusakan()
    {
        global $conn;
        $sql = "SELECT COUNT(*) AS total FROM kerusakan";
        return mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    }

    // --- GRAFIK PEMASUKAN ---
    public static function grafikPemasukan()
    {
        global $conn;
        $sql = "SELECT MONTH(tanggal) AS bulan, SUM(pemasukan) AS total
                FROM keuangan GROUP BY MONTH(tanggal)";
        return mysqli_query($conn, $sql);
    }

    // --- GRAFIK PENGELUARAN ---
    public static function grafikPengeluaran()
    {
        global $conn;
        $sql = "SELECT MONTH(tanggal) AS bulan, SUM(pengeluaran) AS total
                FROM keuangan GROUP BY MONTH(tanggal)";
        return mysqli_query($conn, $sql);
    }

    // --- GRAFIK BOOKING ---
    public static function grafikBooking()
    {
        global $conn;
        $sql = "SELECT MONTH(tanggal) AS bulan, COUNT(*) AS total
                FROM booking GROUP BY MONTH(tanggal)";
        return mysqli_query($conn, $sql);
    }

    // --- GRAFIK KERUSAKAN ---
    public static function grafikKerusakan()
    {
        global $conn;
        $sql = "SELECT MONTH(tanggal_lapor) AS bulan, COUNT(*) AS total
                FROM kerusakan GROUP BY MONTH(tanggal_lapor)";
        return mysqli_query($conn, $sql);
    }
}
