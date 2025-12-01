<?php
session_start();
require_once __DIR__ . '/../models/User.php';

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Ambil data user berdasarkan username
    $result = User::login($username);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        // Verifikasi password
        if (password_verify($password, $user['password'])) {

            // Simpan session
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];

            // arahkan sesuai role
            if ($user['role'] == 'penyewa') {
                header("Location: ../../public/penyewa/dashboard.php");
            } 
            elseif ($user['role'] == 'penjaga') {
                header("Location: ../../public/penjaga/dashboard.php");
            } 
            elseif ($user['role'] == 'pemilik') {
                header("Location: ../../public/pemilik/dashboard.php");
            }

            exit;

        } else {
            $_SESSION['error'] = "Password salah!";
            header("Location: ../../public/login.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "Username tidak ditemukan!";
        header("Location: ../../public/login.php");
        exit;
    }
}

// ============ TAMBAHKAN KODE INI DI BAWAH ============

// Jika akses langsung ke AuthController.php tanpa submit form
// Redirect kembali ke halaman login
header("Location: ../../public/login.php");
exit;

?>