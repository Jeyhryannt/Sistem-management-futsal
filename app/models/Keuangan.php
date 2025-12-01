<?php
require_once __DIR__ . '/../../config/database.php';

class Keuangan
{
    public static function create($id_user, $tanggal, $pemasukan, $pengeluaran, $keterangan)
    {
        global $conn;

        $query = "INSERT INTO keuangan (id_user, tanggal, pemasukan, pengeluaran, keterangan)
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "issss", $id_user, $tanggal, $pemasukan, $pengeluaran, $keterangan);

        return mysqli_stmt_execute($stmt);
    }
}
