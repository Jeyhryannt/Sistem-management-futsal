<?php
session_start();
// Cek role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penjaga') {
    header("Location: ../login.php");
    exit;
}

// Clear notifikasi jika akses langsung ke form
if (!isset($_POST['lapor_kerusakan'])) {
    unset($_SESSION['success']);
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Kerusakan</title>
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
            border-bottom: 4px solid #e74c3c;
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
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        input[type="file"] {
            padding: 8px;
            border: 2px dashed #bdc3c7;
            background: #f8f9fa;
            cursor: pointer;
        }

        input[type="file"]:hover {
            border-color: #e74c3c;
            background: #fff;
        }

        input[type="file"]::file-selector-button {
            background: #3498db;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
            transition: background 0.3s;
        }

        input[type="file"]::file-selector-button:hover {
            background: #2980b9;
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
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #c0392b, #e74c3c);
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
            background: #fff4e6;
            border-left: 5px solid #e67e22;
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

        .file-info {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 10px;
            font-size: 14px;
            color: #7f8c8d;
        }

        .file-info i {
            color: #3498db;
            margin-right: 8px;
        }

        .preview-container {
            margin-top: 10px;
            text-align: center;
        }

        .image-preview {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            border: 2px dashed #bdc3c7;
            padding: 10px;
            display: none;
        }

        .required {
            color: #e74c3c;
        }

        small {
            color: #7f8c8d;
            font-size: 13px;
            display: block;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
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
                <h1><i class="fas fa-exclamation-triangle"></i> Laporan Kerusakan</h1>
                <p>Laporkan kerusakan fasilitas lapangan futsal</p>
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
                    <p>Laporkan kerusakan segera untuk perbaikan cepat. Foto akan membantu tim perbaikan memahami masalah dengan lebih baik.</p>
                </div>
                
                <form action="../../app/controllers/PenjagaController.php" method="POST" enctype="multipart/form-data" id="formKerusakan">
                    <div class="form-group">
                        <label for="deskripsi">
                            <i class="fas fa-clipboard-list"></i> Deskripsi Kerusakan <span class="required">*</span>
                        </label>
                        <textarea id="deskripsi" name="deskripsi" required 
                                  placeholder="Jelaskan detail kerusakan, lokasi, dan tingkat keparahan..."></textarea>
                        <small>Contoh: "Gawang bagian kiri rusak, jaring sobek di bagian bawah"</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="foto">
                            <i class="fas fa-camera"></i> Foto Kerusakan <span class="required">*</span>
                        </label>
                        <input type="file" id="foto" name="foto" accept="image/*" required 
                               onchange="previewImage(this)">
                        <small>Unggah foto kerusakan (format: JPG, PNG, maksimal 5MB)</small>
                        
                        <div class="file-info">
                            <i class="fas fa-info-circle"></i> Pastikan foto jelas dan menunjukkan kerusakan dengan baik
                        </div>
                        
                        <div class="preview-container">
                            <img id="imagePreview" class="image-preview" alt="Preview gambar">
                        </div>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" name="lapor_kerusakan" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Kirim Laporan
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
        // Preview gambar sebelum upload
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
                preview.src = '';
            }
        }
        
        // Validasi ukuran file
        document.getElementById('formKerusakan').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('foto');
            const deskripsi = document.getElementById('deskripsi').value.trim();
            
            // Validasi deskripsi
            if (!deskripsi) {
                alert('⚠️ Harap isi deskripsi kerusakan!');
                e.preventDefault();
                return false;
            }
            
            // Validasi file
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                const maxSize = 5 * 1024 * 1024; // 5MB
                
                // Cek ukuran file
                if (file.size > maxSize) {
                    alert('⚠️ Ukuran file terlalu besar! Maksimal 5MB.');
                    e.preventDefault();
                    return false;
                }
                
                // Cek tipe file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('⚠️ Format file tidak didukung! Gunakan JPG, PNG, atau GIF.');
                    e.preventDefault();
                    return false;
                }
            } else {
                alert('⚠️ Harap pilih foto kerusakan!');
                e.preventDefault();
                return false;
            }
        });
        
        // Validasi real-time untuk deskripsi
        document.getElementById('deskripsi').addEventListener('input', function() {
            const charCount = this.value.length;
            if (charCount < 10) {
                this.style.borderColor = '#e74c3c';
            } else {
                this.style.borderColor = '#e1e5e9';
            }
        });
    </script>
</body>
</html>