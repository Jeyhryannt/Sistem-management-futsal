<?php
// ============================================
// PENJAGA CONTROLLER - FIXED VERSION
// ============================================

// IMPORTANT: Start session di controller karena session dari form mungkin belum started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/Keuangan.php';
require_once __DIR__ . '/../models/Kerusakan.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../../config/database.php';

// ==================== INPUT KEUANGAN ====================
if (isset($_POST['input_keuangan'])) {
    
    $id_user     = $_SESSION['id_user'] ?? 0;
    $tanggal     = $_POST['tanggal'] ?? '';
    $pemasukan   = $_POST['pemasukan'] ?? 0;
    $pengeluaran = $_POST['pengeluaran'] ?? 0;
    $keterangan  = $_POST['keterangan'] ?? '';

    $result = Keuangan::create($id_user, $tanggal, $pemasukan, $pengeluaran, $keterangan);

    if ($result) {
        $_SESSION['success'] = "✅ Data keuangan berhasil ditambahkan.";
    } else {
        $_SESSION['error'] = "❌ Gagal menambahkan data keuangan.";
    }

    header("Location: ../../public/penjaga/dashboard.php");
    exit;
}

// ==================== INPUT KERUSAKAN ====================
if (isset($_POST['lapor_kerusakan'])) {
    
    $id_user   = $_SESSION['id_user'] ?? 0;
    $deskripsi = $_POST['deskripsi'] ?? '';

    // Upload foto
    $fotoName = $_FILES['foto']['name'] ?? '';
    $tmp = $_FILES['foto']['tmp_name'] ?? '';
    
    $dir = "../../public/assets/uploads/kerusakan/";
    
    // Buat folder jika belum ada
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    
    $fotoBaru = time() . "_" . $fotoName;
    move_uploaded_file($tmp, $dir . $fotoBaru);

    $result = Kerusakan::create($id_user, $deskripsi, $fotoBaru);

    if ($result) {
        $_SESSION['success'] = "✅ Laporan kerusakan berhasil ditambahkan.";
    } else {
        $_SESSION['error'] = "❌ Gagal menambahkan laporan.";
    }

    header("Location: ../../public/penjaga/dashboard.php");
    exit;
}

// ==================== INPUT PENYEWAAN MANUAL ====================
if (isset($_POST['input_penyewaan'])) {
    
    require_once __DIR__ . '/../../config/database.php';
    
    global $conn;
    
    $nama_penyewa = $_POST['nama_penyewa'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';
    $jam_mulai = $_POST['jam_mulai'] ?? '';
    $jam_selesai = $_POST['jam_selesai'] ?? '';
    $catatan = $_POST['catatan'] ?? '';
    
    // Validasi data
    if (empty($nama_penyewa) || empty($tanggal) || empty($jam_mulai) || empty($jam_selesai)) {
        $_SESSION['error'] = "❌ Data tidak lengkap!";
        header("Location: ../../public/penjaga/input_penyewaan.php");
        exit;
    }
    
    // Cek jadwal bentrok langsung di database
    $cek_query = "SELECT * FROM booking 
                  WHERE tanggal = '$tanggal' 
                  AND status != 'rejected' 
                  AND (
                    (jam_mulai <= '$jam_selesai' AND jam_selesai > '$jam_mulai') OR
                    (jam_mulai < '$jam_selesai' AND jam_selesai >= '$jam_mulai') OR
                    (jam_mulai >= '$jam_mulai' AND jam_selesai <= '$jam_selesai')
                  )";
    
    $cek_result = mysqli_query($conn, $cek_query);
    
    if (mysqli_num_rows($cek_result) > 0) {
        $_SESSION['error'] = "❌ Jadwal $jam_mulai - $jam_selesai sudah ditempati!";
        header("Location: ../../public/penjaga/input_penyewaan.php");
        exit;
    }
    
    // SOLUSI 1: Gunakan user khusus untuk walk-in customer
    // Cari user khusus untuk walk-in
    $check_walkin = "SELECT id_user FROM users WHERE username = 'walkin_customer' LIMIT 1";
    $result_walkin = mysqli_query($conn, $check_walkin);
    
    if (mysqli_num_rows($result_walkin) > 0) {
        $walkin = mysqli_fetch_assoc($result_walkin);
        $id_user_walkin = $walkin['id_user'];
    } else {
        // Buat user walk-in hanya sekali
        $nama_walkin = 'Customer Walk-In';
        $username_walkin = 'walkin_customer';
        $password_walkin = password_hash('walkin123', PASSWORD_DEFAULT);
        
        $create_walkin = "INSERT INTO users (nama, username, password, role) 
                          VALUES ('$nama_walkin', '$username_walkin', '$password_walkin', 'penyewa')";
        
        if (mysqli_query($conn, $create_walkin)) {
            $id_user_walkin = mysqli_insert_id($conn);
        } else {
            // SOLUSI 2: Gunakan ID user dari penjaga yang sedang login
            $id_user_walkin = $_SESSION['id_user'] ?? 1;
        }
    }
    
    // Simpan booking
    $sql_booking = "INSERT INTO booking 
                    (id_user, nama_penyewa, no_hp, tanggal, jam_mulai, jam_selesai, catatan, status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'approved', NOW())";
    
    $stmt = mysqli_prepare($conn, $sql_booking);
    mysqli_stmt_bind_param($stmt, "issssss", 
        $id_user_walkin, 
        $nama_penyewa, 
        $no_hp, 
        $tanggal, 
        $jam_mulai, 
        $jam_selesai, 
        $catatan
    );
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "✅ Penyewaan berhasil untuk $nama_penyewa ($jam_mulai - $jam_selesai)";
    } else {
        $_SESSION['error'] = "❌ Gagal menyimpan booking: " . mysqli_error($conn);
    }
    
    header("Location: ../../public/penjaga/dashboard.php");
    exit;
}

// ==================== DASHBOARD DATA ====================
// Kode ini untuk load data dashboard
require_once __DIR__ . '/../models/PenjagaModel.php';

$pemasukan_hari_ini = PenjagaModel::pemasukanHariIni();
$pengeluaran_hari_ini = PenjagaModel::pengeluaranHariIni();
$booking_hari_ini = PenjagaModel::bookingHariIni();
$kerusakan_baru = PenjagaModel::kerusakanBaru();
$keuangan_terbaru = PenjagaModel::keuanganTerbaru();
$booking_hari_ini_detail = PenjagaModel::bookingHariIniDetail();
?>