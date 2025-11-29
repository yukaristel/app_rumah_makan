<?php
/**
 * ============================================
 * PEMBELIAN BAHAN PROCESS
 * ============================================
 */

session_start();
require_once 'database.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        createPembelian();
        break;
    
    default:
        header('Location: ../index.php?page=pembelian_bahan');
        exit();
}

/**
 * CREATE - Input Pembelian Baru
 */
function createPembelian() {
    // Validasi input
    if (!isset($_POST['bahan_id']) || !isset($_POST['jumlah_beli'])) {
        $_SESSION['error'] = 'Data tidak lengkap!';
        header('Location: ../index.php?page=pembelian_bahan');
        exit();
    }
    
    $bahan_id = intval($_POST['bahan_id']);
    $jumlah_beli = floatval($_POST['jumlah_beli']);
    $harga_beli_satuan = floatval($_POST['harga_beli_satuan']);
    $total_harga = floatval($_POST['total_harga']);
    $supplier = escape(trim($_POST['supplier']));
    $tanggal_beli = escape($_POST['tanggal_beli']);
    $user_id = $_SESSION['user_id'];
    
    // Validasi
    if ($bahan_id <= 0) {
        $_SESSION['error'] = 'Pilih bahan terlebih dahulu!';
        header('Location: ../index.php?page=pembelian_bahan');
        exit();
    }
    
    if ($jumlah_beli <= 0) {
        $_SESSION['error'] = 'Jumlah beli harus lebih besar dari 0!';
        header('Location: ../index.php?page=pembelian_bahan');
        exit();
    }
    
    if ($harga_beli_satuan <= 0) {
        $_SESSION['error'] = 'Harga beli harus lebih besar dari 0!';
        header('Location: ../index.php?page=pembelian_bahan');
        exit();
    }
    
    // Cek apakah bahan ada
    $bahan = fetchOne("SELECT * FROM bahan_baku WHERE id = $bahan_id");
    if (!$bahan) {
        $_SESSION['error'] = 'Data bahan tidak ditemukan!';
        header('Location: ../index.php?page=pembelian_bahan');
        exit();
    }
    
    // Insert pembelian
    $query_pembelian = "INSERT INTO pembelian_bahan 
                        (bahan_id, jumlah_beli, harga_beli_satuan, total_harga, supplier, tanggal_beli, user_id) 
                        VALUES 
                        ($bahan_id, $jumlah_beli, $harga_beli_satuan, $total_harga, '$supplier', '$tanggal_beli', $user_id)";
    
    if (query($query_pembelian)) {
        // Update stok bahan (tambah stok)
        $stok_baru = $bahan['stok_tersedia'] + $jumlah_beli;
        
        $query_update_stok = "UPDATE bahan_baku SET 
                              stok_tersedia = $stok_baru,
                              harga_beli_per_satuan = $harga_beli_satuan,
                              updated_at = CURRENT_TIMESTAMP
                              WHERE id = $bahan_id";
        
        query($query_update_stok);
        
        $_SESSION['success'] = 'Pembelian berhasil! Stok bahan telah diperbarui.';
        header('Location: ../index.php?page=history_pembelian');
    } else {
        $_SESSION['error'] = 'Gagal menyimpan pembelian!';
        header('Location: ../index.php?page=pembelian_bahan');
    }
    exit();
}
?>