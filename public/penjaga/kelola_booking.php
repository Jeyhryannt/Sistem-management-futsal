<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penjaga') {
    header("Location: ../login.php");
    exit;
}

require_once "../../app/models/Booking.php";

// Handle approve/reject
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['approve'])) {
        $id_booking = $_POST['id_booking'];
        if (Booking::updateStatus($id_booking, 'approved')) {
            $_SESSION['success'] = "Booking berhasil disetujui!";
        } else {
            $_SESSION['error'] = "Gagal menyetujui booking!";
        }
    } elseif (isset($_POST['reject'])) {
        $id_booking = $_POST['id_booking'];
        if (Booking::updateStatus($id_booking, 'rejected')) {
            $_SESSION['success'] = "Booking berhasil ditolak!";
        } else {
            $_SESSION['error'] = "Gagal menolak booking!";
        }
    }
    header("Location: kelola_booking.php");
    exit;
}

// Get semua booking
$allBookings = Booking::getAll();

// Filter
$statusFilter = $_GET['status'] ?? 'all';
$dateFilter = $_GET['date'] ?? '';

// Hitung statistik
$pendingCount = 0;
$approvedCount = 0;
$rejectedCount = 0;
$totalCount = 0;

$filteredBookings = [];
if ($allBookings) {
    mysqli_data_seek($allBookings, 0);
    while ($booking = mysqli_fetch_assoc($allBookings)) {
        $totalCount++;
        switch ($booking['status']) {
            case 'pending': $pendingCount++; break;
            case 'approved': $approvedCount++; break;
            case 'rejected': $rejectedCount++; break;
        }
        
        // Apply filter
        $statusMatch = ($statusFilter == 'all' || $booking['status'] == $statusFilter);
        $dateMatch = empty($dateFilter) || $booking['tanggal'] == $dateFilter;
        
        if ($statusMatch && $dateMatch) {
            $filteredBookings[] = $booking;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Booking</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #d2d2d2ff 0%, #ffffffff 100%);
            color: #333;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 25px;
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
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border-left: 4px solid;
            transition: transform 0.3s;
        }

        .stat-item:hover {
            transform: translateY(-3px);
        }

        .stat-item.total { border-color: #3498db; }
        .stat-item.pending { border-color: #f39c12; }
        .stat-item.approved { border-color: #2ecc71; }
        .stat-item.rejected { border-color: #e74c3c; }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            margin: 5px 0;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
            font-weight: 500;
        }

        /* FILTER */
        .filter-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-label {
            font-size: 14px;
            color: #2c3e50;
            font-weight: 600;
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
            padding: 12px 24px;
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
            padding: 12px 24px;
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
            padding: 18px;
            text-align: left;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 8px 16px;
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

        /* ACTION BUTTONS */
        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-approve {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }

        .btn-approve:hover {
            background: #27ae60;
            transform: translateY(-2px);
        }

        .btn-reject {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }

        .btn-reject:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .btn-detail {
            background: #3498db;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }

        .btn-detail:hover {
            background: #2980b9;
            transform: translateY(-2px);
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

        /* NOTIFICATION */
        .notification {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: fadeIn 0.5s;
        }

        .notification.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .notification.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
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
            
            .action-buttons {
                flex-direction: column;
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
                    <h1><i class="fas fa-tasks"></i> Kelola Booking</h1>
                    <p>Kelola semua booking dari penyewa lapangan futsal</p>
                </div>
                <a href="dashboard.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </header>

        <!-- NOTIFIKASI -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="notification success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Sukses!</strong> <?= htmlspecialchars($_SESSION['success']) ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="notification error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Error!</strong> <?= htmlspecialchars($_SESSION['error']) ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- STATISTIK -->
        <div class="stats-summary">
            <div class="stat-item total">
                <div class="stat-value"><?= $totalCount ?></div>
                <div class="stat-label">Total Booking</div>
            </div>
            <div class="stat-item pending">
                <div class="stat-value"><?= $pendingCount ?></div>
                <div class="stat-label">Menunggu Persetujuan</div>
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
                    <label class="filter-label">Status Booking</label>
                    <select name="status">
                        <option value="all" <?= $statusFilter == 'all' ? 'selected' : '' ?>>Semua Status</option>
                        <option value="pending" <?= $statusFilter == 'pending' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="approved" <?= $statusFilter == 'approved' ? 'selected' : '' ?>>Disetujui</option>
                        <option value="rejected" <?= $statusFilter == 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label class="filter-label">Tanggal Booking</label>
                    <input type="date" name="date" value="<?= htmlspecialchars($dateFilter ?? '') ?>">
                </div>
                
                <div style="display: flex; gap: 10px; align-items: flex-end;">
                    <button type="submit" class="filter-btn">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="kelola_booking.php" class="reset-btn">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- TABEL BOOKING -->
        <div class="table-container">
            <?php if (!empty($filteredBookings)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Penyewa</th>
                            <th>No HP</th>
                            <th>Tanggal</th>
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
                                <td><?= htmlspecialchars($booking['nama_display'] ?? $booking['nama_penyewa'] ?? $booking['nama_user'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($booking['no_hp'] ?? '-') ?></td>
                                <td><?= !empty($booking['tanggal']) ? date('d/m/Y', strtotime($booking['tanggal'])) : '-' ?></td>
                                <td><?= (!empty($booking['jam_mulai']) && !empty($booking['jam_selesai'])) ? $booking['jam_mulai'] . ' - ' . $booking['jam_selesai'] : '-' ?></td>
                                <td>
                                    <?php if (!empty($booking['status'])): ?>
                                        <span class="status-badge status-<?= htmlspecialchars($booking['status']) ?>">
                                            <?= strtoupper($booking['status']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending">PENDING</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($booking['catatan'] ?? '-') ?></td>
                                <td><?= !empty($booking['created_at']) ? date('d/m/Y H:i', strtotime($booking['created_at'])) : '-' ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (($booking['status'] ?? '') == 'pending'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="id_booking" value="<?= $booking['id_booking'] ?>">
                                                <button type="submit" name="approve" class="btn-approve" 
                                                        onclick="return confirm('Setujui booking ini?')">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>
                                            </form>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="id_booking" value="<?= $booking['id_booking'] ?>">
                                                <button type="submit" name="reject" class="btn-reject"
                                                        onclick="return confirm('Tolak booking ini?')">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <a href="detail_booking.php?id=<?= $booking['id_booking'] ?>" class="btn-detail">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>Tidak Ada Data Booking</h3>
                    <p>
                        <?php if ($statusFilter != 'all' || !empty($dateFilter)): ?>
                            Tidak ditemukan booking dengan filter yang dipilih.
                        <?php else: ?>
                            Belum ada booking yang dibuat oleh penyewa.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto refresh jika ada pending booking
        <?php if ($pendingCount > 0): ?>
            setTimeout(() => {
                window.location.reload();
            }, 30000); // Refresh setiap 30 detik jika ada pending
        <?php endif; ?>

        // Auto hide notification
        document.addEventListener('DOMContentLoaded', function() {
            const notifications = document.querySelectorAll('.notification');
            notifications.forEach(notification => {
                setTimeout(() => {
                    notification.style.transition = 'opacity 0.5s';
                    notification.style.opacity = '0';
                    setTimeout(() => notification.remove(), 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>