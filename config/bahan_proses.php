<?php
/**
 * ============================================
 * BAHAN BAKU PROCESS (CRUD)
 * ============================================
 */

session_start();
require_once 'database.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        createBahan();
        break;
    
    case 'update':
        updateBahan();
        break;
    
    case 'delete':
        deleteBahan();
        break;
    
    default:
        header('Location: ../index.php?page=list_bahan');
        exit();
}

/**
 * CREATE - Tambah Bahan Baru
 */
function createBahan() {
    // Validasi input
    if (!isset($_POST['kode_bahan']) || !isset($_POST['nama_bahan'])) {
        $_SESSION['error'] = 'Data tidak lengkap!';
        header('Location: ../index.php?page=tambah_bahan');
        exit();
    }
    
    $kode_bahan = escape(trim($_POST['kode_bahan']));
    $nama_bahan = escape(trim($_POST['nama_bahan']));
    $satuan = escape($_POST['satuan']);
    $stok_tersedia = floatval($_POST['stok_tersedia']);
    $stok_minimum = floatval($_POST['stok_minimum']);
    $harga_beli = floatval($_POST['harga_beli_per_satuan']);
    
    // Validasi
    if (empty($nama_bahan) || empty($satuan)) {
        $_SESSION['error'] = 'Nama bahan dan satuan harus diisi!';
        header('Location: ../index.php?page=tambah_bahan');
        exit();
    }
    
    if ($harga_beli <= 0) {
        $_SESSION['error'] = 'Harga beli harus lebih besar dari 0!';
        header('Location: ../index.php?page=tambah_bahan');
        exit();
    }
    
    // Cek kode bahan sudah ada atau belum
    $check = fetchOne("SELECT id FROM bahan_baku WHERE kode_bahan = '$kode_bahan'");
    if ($check) {
        $_SESSION['error'] = 'Kode bahan sudah digunakan!';
        header('Location: ../index.php?page=tambah_bahan');
        exit();
    }
    
    // Insert data
    $query = "INSERT INTO bahan_baku 
              (kode_bahan, nama_bahan, satuan, stok_tersedia, stok_minimum, harga_beli_per_satuan) 
              VALUES 
              ('$kode_bahan', '$nama_bahan', '$satuan', $stok_tersedia, $stok_minimum, $harga_beli)";
    
    if (query($query)) {
        $_SESSION['success'] = 'Bahan baku berhasil ditambahkan!';
        header('Location: ../index.php?page=list_bahan');
    } else {
        $_SESSION['error'] = 'Gagal menambahkan bahan baku!';
        header('Location: ../index.php?page=tambah_bahan');
    }
    exit();
}

/**
 * UPDATE - Edit Bahan
 */
function updateBahan() {
    // Validasi input
    if (!isset($_POST['id']) || !isset($_POST['nama_bahan'])) {
        $_SESSION['error'] = 'Data tidak lengkap!';
        header('Location: ../index.php?page=list_bahan');
        exit();
    }
    
    $id = intval($_POST['id']);
    $nama_bahan = escape(trim($_POST['nama_bahan']));
    $satuan = escape($_POST['satuan']);
    $stok_minimum = floatval($_POST['stok_minimum']);
    $harga_beli = floatval($_POST['harga_beli_per_satuan']);
    
    // Validasi
    if (empty($nama_bahan) || empty($satuan)) {
        $_SESSION['error'] = 'Nama bahan dan satuan harus diisi!';
        header('Location: ../index.php?page=edit_bahan&id=' . $id);
        exit();
    }
    
    if ($harga_beli <= 0) {
        $_SESSION['error'] = 'Harga beli harus lebih besar dari 0!';
        header('Location: ../index.php?page=edit_bahan&id=' . $id);
        exit();
    }
    
    // Cek apakah bahan ada
    $bahan = fetchOne("SELECT id FROM bahan_baku WHERE id = $id");
    if (!$bahan) {
        $_SESSION['error'] = 'Data bahan tidak ditemukan!';
        header('Location: ../index.php?page=list_bahan');
        exit();
    }
    
    // Update data (stok tidak diupdate di sini, hanya via pembelian)
    $query = "UPDATE bahan_baku SET 
              nama_bahan = '$nama_bahan',
              satuan = '$satuan',
              stok_minimum = $stok_minimum,
              harga_beli_per_satuan = $harga_beli,
              updated_at = CURRENT_TIMESTAMP
              WHERE id = $id";
    
    if (query($query)) {
        $_SESSION['success'] = 'Bahan baku berhasil diupdate!';
        header('Location: ../index.php?page=list_bahan');
    } else {
        $_SESSION['error'] = 'Gagal mengupdate bahan baku!';
        header('Location: ../index.php?page=edit_bahan&id=' . $id);
    }
    exit();
}

/**
 * DELETE - Hapus Bahan
 */
function deleteBahan() {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        $_SESSION['error'] = 'ID bahan tidak valid!';
        header('Location: ../index.php?page=list_bahan');
        exit();
    }
    
    // Cek apakah bahan digunakan di resep
    $check_resep = fetchOne("SELECT id FROM resep_menu WHERE bahan_id = $id LIMIT 1");
    if ($check_resep) {
        $_SESSION['error'] = 'Bahan tidak bisa dihapus karena sedang digunakan di resep menu!';
        header('Location: ../index.php?page=list_bahan');
        exit();
    }
    
    // Cek apakah ada history pembelian
    $check_pembelian = fetchOne("SELECT id FROM pembelian_bahan WHERE bahan_id = $id LIMIT 1");
    if ($check_pembelian) {
        $_SESSION['warning'] = 'Bahan memiliki history pembelian. Sebaiknya jangan dihapus!';
        header('Location: ../index.php?page=list_bahan');
        exit();
    }
    
    // Hapus data
    $query = "DELETE FROM bahan_baku WHERE id = $id";
    
    if (query($query)) {
        $_SESSION['success'] = 'Bahan baku berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus bahan baku!';
    }
    
    header('Location: ../index.php?page=list_bahan');
    exit();
}
?>