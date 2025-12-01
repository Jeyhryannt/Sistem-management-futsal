<?php
session_start();
// Cek role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyewa') {
    header("Location: ../login.php");
    exit;
}

// Load data booking user
require_once "../../app/models/Booking.php";
$userBookings = Booking::getByUser($_SESSION['id_user']);

// Handle filter jika ada
$statusFilter = $_GET['status'] ?? 'all';
$searchQuery = $_GET['search'] ?? '';

// Filter data
$filteredBookings = [];
$totalCount = 0;
$pendingCount = 0;
$approvedCount = 0;
$rejectedCount = 0;

if ($userBookings) {
    mysqli_data_seek($userBookings, 0);
    while ($booking = mysqli_fetch_assoc($userBookings)) {
        // Hitung statistik
        $totalCount++;
        switch ($booking['status']) {
            case 'pending': $pendingCount++; break;
            case 'approved': $approvedCount++; break;
            case 'rejected': $rejectedCount++; break;
        }
        
        // Apply filter
        $statusMatch = ($statusFilter == 'all' || $booking['status'] == $statusFilter);
        $searchMatch = empty($searchQuery) || 
                       stripos($booking['tanggal'], $searchQuery) !== false || 
                       stripos($booking['catatan'], $searchQuery) !== false;
        
        if ($statusMatch && $searchMatch) {
            $filteredBookings[] = $booking;
        }
    }
    
    // Reset pointer untuk tabel nanti
    $userBookings = Booking::getByUser($_SESSION['id_user']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking</title>
    <style>
        /* Gunakan style yang sama dengan dashboard penyewa */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f5f7fa;
            color: #333;
            min-height: 100vh;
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

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left h1 {
            font-size: 28px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-left p {
            color: rgba(255,255,255,0.8);
            font-size: 14px;
        }

        .back-btn {
            background: #3498db;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        /* STATISTIK */
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border-left: 4px solid;
        }

        .stat-item.total { border-color: #3498db; }
        .stat-item.pending { border-color: #f39c12; }
        .stat-item.approved { border-color: #2ecc71; }
        .stat-item.rejected { border-color: #e74c3c; }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            margin: 5px 0;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
        }

        /* FILTER */
        .filter-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-label {
            font-size: 14px;
            color: #7f8c8d;
            font-weight: 500;
        }

        .filter-container select, 
        .filter-container input {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            min-width: 200px;
        }

        .filter-container input:focus,
        .filter-container select:focus {
            border-color: #3498db;
            outline: none;
        }

        .filter-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .filter-btn:hover {
            background: #2980b9;
        }

        .reset-btn {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .reset-btn:hover {
            background: #7f8c8d;
        }

        /* TABEL */
        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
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
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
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

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #7f8c8d;
        }

        .empty-state i {
            font-size: 60px;
            margin-bottom: 20px;
            color: #bdc3c7;
            opacity: 0.6;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .page-btn {
            padding: 8px 15px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            color: #333;
        }

        .page-btn.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .page-btn:hover:not(.active) {
            background: #f5f5f5;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .filter-container {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-container select,
            .filter-container input {
                width: 100%;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .stats-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <header>
            <div class="header-content">
                <div class="header-left">
                    <h1><i class="fas fa-history"></i> Riwayat Booking</h1>
                    <p>Lihat semua riwayat booking lapangan futsal Anda</p>
                </div>
                <a href="dashboard.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </header>

        <!-- STATISTIK -->
        <div class="stats-summary">
            <div class="stat-item total">
                <div class="stat-value"><?= $totalCount ?></div>
                <div class="stat-label">Total Booking</div>
            </div>
            <div class="stat-item pending">
                <div class="stat-value"><?= $pendingCount ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-item approved">
                <div class="stat-value"><?= $approvedCount ?></div>
                <div class="stat-label">Disetujui</div>
            </div>
            <div class="stat-item rejected">
                <div class="stat-value"><?= $rejectedCount ?></div>
                <div class="stat-label">Ditolak</div>
            </div>
        </div>

        <!-- FILTER -->
        <div class="filter-container">
            <form method="GET" action="" style="display: flex; gap: 15px; flex-wrap: wrap; width: 100%;">
                <div class="filter-group">
                    <label class="filter-label">Status</label>
                    <select name="status">
                        <option value="all" <?= $statusFilter == 'all' ? 'selected' : '' ?>>Semua Status</option>
                        <option value="pending" <?= $statusFilter == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= $statusFilter == 'approved' ? 'selected' : '' ?>>Disetujui</option>
                        <option value="rejected" <?= $statusFilter == 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label class="filter-label">Cari (Tanggal/Catatan)</label>
                    <input type="text" name="search" placeholder="Ketik untuk mencari..." value="<?= htmlspecialchars($searchQuery) ?>">
                </div>
                
                <div style="display: flex; gap: 10px; align-items: flex-end;">
                    <button type="submit" class="filter-btn">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="riwayat_booking.php" class="reset-btn">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- TABEL RIWAYAT -->
        <div class="table-container">
            <?php if (!empty($filteredBookings)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal Booking</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Dibuat Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filteredBookings as $index => $booking): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($booking['tanggal']) ?></td>
                                <td><?= htmlspecialchars($booking['jam_mulai'] . ' - ' . $booking['jam_selesai']) ?></td>
                                <td>
                                    <span class="status-badge status-<?= $booking['status'] ?>">
                                        <?= strtoupper($booking['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($booking['catatan'] ?: '-') ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($booking['created_at'])) ?></td>
                                <td>
                                    <a href="detail_booking.php?id=<?= $booking['id_booking'] ?>" 
                                       class="back-btn" 
                                       style="padding: 5px 10px; font-size: 12px;">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <!-- PAGINATION (Sederhana) -->
                <?php if (count($filteredBookings) > 10): ?>
                    <div class="pagination">
                        <a href="#" class="page-btn active">1</a>
                        <a href="#" class="page-btn">2</a>
                        <a href="#" class="page-btn">3</a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>Tidak Ada Data Booking</h3>
                    <p>
                        <?php if ($statusFilter != 'all' || !empty($searchQuery)): ?>
                            Tidak ditemukan booking dengan filter yang dipilih.
                        <?php else: ?>
                            Anda belum memiliki riwayat booking.
                        <?php endif; ?>
                    </p>
                    <a href="form_booking.php" class="back-btn" style="margin-top: 20px; display: inline-block;">
                        <i class="fas fa-futbol"></i> Buat Booking Sekarang
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto refresh jika ada status pending
        <?php if ($pendingCount > 0): ?>
            setTimeout(() => {
                window.location.reload();
            }, 30000); // Refresh setiap 30 detik jika ada pending
        <?php endif; ?>
    </script>
</body>
</html>