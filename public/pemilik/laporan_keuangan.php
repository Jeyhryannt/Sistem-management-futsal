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
    <title>Laporan Keuangan - Pemilik</title>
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

        .summary-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .summary-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
        }

        .summary-card:nth-child(1) { border-top: 6px solid #2ecc71; }
        .summary-card:nth-child(2) { border-top: 6px solid #e74c3c; }
        .summary-card:nth-child(3) { border-top: 6px solid #3498db; }

        .summary-icon {
            font-size: 40px;
            margin-bottom: 20px;
        }

        .summary-value {
            font-size: 36px;
            font-weight: 800;
            margin: 15px 0;
        }

        .summary-label {
            color: #7f8c8d;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .filter-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .filter-title {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-label {
            color: #7f8c8d;
            font-weight: 600;
            font-size: 14px;
        }

        .filter-select, .filter-input {
            padding: 12px 15px;
            border: 2px solid #e0e6ed;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .filter-select:focus, .filter-input:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .filter-btn {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
        }

        .filter-btn:hover {
            background: #27ae60;
            transform: translateY(-2px);
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            background: #34495e;
            color: white;
            padding: 18px 15px;
            text-align: center;
            font-weight: 600;
            font-size: 15px;
        }

        td {
            padding: 16px 15px;
            border-bottom: 1px solid #eee;
            text-align: center;
            vertical-align: middle;
        }

        tr:hover {
            background: #f9f9f9;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        tr:nth-child(even):hover {
            background: #f1f3f4;
        }

        .money-in {
            color: #2ecc71;
            font-weight: 700;
            background: rgba(46, 204, 113, 0.1);
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-block;
        }

        .money-out {
            color: #e74c3c;
            font-weight: 700;
            background: rgba(231, 76, 60, 0.1);
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-block;
        }

        .empty-row {
            text-align: center;
            padding: 40px !important;
        }

        .empty-icon {
            font-size: 48px;
            color: #bdc3c7;
            margin-bottom: 15px;
        }

        .empty-message {
            color: #7f8c8d;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            padding: 25px;
            color: #7f8c8d;
            border-top: 2px solid #e0e6ed;
            font-size: 16px;
        }

        .export-btn {
            background: #9b59b6;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            text-decoration: none;
        }

        .export-btn:hover {
            background: #8e44ad;
            transform: translateY(-2px);
        }

        .total-row {
            background: #f8f9fa !important;
            font-weight: bold;
            border-top: 2px solid #34495e;
        }

        .total-row td {
            font-size: 16px;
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
            
            .table-container {
                margin: 0 -15px;
                border-radius: 0;
            }
            
            .summary-value {
                font-size: 28px;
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
                    <h1><i class="fas fa-file-invoice-dollar"></i> Laporan Keuangan</h1>
                    <p class="date"><?php echo $today; ?> | Pemilik Lapangan</p>
                </div>
                <div class="nav-buttons">
                    <a href="dashboard.php" class="nav-btn back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="#" onclick="window.print()" class="nav-btn">
                        <i class="fas fa-print"></i> Cetak
                    </a>
                </div>
            </div>
            <p style="font-size: 18px; opacity: 0.9;">Laporan lengkap pemasukan dan pengeluaran lapangan futsal</p>
        </header>

        <!-- RINGKASAN KEUANGAN -->
        <div class="summary-container">
            <div class="summary-card">
                <div class="summary-icon" style="color: #2ecc71;">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="summary-value" style="color: #2ecc71;">
                    Rp <?= number_format($totalPemasukan, 0, ',', '.') ?>
                </div>
                <div class="summary-label">Total Pemasukan</div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="color: #e74c3c;">
                    <i class="fas fa-money-bill"></i>
                </div>
                <div class="summary-value" style="color: #e74c3c;">
                    Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?>
                </div>
                <div class="summary-label">Total Pengeluaran</div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="color: #3498db;">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="summary-value" style="color: #3498db;">
                    Rp <?= number_format($saldo, 0, ',', '.') ?>
                </div>
                <div class="summary-label">Saldo Saat Ini</div>
            </div>
        </div>

        <!-- FILTER -->
        <div class="filter-section">
            <h2 class="filter-title"><i class="fas fa-filter"></i> Filter Laporan</h2>
            <form method="GET" action="">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label class="filter-label">Periode</label>
                        <select name="periode" class="filter-select" onchange="toggleDateRange(this.value)">
                            <option value="hari_ini">Hari Ini</option>
                            <option value="minggu_ini">Minggu Ini</option>
                            <option value="bulan_ini">Bulan Ini</option>
                            <option value="tahun_ini">Tahun Ini</option>
                            <option value="rentang">Rentang Tanggal</option>
                        </select>
                    </div>
                    
                    <div class="filter-group" id="dateRangeGroup" style="display: none;">
                        <label class="filter-label">Rentang Tanggal</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="date" name="tgl_mulai" class="filter-input" style="flex: 1;">
                            <span style="align-self: center;">s/d</span>
                            <input type="date" name="tgl_akhir" class="filter-input" style="flex: 1;">
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Jenis Transaksi</label>
                        <select name="jenis" class="filter-select">
                            <option value="">Semua</option>
                            <option value="pemasukan">Pemasukan Saja</option>
                            <option value="pengeluaran">Pengeluaran Saja</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Urut Berdasarkan</label>
                        <select name="order" class="filter-select">
                            <option value="tanggal_desc">Tanggal (Terbaru)</option>
                            <option value="tanggal_asc">Tanggal (Terlama)</option>
                            <option value="jumlah_desc">Jumlah (Terbesar)</option>
                            <option value="jumlah_asc">Jumlah (Terkecil)</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="filter-btn">
                    <i class="fas fa-search"></i> Terapkan Filter
                </button>
                
                <a href="laporan_keuangan.php" class="export-btn" style="margin-left: 15px;">
                    <i class="fas fa-redo"></i> Reset Filter
                </a>
            </form>
        </div>

        <!-- EXPORT BUTTONS -->
        <div style="margin-bottom: 20px; display: flex; gap: 15px;">
            <a href="export_keuangan.php?type=excel" class="export-btn" style="background: #27ae60;">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
            <a href="export_keuangan.php?type=pdf" class="export-btn" style="background: #e74c3c;">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
        </div>

        <!-- TABEL KEUANGAN -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="120">Tanggal</th>
                        <th width="180">Pemasukan</th>
                        <th width="180">Pengeluaran</th>
                        <th width="300">Keterangan</th>
                        <th width="150">Jenis</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totalPemasukanTabel = 0;
                    $totalPengeluaranTabel = 0;
                    
                    if (mysqli_num_rows($laporanKeuangan) > 0): 
                        while ($row = mysqli_fetch_assoc($laporanKeuangan)): 
                            $totalPemasukanTabel += $row['pemasukan'];
                            $totalPengeluaranTabel += $row['pengeluaran'];
                    ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            
                            <td>
                                <?php if ($row['pemasukan'] > 0): ?>
                                    <span class="money-in">
                                        + Rp <?= number_format($row['pemasukan'], 0, ',', '.') ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #95a5a6;">-</span>
                                <?php endif; ?>
                            </td>
                            
                            <td>
                                <?php if ($row['pengeluaran'] > 0): ?>
                                    <span class="money-out">
                                        - Rp <?= number_format($row['pengeluaran'], 0, ',', '.') ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #95a5a6;">-</span>
                                <?php endif; ?>
                            </td>
                            
                            <td style="text-align: left;">
                                <?= htmlspecialchars($row['keterangan']) ?>
                            </td>
                            
                            <td>
                                <?php if ($row['pemasukan'] > 0): ?>
                                    <span style="color: #2ecc71; font-weight: 600;">
                                        <i class="fas fa-arrow-down"></i> Pemasukan
                                    </span>
                                <?php else: ?>
                                    <span style="color: #e74c3c; font-weight: 600;">
                                        <i class="fas fa-arrow-up"></i> Pengeluaran
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    
                    <!-- TOTAL ROW -->
                    <tr class="total-row">
                        <td><strong>TOTAL</strong></td>
                        <td>
                            <strong style="color: #2ecc71;">
                                Rp <?= number_format($totalPemasukanTabel, 0, ',', '.') ?>
                            </strong>
                        </td>
                        <td>
                            <strong style="color: #e74c3c;">
                                Rp <?= number_format($totalPengeluaranTabel, 0, ',', '.') ?>
                            </strong>
                        </td>
                        <td colspan="2">
                            <strong>Saldo Bersih: 
                                <span style="color: #3498db;">
                                    Rp <?= number_format($totalPemasukanTabel - $totalPengeluaranTabel, 0, ',', '.') ?>
                                </span>
                            </strong>
                        </td>
                    </tr>
                    
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty-row">
                                <i class="fas fa-file-invoice-dollar empty-icon"></i>
                                <h3 class="empty-message">Belum Ada Data Keuangan</h3>
                                <p style="color: #95a5a6; margin-top: 10px;">
                                    Tidak ada transaksi keuangan yang tercatat
                                </p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <footer>
            <p>© <?php echo date('Y'); ?> - Sistem Manajemen Lapangan Futsal | Laporan Keuangan</p>
            <p style="margin-top: 10px; font-size: 14px; opacity: 0.8;">
                <i class="fas fa-info-circle"></i> 
                Total Pemasukan: Rp <?= number_format($totalPemasukan, 0, ',', '.') ?> | 
                Total Pengeluaran: Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?> | 
                Saldo: Rp <?= number_format($saldo, 0, ',', '.') ?>
            </p>
        </footer>
    </div>

    <script>
        // Toggle date range input
        function toggleDateRange(value) {
            const dateRangeGroup = document.getElementById('dateRangeGroup');
            if (value === 'rentang') {
                dateRangeGroup.style.display = 'block';
            } else {
                dateRangeGroup.style.display = 'none';
            }
        }

        // Set tanggal default untuk filter
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.querySelector('input[name="tgl_mulai"]').value = today;
            document.querySelector('input[name="tgl_akhir"]').value = today;
        });

        // Auto refresh setiap 5 menit
        setTimeout(function() {
            window.location.reload();
        }, 300000);
    </script>
</body>
</html>