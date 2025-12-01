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
    <title>Laporan Booking - Pemilik</title>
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .summary-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
            border-top: 6px solid;
        }

        .summary-card:nth-child(1) { border-color: #3498db; }
        .summary-card:nth-child(2) { border-color: #2ecc71; }
        .summary-card:nth-child(3) { border-color: #f39c12; }
        .summary-card:nth-child(4) { border-color: #e74c3c; }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
        }

        .summary-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .summary-value {
            font-size: 32px;
            font-weight: 800;
            margin: 10px 0;
            color: #2c3e50;
        }

        .summary-label {
            color: #7f8c8d;
            font-size: 16px;
            font-weight: 600;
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
            min-width: 1000px;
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

        .status-pending {
            background: #fff3cd;
            color: #856404;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }

        .status-approved {
            background: #d1ecf1;
            color: #0c5460;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }

        .status-done {
            background: #d4edda;
            color: #155724;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }

        .status-cancel {
            background: #f8d7da;
            color: #721c24;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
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

        .jam-cell {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 600;
            color: #2c3e50;
            display: inline-block;
        }

        .catatan-cell {
            max-width: 200px;
            text-align: left;
            word-wrap: break-word;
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
                    <h1><i class="fas fa-calendar-alt"></i> Laporan Booking</h1>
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
            <p style="font-size: 18px; opacity: 0.9;">Laporan lengkap booking lapangan futsal</p>
        </header>

        <!-- RINGKASAN BOOKING -->
        <div class="summary-container">
            <div class="summary-card">
                <div class="summary-icon" style="color: #3498db;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="summary-value"><?= $totalBookingKeseluruhan ?></div>
                <div class="summary-label">Total Booking</div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="color: #2ecc71;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="summary-value" id="approvedCount">0</div>
                <div class="summary-label">Disetujui</div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="color: #f39c12;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="summary-value" id="pendingCount">0</div>
                <div class="summary-label">Menunggu</div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="color: #e74c3c;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="summary-value" id="cancelCount">0</div>
                <div class="summary-label">Dibatalkan</div>
            </div>
        </div>

        <!-- FILTER -->
        <div class="filter-section">
            <h2 class="filter-title"><i class="fas fa-filter"></i> Filter Laporan</h2>
            <form method="GET" action="">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label class="filter-label">Status Booking</label>
                        <select name="status" class="filter-select">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Disetujui</option>
                            <option value="done">Selesai</option>
                            <option value="cancel">Dibatalkan</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Tanggal Booking</label>
                        <input type="date" name="tanggal" class="filter-input">
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Nama Penyewa</label>
                        <input type="text" name="nama" class="filter-input" placeholder="Cari nama...">
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Urut Berdasarkan</label>
                        <select name="order" class="filter-select">
                            <option value="tanggal_desc">Tanggal (Terbaru)</option>
                            <option value="tanggal_asc">Tanggal (Terlama)</option>
                            <option value="jam_desc">Jam (Terlama)</option>
                            <option value="jam_asc">Jam (Terbaru)</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="filter-btn">
                    <i class="fas fa-search"></i> Terapkan Filter
                </button>
                
                <a href="laporan_booking.php" class="export-btn" style="margin-left: 15px;">
                    <i class="fas fa-redo"></i> Reset Filter
                </a>
            </form>
        </div>

        <!-- EXPORT BUTTONS -->
        <div style="margin-bottom: 20px; display: flex; gap: 15px;">
            <a href="export_booking.php?type=excel" class="export-btn" style="background: #27ae60;">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
            <a href="export_booking.php?type=pdf" class="export-btn" style="background: #e74c3c;">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
        </div>

        <!-- TABEL BOOKING -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="120">Tanggal</th>
                        <th width="150">Jam</th>
                        <th width="200">Penyewa</th>
                        <th width="120">Status</th>
                        <th width="250">Catatan</th>
                        <th width="150">Dibuat Pada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $approvedCount = 0;
                    $pendingCount = 0;
                    $cancelCount = 0;
                    $doneCount = 0;
                    
                    if (mysqli_num_rows($laporanBooking) > 0): 
                        while ($row = mysqli_fetch_assoc($laporanBooking)): 
                            // Hitung jumlah per status
                            switch ($row['status']) {
                                case 'approved': $approvedCount++; break;
                                case 'pending': $pendingCount++; break;
                                case 'cancel': $cancelCount++; break;
                                case 'done': $doneCount++; break;
                            }
                    ?>
                        <tr>
                            <td>
                                <strong><?= date('d M Y', strtotime($row['tanggal'])) ?></strong>
                            </td>
                            
                            <td>
                                <span class="jam-cell">
                                    <?= $row['jam_mulai'] . " - " . $row['jam_selesai'] ?>
                                </span>
                            </td>
                            
                            <td>
                                <strong><?= $row['nama'] ?></strong>
                            </td>
                            
                            <td>
                                <span class="status-<?= $row['status'] ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            
                            <td class="catatan-cell">
                                <?= $row['catatan'] ? htmlspecialchars($row['catatan']) : '-' ?>
                            </td>
                            
                            <td>
                                <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-row">
                                <i class="fas fa-calendar-times empty-icon"></i>
                                <h3 class="empty-message">Tidak Ada Data Booking</h3>
                                <p style="color: #95a5a6; margin-top: 10px;">
                                    Belum ada booking yang tercatat dalam sistem
                                </p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <footer>
            <p>© <?php echo date('Y'); ?> - Sistem Manajemen Lapangan Futsal | Laporan Booking</p>
            <p style="margin-top: 10px; font-size: 14px; opacity: 0.8;">
                <i class="fas fa-info-circle"></i> 
                Total Booking: <?= $totalBookingKeseluruhan ?> | 
                Disetujui: <span id="approvedCountText"><?= $approvedCount ?></span> | 
                Pending: <span id="pendingCountText"><?= $pendingCount ?></span> | 
                Dibatalkan: <span id="cancelCountText"><?= $cancelCount ?></span> | 
                Selesai: <span id="doneCountText"><?= $doneCount ?></span>
            </p>
        </footer>
    </div>

    <script>
        // Update counter pada statistik
        document.getElementById('approvedCount').textContent = '<?= $approvedCount ?>';
        document.getElementById('pendingCount').textContent = '<?= $pendingCount ?>';
        document.getElementById('cancelCount').textContent = '<?= $cancelCount ?>';

        // Filter berdasarkan status
        function filterByStatus(status) {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                if (row.classList.contains('empty-row')) return;
                
                const statusCell = row.querySelector('td:nth-child(4) span');
                if (status === 'all' || (statusCell && statusCell.textContent.toLowerCase() === status)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Set tanggal default untuk filter
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.querySelector('input[name="tanggal"]').value = today;
        });

        // Auto refresh setiap 5 menit
        setTimeout(function() {
            window.location.reload();
        }, 300000);
    </script>
</body>
</html>