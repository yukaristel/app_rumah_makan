<?php
/**
 * ============================================
 * MENU MAKANAN PROCESS (CRUD)
 * ============================================
 */

session_start();
require_once 'database.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        createMenu();
        break;
    
    case 'update':
        updateMenu();
        break;
    
    case 'delete':
        deleteMenu();
        break;
    
    default:
        header('Location: ../index.php?page=list_menu');
        exit();
}

/**
 * CREATE - Tambah Menu Baru
 */
function createMenu() {
    global $conn;
    
    // Validasi input
    if (!isset($_POST['kode_menu']) || !isset($_POST['nama_menu'])) {
        $_SESSION['error'] = 'Data tidak lengkap!';
        header('Location: ../index.php?page=tambah_menu');
        exit();
    }
    
    $kode_menu = escape(trim($_POST['kode_menu']));
    $nama_menu = escape(trim($_POST['nama_menu']));
    $kategori_id = intval($_POST['kategori_id']);
    $harga_jual = floatval($_POST['harga_jual']);
    $status = escape($_POST['status']);
    
    // Validasi
    if (empty($nama_menu) || $kategori_id <= 0) {
        $_SESSION['error'] = 'Nama menu dan kategori harus diisi!';
        header('Location: ../index.php?page=tambah_menu');
        exit();
    }
    
    if ($harga_jual <= 0) {
        $_SESSION['error'] = 'Harga jual harus lebih besar dari 0!';
        header('Location: ../index.php?page=tambah_menu');
        exit();
    }
    
    // Handle upload foto
    $foto_menu = '';
    if (isset($_FILES['foto_menu']) && $_FILES['foto_menu']['error'] === UPLOAD_ERR_OK) {
        $upload = validateUpload($_FILES['foto_menu'], ['jpg', 'jpeg', 'png'], 2097152);
        
        if ($upload['status']) {
            $upload_dir = '../uploads/menu/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['foto_menu']['tmp_name'], $upload_dir . $upload['filename'])) {
                $foto_menu = $upload['filename'];
            }
        }
    }
    
    // Insert menu
    $query = "INSERT INTO menu_makanan 
              (kode_menu, nama_menu, kategori_id, harga_jual, status, foto_menu, harga_modal, margin_keuntungan) 
              VALUES 
              ('$kode_menu', '$nama_menu', $kategori_id, $harga_jual, '$status', '$foto_menu', 0, $harga_jual)";
    
    if (query($query)) {
        $menu_id = lastInsertId();
        $_SESSION['success'] = 'Menu berhasil ditambahkan! Silakan tambahkan resep.';
        header('Location: ../index.php?page=resep_menu&id=' . $menu_id);
    } else {
        $_SESSION['error'] = 'Gagal menambahkan menu!';
        header('Location: ../index.php?page=tambah_menu');
    }
    exit();
}

/**
 * UPDATE - Edit Menu
 */
function updateMenu() {
    // Validasi input
    if (!isset($_POST['id']) || !isset($_POST['nama_menu'])) {
        $_SESSION['error'] = 'Data tidak lengkap!';
        header('Location: ../index.php?page=list_menu');
        exit();
    }
    
    $id = intval($_POST['id']);
    $nama_menu = escape(trim($_POST['nama_menu']));
    $kategori_id = intval($_POST['kategori_id']);
    $harga_jual = floatval($_POST['harga_jual']);
    $status = escape($_POST['status']);
    $foto_lama = $_POST['foto_lama'];
    
    // Validasi
    if (empty($nama_menu) || $kategori_id <= 0) {
        $_SESSION['error'] = 'Nama menu dan kategori harus diisi!';
        header('Location: ../index.php?page=edit_menu&id=' . $id);
        exit();
    }
    
    if ($harga_jual <= 0) {
        $_SESSION['error'] = 'Harga jual harus lebih besar dari 0!';
        header('Location: ../index.php?page=edit_menu&id=' . $id);
        exit();
    }
    
    // Ambil data menu lama
    $menu = fetchOne("SELECT * FROM menu_makanan WHERE id = $id");
    if (!$menu) {
        $_SESSION['error'] = 'Data menu tidak ditemukan!';
        header('Location: ../index.php?page=list_menu');
        exit();
    }
    
    // Handle upload foto baru
    $foto_menu = $foto_lama;
    if (isset($_FILES['foto_menu']) && $_FILES['foto_menu']['error'] === UPLOAD_ERR_OK) {
        $upload = validateUpload($_FILES['foto_menu'], ['jpg', 'jpeg', 'png'], 2097152);
        
        if ($upload['status']) {
            $upload_dir = '../uploads/menu/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['foto_menu']['tmp_name'], $upload_dir . $upload['filename'])) {
                // Hapus foto lama
                if ($foto_lama && file_exists($upload_dir . $foto_lama)) {
                    unlink($upload_dir . $foto_lama);
                }
                $foto_menu = $upload['filename'];
            }
        }
    }
    
    // Hitung margin baru
    $harga_modal = $menu['harga_modal'];
    $margin = $harga_jual - $harga_modal;
    
    // Update menu
    $query = "UPDATE menu_makanan SET 
              nama_menu = '$nama_menu',
              kategori_id = $kategori_id,
              harga_jual = $harga_jual,
              margin_keuntungan = $margin,
              status = '$status',
              foto_menu = '$foto_menu',
              updated_at = CURRENT_TIMESTAMP
              WHERE id = $id";
    
    if (query($query)) {
        $_SESSION['success'] = 'Menu berhasil diupdate!';
        header('Location: ../index.php?page=list_menu');
    } else {
        $_SESSION['error'] = 'Gagal mengupdate menu!';
        header('Location: ../index.php?page=edit_menu&id=' . $id);
    }
    exit();
}

/**
 * DELETE - Hapus Menu
 */
function deleteMenu() {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        $_SESSION['error'] = 'ID menu tidak valid!';
        header('Location: ../index.php?page=list_menu');
        exit();
    }
    
    // Cek apakah menu digunakan di transaksi
    $check_transaksi = fetchOne("SELECT id FROM detail_transaksi WHERE menu_id = $id LIMIT 1");
    if ($check_transaksi) {
        $_SESSION['error'] = 'Menu tidak bisa dihapus karena sudah ada di transaksi!';
        header('Location: ../index.php?page=list_menu');
        exit();
    }
    
    // Ambil data menu untuk hapus foto
    $menu = fetchOne("SELECT foto_menu FROM menu_makanan WHERE id = $id");
    
    // Hapus resep menu (ON DELETE CASCADE akan otomatis)
    // Hapus menu
    $query = "DELETE FROM menu_makanan WHERE id = $id";
    
    if (query($query)) {
        // Hapus foto jika ada
        if ($menu && $menu['foto_menu']) {
            $foto_path = '../uploads/menu/' . $menu['foto_menu'];
            if (file_exists($foto_path)) {
                unlink($foto_path);
            }
        }
        
        $_SESSION['success'] = 'Menu berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus menu!';
    }
    
    header('Location: ../index.php?page=list_menu');
    exit();
}
?>