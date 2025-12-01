<?php
session_start();
// Cek role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penjaga') {
    header("Location: ../login.php");
    exit;
}

// Clear notifikasi jika akses langsung ke form
if (!isset($_POST['input_penyewaan'])) {
    unset($_SESSION['success']);
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Penyewaan Manual</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #d2d2d2ff 0%, #ffffffff 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .card-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .card-header p {
            color: #bdc3c7;
            font-size: 16px;
        }

        .card-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 15px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9, #3498db);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        .success-message {
            background: #d5f4e6;
            color: #27ae60;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid #2ecc71;
        }

        .error-message {
            background: #fadbd8;
            color: #e74c3c;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid #c0392b;
        }

        .info-box {
            background: #e8f4fc;
            border-left: 5px solid #3498db;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        .info-box h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .btn-group {
                flex-direction: column;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1><i class="fas fa-clipboard-list"></i> Input Penyewaan Manual</h1>
                <p>Untuk customer yang datang langsung ke lapangan</p>
            </div>
            
            <div class="card-body">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> <?= $_SESSION['success']; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error']; ?>
                    </div>
                <?php endif; ?>
                
                <div class="info-box">
                    <h3><i class="fas fa-info-circle"></i> Informasi Penting</h3>
                    <p>Sistem akan otomatis cek ketersediaan jadwal. Jika jam sudah terisi, penyewaan tidak dapat diproses.</p>
                </div>
                
                <form action="../../app/controllers/PenjagaController.php" method="POST" id="formPenyewaan">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama_penyewa"><i class="fas fa-user"></i> Nama Penyewa</label>
                            <input type="text" id="nama_penyewa" name="nama_penyewa" required 
                                   placeholder="Masukkan nama penyewa">
                        </div>
                        
                        <div class="form-group">
                            <label for="no_hp"><i class="fas fa-phone"></i> Nomor HP</label>
                            <input type="tel" id="no_hp" name="no_hp" 
                                   placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal"><i class="fas fa-calendar"></i> Tanggal Penyewaan</label>
                            <input type="date" id="tanggal" name="tanggal" required 
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="durasi"><i class="fas fa-clock"></i> Durasi (jam)</label>
                            <select id="durasi" name="durasi" required>
                                <option value="">Pilih durasi</option>
                                <option value="1">1 Jam</option>
                                <option value="2">2 Jam</option>
                                <option value="3">3 Jam</option>
                                <option value="4">4 Jam</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="jam_mulai"><i class="fas fa-play-circle"></i> Jam Mulai</label>
                            <select id="jam_mulai" name="jam_mulai" required>
                                <option value="">Pilih jam mulai</option>
                                <?php for ($i = 8; $i <= 22; $i++): ?>
                                    <option value="<?php echo sprintf('%02d:00', $i); ?>">
                                        <?php echo sprintf('%02d:00', $i); ?>
                                    </option>
                                    <?php if ($i < 22): ?>
                                        <option value="<?php echo sprintf('%02d:30', $i); ?>">
                                            <?php echo sprintf('%02d:30', $i); ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="jam_selesai"><i class="fas fa-stop-circle"></i> Jam Selesai</label>
                            <input type="text" id="jam_selesai_display" readonly placeholder="Otomatis terisi">
                            <!-- HIDDEN FIELD UNTUK SUBMIT -->
                            <input type="hidden" id="jam_selesai" name="jam_selesai">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="catatan"><i class="fas fa-sticky-note"></i> Catatan (Opsional)</label>
                        <textarea id="catatan" name="catatan" 
                                  placeholder="Contoh: Booking untuk turnamen, butuh wasit, dll."></textarea>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" name="input_penyewaan" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Penyewaan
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
        // Otomatis hitung jam selesai berdasarkan jam mulai dan durasi
        document.getElementById('jam_mulai').addEventListener('change', calculateEndTime);
        document.getElementById('durasi').addEventListener('change', calculateEndTime);
        
        function calculateEndTime() {
            const jamMulai = document.getElementById('jam_mulai').value;
            const durasi = document.getElementById('durasi').value;
            
            if (jamMulai && durasi) {
                const [hours, minutes] = jamMulai.split(':').map(Number);
                const totalMinutes = hours * 60 + minutes + (parseInt(durasi) * 60);
                
                let endHours = Math.floor(totalMinutes / 60);
                let endMinutes = totalMinutes % 60;
                
                // Format ke 24 jam
                if (endHours >= 24) {
                    endHours -= 24;
                }
                
                const jamSelesai = `${endHours.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;
                
                // Set display field dan hidden field
                document.getElementById('jam_selesai_display').value = jamSelesai;
                document.getElementById('jam_selesai').value = jamSelesai;
            } else {
                document.getElementById('jam_selesai_display').value = '';
                document.getElementById('jam_selesai').value = '';
            }
        }
        
        // Set tanggal minimum ke hari ini
        document.getElementById('tanggal').min = new Date().toISOString().split('T')[0];
        
        // Validasi sederhana - HAPUS preventDefault untuk testing
        document.getElementById('formPenyewaan').addEventListener('submit', function(e) {
            const jamSelesai = document.getElementById('jam_selesai').value;
            if (!jamSelesai) {
                alert('⚠️ Silakan pilih jam mulai dan durasi terlebih dahulu!');
                // JANGAN preventDefault supaya bisa test submit
                // e.preventDefault();
                // return false;
            }
        });
    </script>
</body>
</html>