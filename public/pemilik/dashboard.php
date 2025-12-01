<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'pemilik') {
    header("Location: ../login.php");
    exit;
}

require_once "../../app/controllers/PemilikController.php";
$today = date('d F Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik</title>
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, #2c3e50, #1a252f);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .date {
            color: #bdc3c7;
            font-size: 18px;
            font-weight: 500;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
            border-top: 6px solid;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
        }

        .stat-card:nth-child(1) { border-color: #2ecc71; }
        .stat-card:nth-child(2) { border-color: #e74c3c; }
        .stat-card:nth-child(3) { border-color: #3498db; }
        .stat-card:nth-child(4) { border-color: #f39c12; }

        .stat-icon {
            font-size: 45px;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            margin: 15px 0;
            color: #2c3e50;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .section-title {
            font-size: 26px;
            margin: 40px 0 25px 0;
            color: #2c3e50;
            padding-bottom: 15px;
            border-bottom: 3px solid #3498db;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }

        .chart-box {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            padding: 25px;
            color: #7f8c8d;
            border-top: 2px solid #e0e6ed;
            font-size: 16px;
        }

        .quick-access {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .quick-btn {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .quick-btn:hover {
            background: #3498db;
            color: white;
            transform: translateY(-5px);
        }

        .quick-btn i {
            font-size: 32px;
        }

        .btn-title {
            font-size: 16px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header-top {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stat-value {
                font-size: 28px;
            }
            
            .section-title {
                font-size: 22px;
            }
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
                    <h1><i class="fas fa-user-tie"></i> Halo, <?php echo $_SESSION['nama']; ?>!</h1>
                    <p class="date"><?php echo $today; ?> | Role: Pemilik</p>
                </div>
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
            <p style="font-size: 18px; opacity: 0.9;">Selamat datang di dashboard pemilik lapangan futsal</p>
        </header>

        <!-- STATISTIK BULAN INI -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon" style="color: #2ecc71;"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-value">Rp <?= number_format($pemasukan, 0, ',', '.') ?></div>
                <div class="stat-label">Pemasukan Bulan Ini</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="color: #e74c3c;"><i class="fas fa-money-bill"></i></div>
                <div class="stat-value">Rp <?= number_format($pengeluaran, 0, ',', '.') ?></div>
                <div class="stat-label">Pengeluaran Bulan Ini</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="color: #3498db;"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-value"><?= $booking ?>x</div>
                <div class="stat-label">Total Booking</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="color: #f39c12;"><i class="fas fa-tools"></i></div>
                <div class="stat-value"><?= $kerusakan ?>x</div>
                <div class="stat-label">Laporan Kerusakan</div>
            </div>
        </div>

        <!-- MENU AKSES CEPAT -->
        <h2 class="section-title"><i class="fas fa-bolt"></i> Akses Cepat</h2>
        <div class="quick-access">
            <a href="laporan_keuangan.php" class="quick-btn">
                <i class="fas fa-file-invoice-dollar" style="color: #2ecc71;"></i>
                <span class="btn-title">Laporan Keuangan</span>
            </a>
            <a href="laporan_booking.php" class="quick-btn">
                <i class="fas fa-calendar-alt" style="color: #3498db;"></i>
                <span class="btn-title">Laporan Booking</span>
            </a>
            <a href="laporan_kerusakan.php" class="quick-btn">
                <i class="fas fa-exclamation-triangle" style="color: #f39c12;"></i>
                <span class="btn-title">Laporan Kerusakan</span>
            </a>
            <a href="grafik.php" class="quick-btn">
                <i class="fas fa-chart-line" style="color: #9b59b6;"></i>
                <span class="btn-title">Grafik & Analisis</span>
            </a>
        </div>

        <!-- GRAFIK PEMASUKAN -->
        <h2 class="section-title"><i class="fas fa-chart-bar"></i> Grafik Pemasukan Bulanan</h2>
        <div class="chart-container">
            <div class="chart-box">
                <canvas id="chartPemasukan"></canvas>
            </div>
        </div>

        <!-- FOOTER -->
        <footer>
            <p>© <?php echo date('Y'); ?> - Sistem Manajemen Lapangan Futsal | Hak Akses: Pemilik</p>
            <p style="margin-top: 10px; font-size: 14px; opacity: 0.8;">
                <i class="fas fa-info-circle"></i> Dashboard ini menampilkan ringkasan kinerja bulanan
            </p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Grafik Pemasukan
        const ctx = document.getElementById('chartPemasukan');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
                datasets: [{
                    label: 'Pemasukan (Rp)',
                    data: [1200000, 1500000, 1800000, 1000000, 2000000, 2500000, 2200000, 3000000, 2600000, 2800000, 2900000, 3100000],
                    backgroundColor: 'rgba(46, 204, 113, 0.7)',
                    borderColor: 'rgba(46, 204, 113, 1)',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 14,
                                family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            },
                            font: {
                                size: 12
                            }
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });

        // Auto refresh setiap 2 menit
        setTimeout(function() {
            window.location.reload();
        }, 120000);
    </script>
</body>
</html>