<?php
session_start();
// Cek role - HARUS PENYEWA
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyewa') {
    header("Location: ../login.php");
    exit;
}

// NOTIFIKASI SIMPLE - TAMBAHKAN INI
$successMsg = $_SESSION['success'] ?? '';
$errorMsg = $_SESSION['error'] ?? '';

// Clear session message setelah disimpan
unset($_SESSION['success']);
unset($_SESSION['error']);

// Load model untuk data booking
require_once "../../app/models/Booking.php";

$id_user = $_SESSION['id_user'];
$bookings = Booking::getByUser($id_user);

// Hitung statistik
$totalBookings = 0;
$pendingBookings = 0;
$approvedBookings = 0;
$rejectedBookings = 0;

while ($row = mysqli_fetch_assoc($bookings)) {
    $totalBookings++;
    switch ($row['status']) {
        case 'pending': $pendingBookings++; break;
        case 'approved': $approvedBookings++; break;
        case 'rejected': $rejectedBookings++; break;
    }
}

// Reset pointer
mysqli_data_seek($bookings, 0);

$today = date('d F Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penyewa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa, #e4e8f0);
            color: #333;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(52, 152, 219, 0.2);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.1;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .welcome p {
            color: rgba(255,255,255,0.9);
            font-size: 16px;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        /* STATISTIK */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.3s;
            border-top: 5px solid;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .stat-card.total { border-color: #3498db; }
        .stat-card.pending { border-color: #f39c12; }
        .stat-card.approved { border-color: #2ecc71; }
        .stat-card.rejected { border-color: #e74c3c; }

        .stat-icon {
            font-size: 42px;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 36px;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 16px;
            font-weight: 500;
        }

        /* MENU */
        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .menu-card {
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 2px solid transparent;
        }

        .menu-card:hover {
            border-color: #3498db;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.15);
        }

        .menu-card.primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .menu-card.primary:hover {
            background: linear-gradient(135deg, #2980b9, #3498db);
        }

        .menu-icon {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .menu-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .menu-desc {
            font-size: 14px;
            color: #7f8c8d;
            opacity: 0.8;
        }

        /* RIWAYAT BOOKING */
        .section-title {
            font-size: 24px;
            margin: 40px 0 20px;
            color: #2c3e50;
            padding-bottom: 15px;
            border-bottom: 3px solid #3498db;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #34495e;
            color: white;
            padding: 18px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status-done {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }

        .empty-state i {
            font-size: 70px;
            margin-bottom: 20px;
            color: #bdc3c7;
            opacity: 0.6;
        }

        /* FOOTER */
        footer {
            text-align: center;
            margin-top: 50px;
            padding: 25px;
            color: #7f8c8d;
            border-top: 1px solid #ddd;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .welcome h1 {
                font-size: 26px;
                flex-direction: column;
                gap: 10px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .menu-container {
                grid-template-columns: 1fr;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <header class="header">
            <div class="header-content">
                <div class="welcome">
                    <h1>
                        <i class="fas fa-user-circle"></i>
                        Halo, <?= $_SESSION['nama'] ?>!
                    </h1>
                    <p><i class="far fa-calendar"></i> <?= $today ?></p>
                </div>
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </header>


        <!-- NOTIFIKASI SIMPLE -->
        <?php if ($successMsg): ?>
        <div class="success" style="margin: 0 0 25px 0; padding: 15px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 8px;">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($successMsg) ?>
        </div>
        <?php endif; ?>
        
        <?php if ($errorMsg): ?>
        <div class="error" style="margin: 0 0 25px 0; padding: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 8px;">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($errorMsg) ?>
        </div>
        <?php endif; ?>

        <!-- STATISTIK -->
        <div class="stats-container">
            <div class="stat-card total">
                <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-value"><?= $totalBookings ?></div>
                <div class="stat-label">Total Booking</div>
            </div>

            <div class="stat-card pending">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-value"><?= $pendingBookings ?></div>
                <div class="stat-label">Menunggu Persetujuan</div>
            </div>

            <div class="stat-card approved">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value"><?= $approvedBookings ?></div>
                <div class="stat-label">Disetujui</div>
            </div>

            <div class="stat-card rejected">
                <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
                <div class="stat-value"><?= $rejectedBookings ?></div>
                <div class="stat-label">Ditolak</div>
            </div>
        </div>

        <!-- MENU UTAMA -->
        <h2 class="section-title"><i class="fas fa-bars"></i> Menu Utama</h2>
        <div class="menu-container">
            <a href="form_booking.php" class="menu-card primary">
                <div class="menu-icon"><i class="fas fa-futbol"></i></div>
                <div class="menu-title">Booking Lapangan</div>
                <div class="menu-desc">Pesan lapangan futsal online</div>
            </a>

            <a href="riwayat_booking.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-history"></i></div>
                <div class="menu-title">Riwayat Booking</div>
                <div class="menu-desc">Lihat semua booking Anda</div>
            </a>

            <a href="#" class="menu-card">
                <div class="menu-icon"><i class="fas fa-cog"></i></div>
                <div class="menu-title">Pengaturan</div>
                <div class="menu-desc">Ubah profil & password</div>
            </a>

            <a href="#" class="menu-card">
                <div class="menu-icon"><i class="fas fa-question-circle"></i></div>
                <div class="menu-title">Bantuan</div>
                <div class="menu-desc">Pusat bantuan & FAQ</div>
            </a>
        </div>

        <!-- RIWAYAT BOOKING TERBARU -->
        <h2 class="section-title"><i class="fas fa-history"></i> Riwayat Booking Terbaru</h2>
        <div class="table-container">
            <?php if ($totalBookings > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $counter = 0;
                        mysqli_data_seek($bookings, 0); // Reset pointer lagi
                        while ($counter < 5 && $booking = mysqli_fetch_assoc($bookings)): 
                            $counter++;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($booking['tanggal'] ?? '-') ?></td>
                                <td><?= htmlspecialchars(($booking['jam_mulai'] ?? '') . ' - ' . ($booking['jam_selesai'] ?? '')) ?></td>
                                <td>
                                    <span class="status-badge status-<?= htmlspecialchars($booking['status'] ?? 'pending') ?>">
                                        <?= strtoupper($booking['status'] ?? 'PENDING') ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($booking['catatan'] ?: '-') ?></td>
                                <td><?= isset($booking['created_at']) ? date('d/m/Y', strtotime($booking['created_at'])) : '-' ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>Belum Ada Booking</h3>
                    <p>Anda belum melakukan booking lapangan futsal.</p>
                    <a href="form_booking.php" class="logout-btn" style="margin-top: 20px; display: inline-block;">
                        <i class="fas fa-futbol"></i> Booking Sekarang
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- FOOTER -->
        <footer>
            <p>© <?= date('Y') ?> - Sistem Booking Lapangan Futsal</p>
            <p style="margin-top: 10px; font-size: 14px;">
                <i class="fas fa-phone"></i> 0812-3456-7890 | 
                <i class="fas fa-map-marker-alt"></i> Jl. Lapangan Futsal No. 123
            </p>
        </footer>
    </div>

    <script>
        // Auto refresh dashboard setiap 2 menit
        setTimeout(() => {
            window.location.reload();
        }, 120000);

        / Auto hide notifications
setTimeout(() => {
    const successMsg = document.querySelector('.success');
    const errorMsg = document.querySelector('.error');
    
    if (successMsg) {
        successMsg.style.transition = 'opacity 0.5s';
        successMsg.style.opacity = '0';
        setTimeout(() => successMsg.remove(), 500);
    }
    
    if (errorMsg) {
        errorMsg.style.transition = 'opacity 0.5s';
        errorMsg.style.opacity = '0';
        setTimeout(() => errorMsg.remove(), 500);
    }
}, 500);
    </script>
</body>
</html>