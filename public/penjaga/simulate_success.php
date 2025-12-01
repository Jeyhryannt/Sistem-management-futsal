<?php
session_start();

// Simulate success
$_SESSION['success'] = "✅ TEST: Penyewaan berhasil untuk Budi (10:00 - 12:00)";

// Redirect ke dashboard
header("Location: dashboard.php");
exit;
?>