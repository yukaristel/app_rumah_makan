<?php
/**
 * ============================================
 * TRANSAKSI PENJUALAN PROCESS
 * ============================================
 * Proses transaksi & update stok bahan otomatis
 */

session_start();
require_once 'database.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        createTransaksi();
        break;
    
    default:
        header('Location: ../index.php?page=buat_transaksi');
        exit();
}

/**
 * CREATE - Buat Transaksi Baru
 */
function createTransaksi() {
    // Validasi input
    if (!isset($_POST['no_transaksi']) || !isset($_POST['menu_id'])) {
        $_SESSION['error'] = 'Data transaksi tidak lengkap!';
        header('Location: ../index.php?page=buat_transaksi');
        exit();
    }
    
    $no_transaksi = escape(trim($_POST['no_transaksi']));
    $metode_pembayaran = escape($_POST['metode_pembayaran']);
    $total_harga = floatval($_POST['total_harga']);
    $total_modal = floatval($_POST['total_modal']);
    $total_keuntungan = $total_harga - $total_modal;
    $tanggal_transaksi = date('Y-m-d H:i:s');
    $user_id = $_SESSION['user_id'];
    
    // Handle uang bayar & kembalian
    $uang_bayar = 0;
    $uang_kembali = 0;
    
    if ($metode_pembayaran == 'tunai') {
        $uang_bayar = floatval($_POST['uang_bayar']);
        $uang_kembali = $uang_bayar - $total_harga;
        
        if ($uang_bayar < $total_harga) {
            $_SESSION['error'] = 'Uang bayar tidak cukup!';
            header('Location: ../index.php?page=buat_transaksi');
            exit();
        }
    }
    
    // Ambil items
    $menu_ids = $_POST['menu_id'];
    $jumlahs = $_POST['jumlah'];
    $harga_satuans = $_POST['harga_satuan'];
    $harga_modals = $_POST['harga_modal'];
    
    if (count($menu_ids) == 0) {
        $_SESSION['error'] = 'Tidak ada item di keranjang!';
        header('Location: ../index.php?page=buat_transaksi');
        exit();
    }
    
    // Cek stok bahan sebelum proses
    $stok_cukup = true;
    $pesan_stok = '';
    
    foreach ($menu_ids as $index => $menu_id) {
        $jumlah_menu = intval($jumlahs[$index]);
        
        // Ambil resep menu
        $query_resep = "SELECT r.*, b.nama_bahan, b.stok_tersedia 
                        FROM resep_menu r
                        JOIN bahan_baku b ON r.bahan_id = b.id
                        WHERE r.menu_id = $menu_id";
        $resep = fetchAll($query_resep);
        
        foreach ($resep as $bahan) {
            $jumlah_dibutuhkan = $bahan['jumlah_bahan'] * $jumlah_menu;
            
            if ($bahan['stok_tersedia'] < $jumlah_dibutuhkan) {
                $stok_cukup = false;
                $pesan_stok .= "Stok {$bahan['nama_bahan']} tidak cukup! ";
            }
        }
    }
    
    if (!$stok_cukup) {
        $_SESSION['error'] = $pesan_stok . 'Silakan restock bahan terlebih dahulu.';
        header('Location: ../index.php?page=buat_transaksi');
        exit();
    }
    
    // Insert transaksi
    $query_transaksi = "INSERT INTO transaksi_penjualan 
                        (no_transaksi, tanggal_transaksi, total_harga, total_modal, total_keuntungan, 
                         metode_pembayaran, uang_bayar, uang_kembali, user_id) 
                        VALUES 
                        ('$no_transaksi', '$tanggal_transaksi', $total_harga, $total_modal, $total_keuntungan,
                         '$metode_pembayaran', $uang_bayar, $uang_kembali, $user_id)";
    
    if (!query($query_transaksi)) {
        $_SESSION['error'] = 'Gagal menyimpan transaksi!';
        header('Location: ../index.php?page=buat_transaksi');
        exit();
    }
    
    $transaksi_id = lastInsertId();
    
    // Insert detail transaksi & update stok
    foreach ($menu_ids as $index => $menu_id) {
        $jumlah = intval($jumlahs[$index]);
        $harga_satuan = floatval($harga_satuans[$index]);
        $harga_modal_satuan = floatval($harga_modals[$index]);
        $subtotal = $harga_satuan * $jumlah;
        $subtotal_modal = $harga_modal_satuan * $jumlah;
        
        // Insert detail
        $query_detail = "INSERT INTO detail_transaksi 
                         (transaksi_id, menu_id, jumlah, harga_satuan, harga_modal_satuan, subtotal, subtotal_modal) 
                         VALUES 
                         ($transaksi_id, $menu_id, $jumlah, $harga_satuan, $harga_modal_satuan, $subtotal, $subtotal_modal)";
        
        query($query_detail);
        
        // Update stok bahan berdasarkan resep
        $query_resep = "SELECT * FROM resep_menu WHERE menu_id = $menu_id";
        $resep = fetchAll($query_resep);
        
        foreach ($resep as $bahan) {
            $jumlah_kurang = $bahan['jumlah_bahan'] * $jumlah;
            
            $query_update_stok = "UPDATE bahan_baku 
                                  SET stok_tersedia = stok_tersedia - $jumlah_kurang,
                                      updated_at = CURRENT_TIMESTAMP
                                  WHERE id = " . $bahan['bahan_id'];
            
            query($query_update_stok);
        }
    }
    
    $_SESSION['success'] = 'Transaksi berhasil! No. ' . $no_transaksi;
    header('Location: ../index.php?page=struk_transaksi&id=' . $transaksi_id);
    exit();
}
?>