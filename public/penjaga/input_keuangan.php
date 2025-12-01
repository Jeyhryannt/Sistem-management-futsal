<?php
session_start();
// Cek role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penjaga') {
    header("Location: ../login.php");
    exit;
}

// Clear notifikasi jika akses langsung ke form
if (!isset($_POST['input_keuangan'])) {
    unset($_SESSION['success']);
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Keuangan</title>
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
            max-width: 600px;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid #e1e5e9;
        }

        .card-header {
            background: #2c3e50;
            color: white;
            padding: 25px;
            text-align: center;
            border-bottom: 4px solid #3498db;
        }

        .card-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 600;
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

        input, textarea, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
            background: #fff;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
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
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .success-message {
            background: #d5f4e6;
            color: #27ae60;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid #2ecc71;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-message {
            background: #fadbd8;
            color: #e74c3c;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid #c0392b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-box {
            background: #e8f4fc;
            border-left: 5px solid #3498db;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .info-box h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .input-wrapper {
            position: relative;
        }

        .currency-symbol {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            font-weight: 600;
            z-index: 1;
        }

        .currency-input {
            padding-left: 40px !important;
        }

        .summary-box {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #bdc3c7;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e1e5e9;
        }

        .summary-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .summary-total {
            font-size: 18px;
            font-weight: 700;
            padding-top: 15px;
            border-top: 2px solid #ddd;
        }

        small {
            color: #7f8c8d;
            font-size: 13px;
            display: block;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .form-row.income-expense {
                grid-template-columns: 1fr;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .card-body {
                padding: 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1><i class="fas fa-money-bill-wave"></i> Input Data Keuangan</h1>
                <p>Catat semua pemasukan dan pengeluaran lapangan</p>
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
                    <h3><i class="fas fa-info-circle"></i> Petunjuk Pengisian</h3>
                    <p>Isi minimal satu kolom (pemasukan atau pengeluaran). Gunakan format angka tanpa titik (misal: 150000).</p>
                </div>
                
                <form action="../../app/controllers/PenjagaController.php" method="POST" id="formKeuangan">
                    <div class="form-group">
                        <label for="tanggal"><i class="fas fa-calendar"></i> Tanggal Transaksi</label>
                        <input type="date" id="tanggal" name="tanggal" required 
                               value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-row income-expense">
                        <div class="form-group">
                            <label for="pemasukan"><i class="fas fa-arrow-down" style="color: #27ae60;"></i> Pemasukan (Rp)</label>
                            <div class="input-wrapper">
                                <span class="currency-symbol">Rp</span>
                                <input type="number" id="pemasukan" name="pemasukan" 
                                       class="currency-input"
                                       min="0" step="1000" 
                                       placeholder="0" 
                                       oninput="formatCurrency(this)">
                            </div>
                            <small>Kosongkan jika tidak ada pemasukan</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="pengeluaran"><i class="fas fa-arrow-up" style="color: #e74c3c;"></i> Pengeluaran (Rp)</label>
                            <div class="input-wrapper">
                                <span class="currency-symbol">Rp</span>
                                <input type="number" id="pengeluaran" name="pengeluaran" 
                                       class="currency-input"
                                       min="0" step="1000" 
                                       placeholder="0" 
                                       oninput="formatCurrency(this)">
                            </div>
                            <small>Kosongkan jika tidak ada pengeluaran</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="keterangan"><i class="fas fa-sticky-note"></i> Keterangan</label>
                        <textarea id="keterangan" name="keterangan" 
                                  placeholder="Contoh: Pembayaran sewa customer ABC, Beli bola baru, Bayar listrik, dll." 
                                  rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-calculator"></i> Ringkasan</label>
                        <div class="summary-box">
                            <div class="summary-item">
                                <span>Pemasukan:</span>
                                <span id="pemasukan-display" style="color: #27ae60; font-weight: 600;">Rp 0</span>
                            </div>
                            <div class="summary-item">
                                <span>Pengeluaran:</span>
                                <span id="pengeluaran-display" style="color: #e74c3c; font-weight: 600;">Rp 0</span>
                            </div>
                            <div class="summary-item summary-total">
                                <span>Saldo:</span>
                                <span id="saldo-display">Rp 0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" name="input_keuangan" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Data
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
        // Format input currency
        function formatCurrency(input) {
            // Hapus semua karakter non-digit
            let value = input.value.replace(/[^\d]/g, '');
            
            // Format dengan titik sebagai pemisah ribuan
            if (value.length > 0) {
                value = parseInt(value).toLocaleString('id-ID');
            }
            
            input.value = value;
            updateDisplay();
        }
        
        // Update display summary
        function updateDisplay() {
            const pemasukanInput = document.getElementById('pemasukan');
            const pengeluaranInput = document.getElementById('pengeluaran');
            
            // Parse nilai dari input (hilangkan titik)
            const pemasukan = parseInt(pemasukanInput.value.replace(/\./g, '')) || 0;
            const pengeluaran = parseInt(pengeluaranInput.value.replace(/\./g, '')) || 0;
            const saldo = pemasukan - pengeluaran;
            
            // Update display
            document.getElementById('pemasukan-display').textContent = 'Rp ' + pemasukan.toLocaleString('id-ID');
            document.getElementById('pengeluaran-display').textContent = 'Rp ' + pengeluaran.toLocaleString('id-ID');
            
            const saldoElement = document.getElementById('saldo-display');
            saldoElement.textContent = 'Rp ' + Math.abs(saldo).toLocaleString('id-ID');
            
            // Warna saldo
            if (saldo > 0) {
                saldoElement.style.color = '#27ae60';
            } else if (saldo < 0) {
                saldoElement.style.color = '#e74c3c';
                saldoElement.textContent = '-Rp ' + Math.abs(saldo).toLocaleString('id-ID');
            } else {
                saldoElement.style.color = '#7f8c8d';
            }
        }
        
        // Validasi form
        document.getElementById('formKeuangan').addEventListener('submit', function(e) {
            const pemasukan = document.getElementById('pemasukan').value.replace(/\./g, '');
            const pengeluaran = document.getElementById('pengeluaran').value.replace(/\./g, '');
            
            // Jika kedua field kosong
            if (!pemasukan && !pengeluaran) {
                alert('⚠️ Harap isi minimal satu kolom (pemasukan atau pengeluaran)!');
                e.preventDefault();
                return false;
            }
            
            // Jika keterangan kosong
            const keterangan = document.getElementById('keterangan').value.trim();
            if (!keterangan) {
                if (!confirm('⚠️ Keterangan masih kosong. Lanjutkan tanpa keterangan?')) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Hapus format titik sebelum submit
            if (pemasukan) {
                document.getElementById('pemasukan').value = pemasukan;
            }
            if (pengeluaran) {
                document.getElementById('pengeluaran').value = pengeluaran;
            }
        });
        
        // Set max date to today
        document.getElementById('tanggal').max = new Date().toISOString().split('T')[0];
        
        // Initialize display
        updateDisplay();
        
        // Listen to input changes
        document.getElementById('pemasukan').addEventListener('input', updateDisplay);
        document.getElementById('pengeluaran').addEventListener('input', updateDisplay);
    </script>
</body>
</html>