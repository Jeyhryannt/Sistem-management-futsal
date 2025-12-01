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
    <title>Laporan Kerusakan - Pemilik</title>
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

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
            border-top: 6px solid #f39c12;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
            color: #f39c12;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            margin: 10px 0;
            color: #2c3e50;
        }

        .stat-label {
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
            text-align: left;
            font-weight: 600;
            font-size: 15px;
        }

        td {
            padding: 16px 15px;
            border-bottom: 1px solid #eee;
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

        .status-baru {
            background: #fff3cd;
            color: #856404;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }

        .status-diperbaiki {
            background: #d1ecf1;
            color: #0c5460;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }

        .status-selesai {
            background: #d4edda;
            color: #155724;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }

        .foto-kerusakan {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e0e6ed;
            transition: transform 0.3s;
        }

        .foto-kerusakan:hover {
            transform: scale(1.8);
            z-index: 100;
            position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .no-foto {
            color: #95a5a6;
            font-style: italic;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 6px;
            text-align: center;
        }

        .deskripsi-cell {
            max-width: 300px;
            word-wrap: break-word;
        }

        .action-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            margin-top: 50px;
            padding: 25px;
            color: #7f8c8d;
            border-top: 2px solid #e0e6ed;
            font-size: 16px;
        }

        .print-btn {
            background: #95a5a6;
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
        }

        .print-btn:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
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
            
            .stat-value {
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
                    <h1><i class="fas fa-exclamation-triangle"></i> Laporan Kerusakan</h1>
                    <p class="date"><?php echo $today; ?> | Pemilik Lapangan</p>
                </div>
                <div class="nav-buttons">
                    <a href="dashboard.php" class="nav-btn back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="#" onclick="window.print()" class="nav-btn">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </a>
                </div>
            </div>
            <p style="font-size: 18px; opacity: 0.9;">Monitor dan kelola semua laporan kerusakan lapangan futsal</p>
        </header>

        <!-- STATISTIK KERUSAKAN -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>
                <div class="stat-value"><?= $totalKerusakanSemua ?></div>
                <div class="stat-label">Total Laporan Kerusakan</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-value" id="baruCount">0</div>
                <div class="stat-label">Status: Baru</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-tools"></i></div>
                <div class="stat-value" id="diperbaikiCount">0</div>
                <div class="stat-label">Status: Diperbaiki</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value" id="selesaiCount">0</div>
                <div class="stat-label">Status: Selesai</div>
            </div>
        </div>

        <!-- FILTER -->
        <div class="filter-section">
            <h2 class="filter-title"><i class="fas fa-filter"></i> Filter Laporan</h2>
            <form method="GET" action="">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label class="filter-label">Status Kerusakan</label>
                        <select name="status" class="filter-select">
                            <option value="">Semua Status</option>
                            <option value="baru">Baru</option>
                            <option value="diperbaiki">Sedang Diperbaiki</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="filter-input">
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" class="filter-input">
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Penjaga</label>
                        <select name="penjaga" class="filter-select">
                            <option value="">Semua Penjaga</option>
                            <!-- Isi dengan data penjaga dari database -->
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="filter-btn">
                    <i class="fas fa-search"></i> Terapkan Filter
                </button>
            </form>
        </div>

        <!-- TABEL LAPORAN -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="120">Tanggal Lapor</th>
                        <th width="130">Foto Bukti</th>
                        <th width="300">Deskripsi Kerusakan</th>
                        <th width="120">Status</th>
                        <th width="150">Penjaga Pelapor</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $baruCount = 0;
                    $diperbaikiCount = 0;
                    $selesaiCount = 0;
                    
                    if (mysqli_num_rows($laporanKerusakan) > 0): 
                        while ($row = mysqli_fetch_assoc($laporanKerusakan)): 
                            // Hitung jumlah per status
                            if ($row['status'] == 'baru') $baruCount++;
                            elseif ($row['status'] == 'diperbaiki') $diperbaikiCount++;
                            elseif ($row['status'] == 'selesai') $selesaiCount++;
                    ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($row['tanggal_lapor'])) ?></td>
                            
                            <td>
                                <?php if ($row['foto'] != ""): ?>
                                    <img src="../assets/uploads/kerusakan/<?= $row['foto'] ?>" 
                                         class="foto-kerusakan" 
                                         alt="Foto Kerusakan"
                                         title="Klik untuk memperbesar">
                                <?php else: ?>
                                    <div class="no-foto">Tidak ada foto</div>
                                <?php endif; ?>
                            </td>

                            <td class="deskripsi-cell">
                                <?= htmlspecialchars($row['deskripsi']) ?>
                            </td>

                            <td>
                                <span class="status-<?= $row['status'] ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>

                            <td>
                                <strong><?= $row['nama'] ?></strong>
                            </td>

                            <td>
                                <a href="#" class="action-btn" title="Update Status">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px;">
                                <i class="fas fa-inbox" style="font-size: 48px; color: #bdc3c7; margin-bottom: 15px;"></i>
                                <h3 style="color: #7f8c8d; margin-bottom: 10px;">Tidak Ada Laporan Kerusakan</h3>
                                <p style="color: #95a5a6;">Belum ada laporan kerusakan yang tercatat</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <footer>
            <p>© <?php echo date('Y'); ?> - Sistem Manajemen Lapangan Futsal | Laporan Kerusakan</p>
            <p style="margin-top: 10px; font-size: 14px; opacity: 0.8;">
                <i class="fas fa-info-circle"></i> Total: <?= $totalKerusakanSemua ?> laporan | 
                Baru: <span id="baruCountText"><?= $baruCount ?></span> | 
                Diperbaiki: <span id="diperbaikiCountText"><?= $diperbaikiCount ?></span> | 
                Selesai: <span id="selesaiCountText"><?= $selesaiCount ?></span>
            </p>
        </footer>
    </div>

    <script>
        // Update counter pada statistik
        document.getElementById('baruCount').textContent = '<?= $baruCount ?>';
        document.getElementById('diperbaikiCount').textContent = '<?= $diperbaikiCount ?>';
        document.getElementById('selesaiCount').textContent = '<?= $selesaiCount ?>';

        // Fungsi untuk filter status
        function filterByStatus(status) {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const statusCell = row.querySelector('td:nth-child(4) span');
                if (status === 'all' || (statusCell && statusCell.textContent.toLowerCase() === status)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Auto refresh setiap 5 menit
        setTimeout(function() {
            window.location.reload();
        }, 300000);
    </script>
</body>
</html>