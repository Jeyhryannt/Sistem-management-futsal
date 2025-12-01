<?php
require_once __DIR__ . '/../../config/database.php';

class Booking
{
    // ================ METHOD UNTUK PENYEWA ================
    
    // Tambah booking baru DENGAN NAMA PENYEWA & NO HP
    public static function create($id_user, $tanggal, $jam_mulai, $jam_selesai, $catatan, $nama_penyewa = null, $no_hp = null)
    {
        global $conn;
        
        // Jika ada nama_penyewa, gunakan parameter baru
        if ($nama_penyewa !== null) {
            $query = "INSERT INTO booking (id_user, nama_penyewa, no_hp, tanggal, jam_mulai, jam_selesai, catatan, status, created_at) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
            
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "issssss", 
                $id_user, 
                $nama_penyewa, 
                $no_hp, 
                $tanggal, 
                $jam_mulai, 
                $jam_selesai, 
                $catatan
            );
        } else {
            // Versi lama untuk kompatibilitas
            $query = "INSERT INTO booking (id_user, tanggal, jam_mulai, jam_selesai, catatan, status, created_at) 
                      VALUES (?, ?, ?, ?, ?, 'pending', NOW())";
            
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "issss", 
                $id_user, 
                $tanggal, 
                $jam_mulai, 
                $jam_selesai, 
                $catatan
            );
        }
        
        return mysqli_stmt_execute($stmt);
    }
    
    // Cek apakah jadwal bentrok
    public static function cekBentrok($tanggal, $jam_mulai, $jam_selesai)
    {
        global $conn;
        
        $query = "SELECT * FROM booking 
                  WHERE tanggal = ?
                  AND status != 'rejected' 
                  AND (
                        jam_mulai < ? 
                        AND jam_selesai > ?
                      )";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $tanggal, $jam_selesai, $jam_mulai);
        mysqli_stmt_execute($stmt);
        
        return mysqli_stmt_get_result($stmt);
    }
    
    // Ambil booking berdasarkan user (UNTUK PENYEWA)
    public static function getByUser($id_user)
    {
        global $conn;
        
        // Prioritaskan nama_penyewa, jika kosong ambil dari users
        $query = "SELECT b.*, 
                  COALESCE(b.nama_penyewa, u.nama) as nama_display,
                  u.nama as nama_user
                  FROM booking b
                  LEFT JOIN users u ON b.id_user = u.id_user
                  WHERE (b.id_user = ? OR u.id_user = ?)
                  ORDER BY b.created_at DESC";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_user);
        mysqli_stmt_execute($stmt);
        
        return mysqli_stmt_get_result($stmt);
    }
    
    // ================ METHOD UNTUK PENJAGA/ADMIN ================
    
    // Get semua booking untuk admin
    public static function getAll()
    {
        global $conn;
        
        $query = "SELECT b.*, 
                  COALESCE(b.nama_penyewa, u.nama) as nama_display,
                  u.nama as nama_user
                  FROM booking b
                  LEFT JOIN users u ON b.id_user = u.id_user
                  ORDER BY b.created_at DESC";
        
        return mysqli_query($conn, $query);
    }
    
    // Get booking by ID
    public static function getById($id_booking)
    {
        global $conn;
        
        $query = "SELECT b.*, 
                  COALESCE(b.nama_penyewa, u.nama) as nama_display,
                  u.nama as nama_user, 
                  u.no_hp as user_no_hp
                  FROM booking b
                  LEFT JOIN users u ON b.id_user = u.id_user
                  WHERE b.id_booking = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id_booking);
        mysqli_stmt_execute($stmt);
        
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }
    
    // Update status booking
    public static function updateStatus($id_booking, $status)
    {
        global $conn;
        
        $query = "UPDATE booking SET status = ? WHERE id_booking = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $status, $id_booking);
        
        try {
            return mysqli_stmt_execute($stmt);
        } catch (mysqli_sql_exception $e) {
            // Jika error karena kolom status terlalu pendek
            error_log("Status error: " . $e->getMessage());
            
            // Coba dengan status pendek
            $short_status = substr($status, 0, 7); // 'approved' -> 'approve', 'rejected' -> 'reject'
            mysqli_stmt_bind_param($stmt, "si", $short_status, $id_booking);
            return mysqli_stmt_execute($stmt);
        }
    }
    
    // Get booking hari ini untuk admin
    public static function getTodayBookings()
    {
        global $conn;
        
        $today = date('Y-m-d');
        $query = "SELECT b.*, 
                  COALESCE(b.nama_penyewa, u.nama) as nama_display
                  FROM booking b
                  LEFT JOIN users u ON b.id_user = u.id_user
                  WHERE b.tanggal = ?
                  ORDER BY b.jam_mulai ASC";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $today);
        mysqli_stmt_execute($stmt);
        
        return mysqli_stmt_get_result($stmt);
    }
    
    // ================ METHOD TAMBAHAN ================
    
    // Get booking berdasarkan status
    public static function getByStatus($status)
    {
        global $conn;
        
        $query = "SELECT b.*, 
                  COALESCE(b.nama_penyewa, u.nama) as nama_display
                  FROM booking b
                  LEFT JOIN users u ON b.id_user = u.id_user
                  WHERE b.status = ?
                  ORDER BY b.tanggal ASC";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $status);
        mysqli_stmt_execute($stmt);
        
        return mysqli_stmt_get_result($stmt);
    }
    
    // Hitung total booking per status
    public static function countByStatus($status)
    {
        global $conn;
        
        $query = "SELECT COUNT(*) as total FROM booking WHERE status = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $status);
        mysqli_stmt_execute($stmt);
        
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }
    
    // ================ METHOD UNTUK PENYEWAAN MANUAL ================
    
    // Buat booking untuk penyewaan manual (walk-in customer) - FIXED VERSION
    public static function createManual($nama_penyewa, $no_hp, $tanggal, $jam_mulai, $jam_selesai, $catatan, $id_penjaga = null)
    {
        global $conn;
        
        // Cari atau buat user khusus untuk walk-in
        $user_id = self::getWalkInUserId();
        
        $query = "INSERT INTO booking 
                  (id_user, nama_penyewa, no_hp, tanggal, jam_mulai, jam_selesai, catatan, status, created_at) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, 'approved', NOW())";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "issssss", 
            $user_id, 
            $nama_penyewa, 
            $no_hp, 
            $tanggal, 
            $jam_mulai, 
            $jam_selesai, 
            $catatan
        );
        
        return mysqli_stmt_execute($stmt);
    }
    
    // Helper: Dapatkan ID user untuk walk-in customer
    private static function getWalkInUserId()
    {
        global $conn;
        
        // Cari user walk-in yang sudah ada
        $query = "SELECT id_user FROM users WHERE username = 'walkin_customer' LIMIT 1";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            return $row['id_user'];
        }
        
        // Buat user walk-in baru jika belum ada
        $nama = 'Customer Walk-In';
        $username = 'walkin_customer';
        $password_hash = password_hash('walkin123', PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (nama, username, password, role) 
                  VALUES (?, ?, ?, 'penyewa')";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $password_hash);
        
        if (mysqli_stmt_execute($stmt)) {
            return mysqli_insert_id($conn);
        }
        
        // Fallback: return ID user pertama atau ID 1
        return 1;
    }
}