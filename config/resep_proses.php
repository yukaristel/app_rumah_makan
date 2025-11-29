<?php
/**
 * ============================================
 * RESEP MENU PROCESS
 * ============================================
 * Mengelola resep dan auto-calculate HPP
 */

session_start();
require_once 'database.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        createResep();
        break;
    
    case 'delete':
        deleteResep();
        break;
    
    default:
        header('Location: ../index.php?page=list_menu');
        exit();
}

/**
 * CREATE - Tambah Bahan ke Resep
 */
function createResep() {
    // Validasi input
    if (!isset($_POST['menu_id']) || !isset($_POST['bahan_id'])) {
        $_SESSION['error'] = 'Data tidak lengkap!';
        header('Location: ../index.php?page=list_menu');
        exit();
    }
    
    $menu_id = intval($_POST['menu_id']);
    $bahan_id = intval($_POST['bahan_id']);
    $jumlah_bahan = floatval($_POST['jumlah_bahan']);
    $biaya_bahan = floatval($_POST['biaya_bahan']);
    
    // Ambil satuan dari bahan
    $bahan = fetchOne("SELECT satuan FROM bahan_baku WHERE id = $bahan_id");
    if (!$bahan) {
        $_SESSION['error'] = 'Data bahan tidak ditemukan!';
        header('Location: ../index.php?page=resep_menu&id=' . $menu_id);
        exit();
    }
    
    $satuan = $bahan['satuan'];
    
    // Validasi
    if ($jumlah_bahan <= 0) {
        $_SESSION['error'] = 'Jumlah bahan harus lebih besar dari 0!';
        header('Location: ../index.php?page=tambah_resep&menu_id=' . $menu_id);
        exit();
    }
    
    // Cek apakah bahan sudah ada di resep
    $check = fetchOne("SELECT id FROM resep_menu WHERE menu_id = $menu_id AND bahan_id = $bahan_id");
    if ($check) {
        $_SESSION['error'] = 'Bahan ini sudah ada di resep!';
        header('Location: ../index.php?page=tambah_resep&menu_id=' . $menu_id);
        exit();
    }
    
    // Insert resep
    $query = "INSERT INTO resep_menu 
              (menu_id, bahan_id, jumlah_bahan, satuan, biaya_bahan) 
              VALUES 
              ($menu_id, $bahan_id, $jumlah_bahan, '$satuan', $biaya_bahan)";
    
    if (query($query)) {
        // Update HPP menu
        updateHPP($menu_id);
        
        $_SESSION['success'] = 'Bahan berhasil ditambahkan ke resep!';
        header('Location: ../index.php?page=resep_menu&id=' . $menu_id);
    } else {
        $_SESSION['error'] = 'Gagal menambahkan bahan ke resep!';
        header('Location: ../index.php?page=tambah_resep&menu_id=' . $menu_id);
    }
    exit();
}

/**
 * DELETE - Hapus Bahan dari Resep
 */
function deleteResep() {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $menu_id = isset($_GET['menu_id']) ? intval($_GET['menu_id']) : 0;
    
    if ($id <= 0 || $menu_id <= 0) {
        $_SESSION['error'] = 'Parameter tidak valid!';
        header('Location: ../index.php?page=list_menu');
        exit();
    }
    
    // Hapus resep
    $query = "DELETE FROM resep_menu WHERE id = $id";
    
    if (query($query)) {
        // Update HPP menu
        updateHPP($menu_id);
        
        $_SESSION['success'] = 'Bahan berhasil dihapus dari resep!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus bahan dari resep!';
    }
    
    header('Location: ../index.php?page=resep_menu&id=' . $menu_id);
    exit();
}

/**
 * UPDATE HPP & MARGIN - Hitung ulang setelah perubahan resep
 */
function updateHPP($menu_id) {
    // Hitung total biaya dari semua bahan di resep
    $query_total = "SELECT COALESCE(SUM(biaya_bahan), 0) as total_hpp 
                    FROM resep_menu 
                    WHERE menu_id = $menu_id";
    $result = fetchOne($query_total);
    $total_hpp = $result['total_hpp'];
    
    // Ambil harga jual
    $menu = fetchOne("SELECT harga_jual FROM menu_makanan WHERE id = $menu_id");
    $harga_jual = $menu['harga_jual'];
    
    // Hitung margin
    $margin = $harga_jual - $total_hpp;
    
    // Update menu
    $query_update = "UPDATE menu_makanan SET 
                     harga_modal = $total_hpp,
                     margin_keuntungan = $margin,
                     updated_at = CURRENT_TIMESTAMP
                     WHERE id = $menu_id";
    
    query($query_update);
}
?>