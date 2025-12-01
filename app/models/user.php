<?php
require_once __DIR__ . '/../../config/database.php';

class User
{
    public static function login($username)
    {
        global $conn;
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }
}