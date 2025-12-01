<?php
require_once __DIR__ . '/../../config/database.php';

class Kerusakan
{
    public static function create($id_user, $deskripsi, $foto)
    {
        global $conn;

        $query = "INSERT INTO kerusakan (id_user, deskripsi, foto, tanggal_lapor)
                  VALUES (?, ?, ?, CURDATE())";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "iss", $id_user, $deskripsi, $foto);

        return mysqli_stmt_execute($stmt);
    }
}
