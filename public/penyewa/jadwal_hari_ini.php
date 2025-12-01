<?php
session_start();
require_once "../../config/database.php";

$tanggal = date("Y-m-d");

$jadwal = mysqli_query($conn, "SELECT * FROM booking WHERE tanggal='$tanggal' ORDER BY jam_mulai");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Hari Ini</title>
    <style>
        table {
            width: 100%; border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ccc; padding: 8px;
        }
        th { background: #eee; }
    </style>
</head>
<body>

<h2>Jadwal Lapangan Hari Ini (<?= $tanggal ?>)</h2>

<table>
    <tr>
        <th>Jam Mulai</th>
        <th>Jam Selesai</th>
        <th>Penyewa</th>
        <th>Status</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($jadwal)) : ?>
        <tr>
            <td><?= $row['jam_mulai'] ?></td>
            <td><?= $row['jam_selesai'] ?></td>
            <td><?= $row['id_user'] ?></td> 
            <td><?= $row['status'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
