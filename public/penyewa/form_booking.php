<?php
session_start();
// Cek role - HARUS PENYEWA
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyewa') {
    header("Location: ../login.php");
    exit;
}

// NOTIFIKASI
$successMsg = $_SESSION['success'] ?? '';
$errorMsg = $_SESSION['error'] ?? '';

// Clear session message
unset($_SESSION['success']);
unset($_SESSION['error']);

require_once "../../app/models/Booking.php";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_submit'])) {
    $id_user = $_SESSION['id_user'];
    $nama_penyewa = $_POST['nama'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';
    $jam_mulai = $_POST['jam_mulai'] ?? '';
    $jam_selesai = $_POST['jam_selesai'] ?? '';
    $catatan = $_POST['catatan'] ?? '';
    
    // Hitung jam selesai jika dari durasi
    if (empty($jam_selesai) && !empty($jam_mulai) && !empty($_POST['durasi'])) {
        $durasi = (int)$_POST['durasi'];
        $jam_selesai = date('H:i', strtotime($jam_mulai . ' + ' . $durasi . ' hours'));
    }
    
    // Validasi
    if (empty($nama_penyewa)) {
        $errors[] = "Nama penyewa harus diisi";
    }
    if (empty($tanggal)) {
        $errors[] = "Tanggal harus diisi";
    }
    if (empty($jam_mulai)) {
        $errors[] = "Jam mulai harus diisi";
    }
    if (empty($jam_selesai)) {
        $errors[] = "Jam selesai harus diisi";
    }
    
    if (!empty($jam_mulai) && !empty($jam_selesai)) {
        if ($jam_mulai >= $jam_selesai) {
            $errors[] = "Jam selesai harus setelah jam mulai";
        }
    }
    
    if (!empty($tanggal) && strtotime($tanggal) < strtotime(date('Y-m-d'))) {
        $errors[] = "Tanggal tidak boleh di masa lalu";
    }
    
    if (empty($errors)) {
        // Cek bentrok
        $cekBentrok = Booking::cekBentrok($tanggal, $jam_mulai, $jam_selesai);
        if (mysqli_num_rows($cekBentrok) > 0) {
            $errors[] = "Jadwal bentrok dengan booking lain";
        } else {
            // SIMPAN DENGAN NAMA DAN NO HP
            if (Booking::create($id_user, $tanggal, $jam_mulai, $jam_selesai, $catatan, $nama_penyewa, $no_hp)) {
                $_SESSION['success'] = "✅ Booking berhasil untuk $nama_penyewa! Status: PENDING.";
                header("Location: dashboard.php");
                exit;
            } else {
                $errors[] = "❌ Gagal membuat booking. Silakan coba lagi.";
            }
        }
    }
    
    // Simpan data untuk ditampilkan kembali
    $_POST['nama'] = $nama_penyewa;
    $_POST['no_hp'] = $no_hp;
    $_POST['tanggal'] = $tanggal;
    $_POST['jam_mulai'] = $jam_mulai;
    $_POST['catatan'] = $catatan;
    if (isset($_POST['durasi'])) {
        $_POST['durasi'] = $_POST['durasi'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Lapangan Futsal Online</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 900px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.1;
        }

        .card-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            position: relative;
        }

        .card-header p {
            color: #bdc3c7;
            font-size: 16px;
            position: relative;
        }

        .card-body {
            padding: 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 15px;
        }

        label i {
            margin-right: 8px;
            color: #3498db;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background: #f8f9fa;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.15);
            transform: translateY(-2px);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .time-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .duration-info {
            background: #e8f4fc;
            padding: 12px;
            border-radius: 8px;
            margin-top: 8px;
            font-size: 14px;
            color: #2c3e50;
            border-left: 4px solid #3498db;
        }

        .duration-info i {
            color: #3498db;
            margin-right: 8px;
        }

        .btn-group {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 16px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
            transform: translateY(-3px);
        }

        /* NOTIFICATION STYLES */
        .success-message {
            background: linear-gradient(135deg, #d5f4e6, #c8efdd);
            color: #155724;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 5px solid #2ecc71;
            animation: slideIn 0.5s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-message {
            background: linear-gradient(135deg, #fadbd8, #f8ccc8);
            color: #721c24;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 5px solid #e74c3c;
            animation: slideIn 0.5s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .info-box {
            background: linear-gradient(135deg, #fff9e6, #fff5d6);
            border-left: 5px solid #f39c12;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 10px;
        }

        .info-box h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .info-box h3 i {
            color: #f39c12;
            margin-right: 10px;
        }

        .price-info {
            background: linear-gradient(135deg, #e8f4fc, #d9ebf9);
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
        }

        .price-info h4 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .price-amount {
            font-size: 28px;
            font-weight: bold;
            color: #2ecc71;
        }

        @media (max-width: 768px) {
            .form-row, .time-group {
                grid-template-columns: 1fr;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .card-header h1 {
                font-size: 26px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1><i class="fas fa-futbol"></i> Booking Lapangan Futsal</h1>
                <p>Pesan lapangan futsal secara online - Cepat & Mudah</p>
            </div>
            
            <div class="card-body">
                <!-- NOTIFIKASI -->
                <?php if ($successMsg): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($successMsg) ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($errorMsg): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($errorMsg) ?>
                    </div>
                <?php endif; ?>
                
                <!-- ERROR VALIDASI -->
                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> 
                        <div>
                            <strong>Terjadi kesalahan:</strong>
                            <ul style="margin-top: 10px; margin-left: 20px;">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- INFO BOX -->
                <div class="info-box">
                    <h3><i class="fas fa-info-circle"></i> Informasi Penting</h3>
                    <p>Booking akan masuk status <strong>PENDING</strong> dan membutuhkan persetujuan dari penjaga lapangan. Anda akan mendapat notifikasi setelah booking disetujui.</p>
                </div>
                
                <!-- FORM BOOKING -->
                <form method="POST" action="" id="bookingForm">
                    <!-- NAMA & TANGGAL -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama"><i class="fas fa-user"></i> Nama Penyewa *</label>
                            <input type="text" id="nama" name="nama" required 
                                   value="<?= htmlspecialchars($_POST['nama'] ?? $_SESSION['nama'] ?? '') ?>" 
                                   placeholder="Masukkan nama penyewa">
                        </div>
                        
                        <div class="form-group">
                            <label for="no_hp"><i class="fas fa-phone"></i> Nomor HP (Opsional)</label>
                            <input type="tel" id="no_hp" name="no_hp" 
                                   value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>" 
                                   placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    
                    <!-- TANGGAL & DURASI -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal"><i class="fas fa-calendar"></i> Tanggal Booking *</label>
                            <input type="date" id="tanggal" name="tanggal" required 
                                   value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>" 
                                   min="<?= date('Y-m-d') ?>" 
                                   max="<?= date('Y-m-d', strtotime('+30 days')) ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="durasi"><i class="fas fa-clock"></i> Durasi (Jam) *</label>
                            <select id="durasi" name="durasi" required>
                                <option value="">Pilih durasi</option>
                                <?php 
                                $selected_durasi = $_POST['durasi'] ?? '';
                                $durations = [
                                    '1' => '1 Jam (Rp 100.000)',
                                    '2' => '2 Jam (Rp 180.000)',
                                    '3' => '3 Jam (Rp 250.000)',
                                    '4' => '4 Jam (Rp 300.000)'
                                ];
                                foreach ($durations as $value => $text):
                                ?>
                                <option value="<?= $value ?>" <?= $selected_durasi == $value ? 'selected' : '' ?>>
                                    <?= $text ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="duration-info">
                                <i class="fas fa-info-circle"></i> Harga sudah termasuk sewa lapangan dan bola
                            </div>
                        </div>
                    </div>
                    
                    <!-- JAM MULAI & JAM SELESAI -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="jam_mulai"><i class="fas fa-play-circle"></i> Jam Mulai *</label>
                            <select id="jam_mulai" name="jam_mulai" required>
                                <option value="">Pilih jam mulai</option>
                                <?php 
                                $selected_jam_mulai = $_POST['jam_mulai'] ?? '';
                                // Jam operasional: 08:00 - 22:00
                                for ($hour = 8; $hour <= 22; $hour++):
                                    for ($minute = 0; $minute < 60; $minute += 30):
                                        if ($hour == 22 && $minute > 0) break;
                                        $time = sprintf('%02d:%02d', $hour, $minute);
                                        $display = sprintf('%02d:%02d', $hour, $minute);
                                ?>
                                <option value="<?= $time ?>" <?= $selected_jam_mulai == $time ? 'selected' : '' ?>>
                                    <?= $display ?>
                                </option>
                                <?php endfor; endfor; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="jam_selesai"><i class="fas fa-stop-circle"></i> Jam Selesai *</label>
                            <input type="text" id="jam_selesai_display" readonly placeholder="Otomatis terisi" 
                                   value="<?= isset($_POST['jam_selesai']) ? htmlspecialchars($_POST['jam_selesai']) : '' ?>">
                            <input type="hidden" id="jam_selesai" name="jam_selesai" 
                                   value="<?= isset($_POST['jam_selesai']) ? htmlspecialchars($_POST['jam_selesai']) : '' ?>">
                        </div>
                    </div>
                    
                    <!-- HARGA & CATATAN -->
                    <div class="form-row">
                        <div class="form-group">
                            <div class="price-info">
                                <h4><i class="fas fa-tag"></i> Total Biaya</h4>
                                <div class="price-amount" id="totalHarga">Rp 0</div>
                                <small>Pembayaran di lokasi setelah booking disetujui</small>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="catatan"><i class="fas fa-sticky-note"></i> Catatan Tambahan</label>
                            <textarea id="catatan" name="catatan" 
                                      placeholder="Contoh: Untuk turnamen, butuh wasit, membawa bola sendiri, dll."><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
                        </div>
                    </div>
                    
                    <!-- TOMBOL -->
                    <div class="btn-group">
                        <button type="submit" name="booking_submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Kirim Booking
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Harga per jam
        const hargaPerJam = {
            '1': 100000,
            '2': 180000, 
            '3': 250000,
            '4': 300000
        };
        
        // Element references
        const jamMulai = document.getElementById('jam_mulai');
        const durasi = document.getElementById('durasi');
        const jamSelesaiDisplay = document.getElementById('jam_selesai_display');
        const jamSelesaiHidden = document.getElementById('jam_selesai');
        const totalHarga = document.getElementById('totalHarga');
        const tanggalInput = document.getElementById('tanggal');
        
        // Set tanggal minimum dan default
        const today = new Date().toISOString().split('T')[0];
        tanggalInput.min = today;
        
        // Hitung jam selesai dan harga
        function calculateBooking() {
            const jamMulaiVal = jamMulai.value;
            const durasiVal = durasi.value;
            
            if (jamMulaiVal && durasiVal) {
                // Hitung jam selesai
                const [hours, minutes] = jamMulaiVal.split(':').map(Number);
                const totalMinutes = hours * 60 + minutes + (parseInt(durasiVal) * 60);
                
                let endHours = Math.floor(totalMinutes / 60);
                let endMinutes = totalMinutes % 60;
                
                // Format ke 24 jam
                if (endHours >= 24) {
                    endHours -= 24;
                }
                
                const jamSelesaiVal = `${endHours.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;
                
                // Update display
                jamSelesaiDisplay.value = jamSelesaiVal;
                jamSelesaiHidden.value = jamSelesaiVal;
                
                // Update harga
                const harga = hargaPerJam[durasiVal] || 0;
                totalHarga.textContent = 'Rp ' + harga.toLocaleString('id-ID');
            } else {
                jamSelesaiDisplay.value = '';
                jamSelesaiHidden.value = '';
                totalHarga.textContent = 'Rp 0';
            }
        }
        
        // Event listeners
        jamMulai.addEventListener('change', calculateBooking);
        durasi.addEventListener('change', calculateBooking);
        
        // Hitung otomatis jika ada data yang sudah dipilih
        document.addEventListener('DOMContentLoaded', function() {
            if (jamMulai.value && durasi.value) {
                calculateBooking();
            }
        });
        
        // Validasi form sebelum submit
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const jamSelesaiVal = jamSelesaiHidden.value;
            const namaInput = document.getElementById('nama').value;
            const tanggalInput = document.getElementById('tanggal').value;
            
            if (!namaInput.trim()) {
                e.preventDefault();
                alert('⚠️ Nama penyewa harus diisi!');
                return false;
            }
            
            if (!tanggalInput) {
                e.preventDefault();
                alert('⚠️ Tanggal booking harus dipilih!');
                return false;
            }
            
            if (!jamSelesaiVal) {
                e.preventDefault();
                alert('⚠️ Silakan pilih jam mulai dan durasi terlebih dahulu!');
                return false;
            }
            
            // Konfirmasi booking
            const konfirmasi = confirm(
                `Konfirmasi Booking:\n\n` +
                `Nama: ${namaInput}\n` +
                `Tanggal: ${tanggalInput}\n` +
                `Jam: ${jamMulai.value} - ${jamSelesaiDisplay.value}\n` +
                `Durasi: ${durasi.value} Jam\n` +
                `Total: ${totalHarga.textContent}\n\n` +
                `Booking akan masuk status PENDING dan menunggu persetujuan penjaga.`
            );
            
            if (!konfirmasi) {
                e.preventDefault();
                return false;
            }
        });
        
        // Auto-hide notifikasi setelah 5 detik
        setTimeout(() => {
            const successMsg = document.querySelector('.success-message');
            const errorMsg = document.querySelector('.error-message');
            
            if (successMsg) {
                successMsg.style.opacity = '0';
                setTimeout(() => successMsg.remove(), 500);
            }
            
            if (errorMsg) {
                errorMsg.style.opacity = '0';
                setTimeout(() => errorMsg.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html>