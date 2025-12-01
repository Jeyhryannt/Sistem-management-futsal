<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penjaga') {
    header("Location: ../login.php");
    exit;
}

// Set tanggal untuk tampilan
$today = date('d F Y');  // Format: 01 December 2025

// Load controller untuk data statistik
require_once "../../app/controllers/PenjagaController.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjaga Lapangan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f5f7fa;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        .date {
            color: #bdc3c7;
            font-size: 16px;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card.income { border-top: 5px solid #2ecc71; }
        .stat-card.expense { border-top: 5px solid #e74c3c; }
        .stat-card.booking { border-top: 5px solid #3498db; }
        .stat-card.damage { border-top: 5px solid #f39c12; }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 16px;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .menu-card:hover {
            background: #3498db;
            color: white;
            transform: translateY(-3px);
        }

        .menu-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .menu-title {
            font-size: 18px;
            font-weight: 600;
        }

        .section-title {
            font-size: 22px;
            margin: 30px 0 15px 0;
            color: #2c3e50;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #34495e;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .status-pending { color: #f39c12; font-weight: bold; }
        .status-approved { color: #2ecc71; font-weight: bold; }
        .status-done { color: #3498db; font-weight: bold; }
        .status-cancel { color: #e74c3c; font-weight: bold; }

        .money {
            color: #27ae60;
            font-weight: bold;
        }

        .money.out {
            color: #e74c3c;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #7f8c8d;
            border-top: 1px solid #ddd;
        }
        
        .success {
            color: #2ecc71;
            background: #d5f4e6;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .error {
            color: #e74c3c;
            background: #fadbd8;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <!-- HEADER -->
        <header>
            <div class="header-top">
                <div class="welcome">
    <h1><i class="fas fa-user-circle"></i> Halo, <?php echo $_SESSION['nama']; ?>!</h1>
    <p class="date"><?php echo $today; ?></p>  <!-- ← ERROR DI SINI -->
</div>
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
            <p>Selamat datang di dashboard penjaga lapangan futsal</p>
        </header>

  <!-- NOTIFIKASI -->
<!-- HAPUS INI (kode di luar <body>) -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="success" style="margin:20px; padding:15px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:5px;">
        <i class="fas fa-check-circle"></i> 
        <?php 
        echo $_SESSION['success']; 
        unset($_SESSION['success']);  // Hapus setelah ditampilkan
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="error" style="margin:20px; padding:15px; background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; border-radius:5px;">
        <i class="fas fa-exclamation-circle"></i> 
        <?php 
        echo $_SESSION['error']; 
        unset($_SESSION['error']);  // Hapus setelah ditampilkan
        ?>
    </div>
<?php endif; ?>

        <!-- STATISTIK -->
        <div class="stats-container">
            <div class="stat-card income">
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-value">Rp <?php echo number_format($pemasukan_hari_ini, 0, ',', '.'); ?></div>
                <div cla ss="stat-label">Pemasukan Hari Ini</div>
            </div>

            <div class="stat-card expense">
                <div class="stat-icon"><i class="fas fa-money-bill"></i></div>
                <div class="stat-value">Rp <?php echo number_format($pengeluaran_hari_ini, 0, ',', '.'); ?></div>
                <div class="stat-label">Pengeluaran Hari Ini</div>
            </div>

            <div class="stat-card booking">
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-value"><?php echo $booking_hari_ini; ?></div>
                <div class="stat-label">Booking Hari Ini</div>
            </div>

            <div class="stat-card damage">
                <div class="stat-icon"><i class="fas fa-tools"></i></div>
                <div class="stat-value"><?php echo $kerusakan_baru; ?></div>
                <div class="stat-label">Kerusakan Perlu Perbaikan</div>
            </div>
        </div>

        <!-- MENU UTAMA -->
        <h2 class="section-title"><i class="fas fa-bars"></i> Menu Utama</h2>
        <div class="menu-container">
            <a href="input_keuangan.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-cash-register"></i></div>
                <div class="menu-title">Input Keuangan</div>
            </a>

              <a href="kelola_booking.php" class="menu-card">
        <div class="menu-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="menu-title">Kelola Booking</div>
    </a>

            <a href="input_kerusakan.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="menu-title">Lapor Kerusakan</div>
            </a>

            <a href="input_penyewaan.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="menu-title">Input Penyewaan</div>
            </a>

            <a href="riwayat.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-history"></i></div>
                <div class="menu-title">Riwayat Data</div>
            </a>
        </div>

        <!-- BOOKING HARI INI -->
        <h2 class="section-title"><i class="fas fa-calendar-day"></i> Booking Hari Ini</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama Penyewa</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($booking_hari_ini_detail) > 0): ?>
                        <?php while ($booking = mysqli_fetch_assoc($booking_hari_ini_detail)): ?>
                            <tr>
                                <td><?php echo $booking['nama']; ?></td>
                                <td><?php echo $booking['jam_mulai'] . ' - ' . $booking['jam_selesai']; ?></td>
                                <td class="status-<?php echo $booking['status']; ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </td>
                                <td><?php echo $booking['catatan'] ?: '-'; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 30px;">
                                <i class="fas fa-calendar-times" style="font-size: 40px; color: #bdc3c7; margin-bottom: 10px;"></i><br>
                                Tidak ada booking hari ini
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- KEUANGAN TERBARU -->
        <h2 class="section-title"><i class="fas fa-chart-line"></i> Transaksi Keuangan Terbaru</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pemasukan</th>
                        <th>Pengeluaran</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($keuangan_terbaru) > 0): ?>
                        <?php while ($keuangan = mysqli_fetch_assoc($keuangan_terbaru)): ?>
                            <tr>
                                <td><?php echo $keuangan['tanggal']; ?></td>
                                <td class="money">
                                    <?php echo $keuangan['pemasukan'] > 0 ? 'Rp ' . number_format($keuangan['pemasukan'], 0, ',', '.') : '-'; ?>
                                </td>
                                <td class="money out">
                                    <?php echo $keuangan['pengeluaran'] > 0 ? 'Rp ' . number_format($keuangan['pengeluaran'], 0, ',', '.') : '-'; ?>
                                </td>
                                <td><?php echo $keuangan['keterangan'] ?: '-'; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 30px;">
                                <i class="fas fa-file-invoice-dollar" style="font-size: 40px; color: #bdc3c7; margin-bottom: 10px;"></i><br>
                                Belum ada transaksi keuangan
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <footer>
            <p>© <?php echo date('Y'); ?> - Sistem Manajemen Lapangan Futsal | Role: Penjaga Lapangan</p>
        </footer>
    </div>

    <script>
        // Auto refresh setiap 60 detik
        setTimeout(function() {
            window.location.reload();
        }, 60000);
    </script>
    <script>
// Auto hide notifikasi setelah 5 detik
document.addEventListener('DOMContentLoaded', function() {
    const successMsg = document.querySelector('.success');
    const errorMsg = document.querySelector('.error');
    
    if (successMsg) {
        setTimeout(() => {
            successMsg.style.transition = 'opacity 0.5s';
            successMsg.style.opacity = '0';
            setTimeout(() => successMsg.remove(), 500);
        }, 5000);
    }
    
    if (errorMsg) {
        setTimeout(() => {
            errorMsg.style.transition = 'opacity 0.5s';
            errorMsg.style.opacity = '0';
            setTimeout(() => errorMsg.remove(), 500);
        }, 8000);
    }
});
</script>
</body>
</html>