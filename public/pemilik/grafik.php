<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'pemilik') {
    header("Location: ../login.php");
    exit;
}

require_once "../../app/controllers/PemilikController.php";

$bulanPemasukan = []; $nilaiPemasukan = [];
while ($row = mysqli_fetch_assoc($grafikPemasukan)) {
    $bulanPemasukan[] = $row['bulan'];
    $nilaiPemasukan[] = $row['total'];
}

$bulanPengeluaran = []; $nilaiPengeluaran = [];
while ($row = mysqli_fetch_assoc($grafikPengeluaran)) {
    $bulanPengeluaran[] = $row['bulan'];
    $nilaiPengeluaran[] = $row['total'];
}

$bulanBooking = []; $nilaiBooking = [];
while ($row = mysqli_fetch_assoc($grafikBooking)) {
    $bulanBooking[] = $row['bulan'];
    $nilaiBooking[] = $row['total'];
}

$bulanKerusakan = []; $nilaiKerusakan = [];
while ($row = mysqli_fetch_assoc($grafikKerusakan)) {
    $bulanKerusakan[] = $row['bulan'];
    $nilaiKerusakan[] = $row['total'];
}

$today = date('d F Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik & Analisis - Pemilik</title>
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

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .nav-btn {
            background: #3498db;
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

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }

        .nav-btn.back {
            background: #7f8c8d;
        }

        .nav-btn.back:hover {
            background: #6c7a7d;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(600px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        @media (max-width: 1300px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }

        .chart-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .chart-title {
            font-size: 22px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chart-title i {
            font-size: 24px;
        }

        .chart-container {
            height: 300px;
            position: relative;
        }

        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .info-box i {
            font-size: 28px;
            color: #3498db;
        }

        .info-content h3 {
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .info-content p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            padding: 25px;
            color: #7f8c8d;
            border-top: 2px solid #e0e6ed;
            font-size: 16px;
        }

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            text-align: center;
        }

        .stat-item h4 {
            color: #7f8c8d;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .stat-item .value {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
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
            
            .nav-buttons {
                flex-direction: column;
                width: 100%;
            }
            
            .chart-grid {
                gap: 20px;
            }
            
            .chart-card {
                padding: 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container">
        <!-- HEADER -->
        <header>
            <div class="header-top">
                <div class="welcome">
                    <h1><i class="fas fa-chart-line"></i> Grafik & Analisis</h1>
                    <p class="date"><?php echo $today; ?> | Data Statistik Lapangan</p>
                </div>
                <div class="nav-buttons">
                    <a href="dashboard.php" class="nav-btn back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <p style="font-size: 18px; opacity: 0.9;">Analisis visual data keuangan dan operasional lapangan futsal</p>
        </header>

        <!-- INFO BOX -->
        <div class="info-box">
            <i class="fas fa-chart-pie"></i>
            <div class="info-content">
                <h3>Analisis Data Lapangan</h3>
                <p>Dashboard ini menampilkan grafik interaktif untuk menganalisis tren pemasukan, pengeluaran, booking, dan laporan kerusakan. Gunakan data ini untuk mengambil keputusan bisnis yang lebih baik.</p>
            </div>
        </div>

        <!-- RINGKASAN STATISTIK -->
        <div class="stats-summary">
            <?php
            $totalPemasukan = array_sum($nilaiPemasukan);
            $totalPengeluaran = array_sum($nilaiPengeluaran);
            $totalBooking = array_sum($nilaiBooking);
            $totalKerusakan = array_sum($nilaiKerusakan);
            ?>
            <div class="stat-item">
                <h4>Total Pemasukan Tahunan</h4>
                <div class="value" style="color: #2ecc71;">Rp <?= number_format($totalPemasukan, 0, ',', '.') ?></div>
            </div>
            <div class="stat-item">
                <h4>Total Pengeluaran Tahunan</h4>
                <div class="value" style="color: #e74c3c;">Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?></div>
            </div>
            <div class="stat-item">
                <h4>Total Booking Tahunan</h4>
                <div class="value" style="color: #3498db;"><?= number_format($totalBooking, 0, ',', '.') ?>x</div>
            </div>
            <div class="stat-item">
                <h4>Total Laporan Kerusakan</h4>
                <div class="value" style="color: #f39c12;"><?= number_format($totalKerusakan, 0, ',', '.') ?>x</div>
            </div>
        </div>

        <!-- GRAFIK GRID -->
        <div class="chart-grid">
            <!-- GRAFIK PEMASUKAN -->
            <div class="chart-card">
                <div class="chart-header">
                    <h2 class="chart-title"><i class="fas fa-money-bill-wave" style="color: #2ecc71;"></i> Grafik Pemasukan</h2>
                </div>
                <div class="chart-container">
                    <canvas id="chartPemasukan"></canvas>
                </div>
            </div>

            <!-- GRAFIK PENGELUARAN -->
            <div class="chart-card">
                <div class="chart-header">
                    <h2 class="chart-title"><i class="fas fa-money-bill" style="color: #e74c3c;"></i> Grafik Pengeluaran</h2>
                </div>
                <div class="chart-container">
                    <canvas id="chartPengeluaran"></canvas>
                </div>
            </div>

            <!-- GRAFIK BOOKING -->
            <div class="chart-card">
                <div class="chart-header">
                    <h2 class="chart-title"><i class="fas fa-calendar-check" style="color: #3498db;"></i> Grafik Booking</h2>
                </div>
                <div class="chart-container">
                    <canvas id="chartBooking"></canvas>
                </div>
            </div>

            <!-- GRAFIK KERUSAKAN -->
            <div class="chart-card">
                <div class="chart-header">
                    <h2 class="chart-title"><i class="fas fa-tools" style="color: #f39c12;"></i> Grafik Kerusakan</h2>
                </div>
                <div class="chart-container">
                    <canvas id="chartKerusakan"></canvas>
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <footer>
            <p>© <?php echo date('Y'); ?> - Sistem Manajemen Lapangan Futsal | Dashboard Analisis Grafik</p>
            <p style="margin-top: 10px; font-size: 14px; opacity: 0.8;">
                <i class="fas fa-sync-alt"></i> Data diperbarui secara real-time dari database
            </p>
        </footer>
    </div>

    <script>
        // Konfigurasi Chart Umum
        Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
        Chart.defaults.color = '#7f8c8d';

        // GRAFIK PEMASUKAN
        new Chart(document.getElementById('chartPemasukan'), {
            type: 'line',
            data: {
                labels: <?= json_encode($bulanPemasukan) ?>,
                datasets: [{
                    label: 'Pemasukan (Rp)',
                    data: <?= json_encode($nilaiPemasukan) ?>,
                    borderWidth: 3,
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // GRAFIK PENGELUARAN
        new Chart(document.getElementById('chartPengeluaran'), {
            type: 'line',
            data: {
                labels: <?= json_encode($bulanPengeluaran) ?>,
                datasets: [{
                    label: 'Pengeluaran (Rp)',
                    data: <?= json_encode($nilaiPengeluaran) ?>,
                    borderWidth: 3,
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // GRAFIK BOOKING
        new Chart(document.getElementById('chartBooking'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($bulanBooking) ?>,
                datasets: [{
                    label: 'Jumlah Booking',
                    data: <?= json_encode($nilaiBooking) ?>,
                    backgroundColor: 'rgba(52, 152, 219, 0.7)',
                    borderColor: 'rgba(52, 152, 219, 1)',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // GRAFIK KERUSAKAN
        new Chart(document.getElementById('chartKerusakan'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($bulanKerusakan) ?>,
                datasets: [{
                    label: 'Laporan Kerusakan',
                    data: <?= json_encode($nilaiKerusakan) ?>,
                    backgroundColor: 'rgba(243, 156, 18, 0.7)',
                    borderColor: 'rgba(243, 156, 18, 1)',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Auto refresh setiap 3 menit
        setTimeout(function() {
            window.location.reload();
        }, 180000);
    </script>
</body>
</html>