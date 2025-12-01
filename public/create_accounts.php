<?php
// Koneksi database
require_once "../config/database.php";

echo "<h2>Membuat Akun Testing</h2>";

// Hapus data lama
mysqli_query($conn, "DELETE FROM users");
echo "Data lama dihapus.<br>";

// Password yang akan dipakai
$password = "123"; // Password sederhana untuk testing

// Generate hash
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Hash untuk password '$password': <br><strong>$hash</strong><br><br>";

// Data akun
$accounts = [
    ['Pemilik Utama', 'pemilik', $hash, 'pemilik'],
    ['Penjaga Lapangan', 'penjaga', $hash, 'penjaga'], 
    ['Penyewa Customer', 'penyewa', $hash, 'penyewa']
];

// Insert ke database
foreach ($accounts as $acc) {
    $nama = $acc[0];
    $username = $acc[1];
    $password_hash = $acc[2];
    $role = $acc[3];
    
    $sql = "INSERT INTO users (nama, username, password, role) 
            VALUES ('$nama', '$username', '$password_hash', '$role')";
    
    if (mysqli_query($conn, $sql)) {
        echo "✅ Akun <strong>$username</strong> berhasil dibuat!<br>";
    } else {
        echo "❌ Error: " . mysqli_error($conn) . "<br>";
    }
}

echo "<hr>";
echo "<h3>AKUN UNTUK LOGIN:</h3>";
echo "1. Username: <strong>pemilik</strong> | Password: <strong>$password</strong> (Role: Pemilik)<br>";
echo "2. Username: <strong>penjaga</strong> | Password: <strong>$password</strong> (Role: Penjaga)<br>";
echo "3. Username: <strong>penyewa</strong> | Password: <strong>$password</strong> (Role: Penyewa)<br>";

echo "<hr>";
echo "<h3>Data di Database:</h3>";
$result = mysqli_query($conn, "SELECT id_user, nama, username, role, LEFT(password, 30) as pass_preview FROM users");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Nama</th><th>Username</th><th>Role</th><th>Password (preview)</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['id_user']}</td>";
    echo "<td>{$row['nama']}</td>";
    echo "<td>{$row['username']}</td>";
    echo "<td>{$row['role']}</td>";
    echo "<td>{$row['pass_preview']}...</td>";
    echo "</tr>";
}
echo "</table>";
?>