<?php
$host = 'localhost';
$user = 'root'; // default Laragon
$pass = '';     // default Laragon kosong
$db   = 'futsal_booking';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>