<?php
/**
 * ============================================
 * DATABASE CONNECTION
 * ============================================
 * File ini berisi konfigurasi koneksi ke database MySQL
 * dan fungsi-fungsi helper untuk query database
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rumah_makan');

// Variabel global untuk koneksi
$conn = null;

/**
 * Fungsi untuk membuat koneksi ke database
 * @return mysqli|null
 */
function connectDB() {
    global $conn;
    
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Cek koneksi
        if ($conn->connect_error) {
            throw new Exception("Koneksi gagal: " . $conn->connect_error);
        }
        
        // Set charset UTF-8
        $conn->set_charset("utf8mb4");
        
        return $conn;
        
    } catch (Exception $e) {
        die("Error Database: " . $e->getMessage());
    }
}

/**
 * Fungsi untuk menutup koneksi database
 */
function closeDB() {
    global $conn;
    if ($conn) {
        $conn->close();
    }
}

/**
 * Fungsi helper untuk query SELECT
 * @param string $query
 * @return mysqli_result|bool
 */
function query($query) {
    global $conn;
    if (!$conn) {
        connectDB();
    }
    return $conn->query($query);
}

/**
 * Fungsi helper untuk escape string (mencegah SQL Injection)
 * @param string $string
 * @return string
 */
function escape($string) {
    global $conn;
    if (!$conn) {
        connectDB();
    }
    return $conn->real_escape_string($string);
}

/**
 * Fungsi untuk mendapatkan satu baris data
 * @param string $query
 * @return array|null
 */
function fetchOne($query) {
    $result = query($query);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

/**
 * Fungsi untuk mendapatkan semua baris data
 * @param string $query
 * @return array
 */
function fetchAll($query) {
    $result = query($query);
    $data = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

/**
 * Fungsi untuk mendapatkan ID terakhir yang di-insert
 * @return int
 */
function lastInsertId() {
    global $conn;
    return $conn->insert_id;
}

/**
 * Fungsi untuk mendapatkan jumlah baris yang terpengaruh
 * @return int
 */
function affectedRows() {
    global $conn;
    return $conn->affected_rows;
}

/**
 * Fungsi untuk format rupiah
 * @param float $angka
 * @return string
 */
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

/**
 * Fungsi untuk format tanggal Indonesia
 * @param string $tanggal
 * @return string
 */
function formatTanggal($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $timestamp = strtotime($tanggal);
    $tgl = date('j', $timestamp);
    $bln = $bulan[date('n', $timestamp)];
    $thn = date('Y', $timestamp);
    
    return "$tgl $bln $thn";
}

/**
 * Fungsi untuk format tanggal dan waktu Indonesia
 * @param string $datetime
 * @return string
 */
function formatDateTime($datetime) {
    $timestamp = strtotime($datetime);
    $tanggal = formatTanggal($datetime);
    $waktu = date('H:i', $timestamp);
    
    return "$tanggal pukul $waktu";
}

/**
 * Fungsi untuk generate kode otomatis
 * @param string $prefix (contoh: 'BHN', 'MN', 'TRX')
 * @param string $table
 * @param string $field
 * @return string
 */
function generateKode($prefix, $table, $field) {
    $query = "SELECT $field FROM $table WHERE $field LIKE '$prefix%' ORDER BY $field DESC LIMIT 1";
    $result = fetchOne($query);
    
    if ($result) {
        $lastCode = $result[$field];
        $number = (int) substr($lastCode, strlen($prefix)) + 1;
    } else {
        $number = 1;
    }
    
    return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
}

/**
 * Fungsi untuk generate nomor transaksi
 * Format: TRX + YYYYMMDD + XXX (3 digit counter)
 * Contoh: TRX20250519001
 * @return string
 */
function generateNoTransaksi() {
    $tanggal = date('Ymd');
    $prefix = "TRX$tanggal";
    
    $query = "SELECT no_transaksi FROM transaksi_penjualan 
              WHERE no_transaksi LIKE '$prefix%' 
              ORDER BY no_transaksi DESC LIMIT 1";
    $result = fetchOne($query);
    
    if ($result) {
        $lastNo = $result['no_transaksi'];
        $counter = (int) substr($lastNo, -3) + 1;
    } else {
        $counter = 1;
    }
    
    return $prefix . str_pad($counter, 3, '0', STR_PAD_LEFT);
}

/**
 * Fungsi untuk validasi upload file
 * @param array $file ($_FILES['nama_file'])
 * @param array $allowed_ext (contoh: ['jpg', 'jpeg', 'png'])
 * @param int $max_size (dalam bytes, default 2MB)
 * @return array ['status' => bool, 'message' => string, 'filename' => string]
 */
function validateUpload($file, $allowed_ext = ['jpg', 'jpeg', 'png'], $max_size = 2097152) {
    $result = [
        'status' => false,
        'message' => '',
        'filename' => ''
    ];
    
    // Cek apakah file di-upload
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        $result['message'] = 'Tidak ada file yang di-upload';
        return $result;
    }
    
    // Cek error upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['message'] = 'Terjadi error saat upload file';
        return $result;
    }
    
    // Cek ukuran file
    if ($file['size'] > $max_size) {
        $result['message'] = 'Ukuran file terlalu besar (max 2MB)';
        return $result;
    }
    
    // Cek ekstensi file
    $filename = $file['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed_ext)) {
        $result['message'] = 'Format file tidak diizinkan. Hanya: ' . implode(', ', $allowed_ext);
        return $result;
    }
    
    // Generate nama file baru (timestamp + random)
    $newFilename = time() . '_' . uniqid() . '.' . $ext;
    
    $result['status'] = true;
    $result['message'] = 'File valid';
    $result['filename'] = $newFilename;
    
    return $result;
}

// Inisialisasi koneksi saat file di-include
connectDB();
?>