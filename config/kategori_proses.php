<?php
/**
 * ============================================
 * KATEGORI MENU PROCESS (CRUD)
 * ============================================
 */

session_start();
require_once 'database.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        createKategori();
        break;
    
    case 'update':
        updateKategori();
        break;
    
    case 'delete':
        deleteKategori();
        break;
    
    default:
        header('Location: ../index.php?page=list_kategori');
        exit();
}

/**
 * CREATE - Tambah Kategori Baru
 */
function createKategori() {
    // Validasi input
    if (!isset($_POST['nama_kategori'])) {
        $_SESSION['error'] = 'Nama kategori harus diisi!';
        header('Location: ../index.php?page=tambah_kategori');
        exit();
    }
    
    $nama_kategori = escape(trim($_POST['nama_kategori']));
    $deskripsi = isset($_POST['deskripsi']) ? escape(trim($_POST['deskripsi'])) : '';
    
    // Validasi
    if (empty($nama_kategori)) {
        $_SESSION['error'] = 'Nama kategori tidak boleh kosong!';
        header('Location: ../index.php?page=tambah_kategori');
        exit();
    }
    
    if (strlen($nama_kategori) < 3) {
        $_SESSION['error'] = 'Nama kategori minimal 3 karakter!';
        header('Location: ../index.php?page=tambah_kategori');
        exit();
    }
    
    // Cek apakah kategori sudah ada
    $check = fetchOne("SELECT id FROM kategori_menu WHERE nama_kategori = '$nama_kategori'");
    if ($check) {
        $_SESSION['error'] = 'Kategori dengan nama tersebut sudah ada!';
        header('Location: ../index.php?page=tambah_kategori');
        exit();
    }
    
    // Insert data
    $query = "INSERT INTO kategori_menu (nama_kategori, deskripsi) 
              VALUES ('$nama_kategori', '$deskripsi')";
    
    if (query($query)) {
        $_SESSION['success'] = 'Kategori berhasil ditambahkan!';
        header('Location: ../index.php?page=list_kategori');
    } else {
        $_SESSION['error'] = 'Gagal menambahkan kategori!';
        header('Location: ../index.php?page=tambah_kategori');
    }
    exit();
}

/**
 * UPDATE - Edit Kategori
 */
function updateKategori() {
    // Validasi input
    if (!isset($_POST['id']) || !isset($_POST['nama_kategori'])) {
        $_SESSION['error'] = 'Data tidak lengkap!';
        header('Location: ../index.php?page=list_kategori');
        exit();
    }
    
    $id = intval($_POST['id']);
    $nama_kategori = escape(trim($_POST['nama_kategori']));
    $deskripsi = isset($_POST['deskripsi']) ? escape(trim($_POST['deskripsi'])) : '';
    
    // Validasi
    if (empty($nama_kategori)) {
        $_SESSION['error'] = 'Nama kategori tidak boleh kosong!';
        header('Location: ../index.php?page=edit_kategori&id=' . $id);
        exit();
    }
    
    if (strlen($nama_kategori) < 3) {
        $_SESSION['error'] = 'Nama kategori minimal 3 karakter!';
        header('Location: ../index.php?page=edit_kategori&id=' . $id);
        exit();
    }
    
    // Cek apakah kategori ada
    $kategori = fetchOne("SELECT id FROM kategori_menu WHERE id = $id");
    if (!$kategori) {
        $_SESSION['error'] = 'Data kategori tidak ditemukan!';
        header('Location: ../index.php?page=list_kategori');
        exit();
    }
    
    // Cek duplikasi nama (kecuali kategori sendiri)
    $check = fetchOne("SELECT id FROM kategori_menu WHERE nama_kategori = '$nama_kategori' AND id != $id");
    if ($check) {
        $_SESSION['error'] = 'Kategori dengan nama tersebut sudah ada!';
        header('Location: ../index.php?page=edit_kategori&id=' . $id);
        exit();
    }
    
    // Update data
    $query = "UPDATE kategori_menu SET 
              nama_kategori = '$nama_kategori',
              deskripsi = '$deskripsi',
              updated_at = CURRENT_TIMESTAMP
              WHERE id = $id";
    
    if (query($query)) {
        $_SESSION['success'] = 'Kategori berhasil diupdate!';
        header('Location: ../index.php?page=list_kategori');
    } else {
        $_SESSION['error'] = 'Gagal mengupdate kategori!';
        header('Location: ../index.php?page=edit_kategori&id=' . $id);
    }
    exit();
}

/**
 * DELETE - Hapus Kategori
 */
function deleteKategori() {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        $_SESSION['error'] = 'ID kategori tidak valid!';
        header('Location: ../index.php?page=list_kategori');
        exit();
    }
    
    // Cek apakah kategori digunakan di menu
    $check_menu = fetchOne("SELECT id FROM menu_makanan WHERE kategori_id = $id LIMIT 1");
    if ($check_menu) {
        $_SESSION['error'] = 'Kategori tidak bisa dihapus karena sedang digunakan di menu!';
        header('Location: ../index.php?page=list_kategori');
        exit();
    }
    
    // Hapus data
    $query = "DELETE FROM kategori_menu WHERE id = $id";
    
    if (query($query)) {
        $_SESSION['success'] = 'Kategori berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus kategori!';
    }
    
    header('Location: ../index.php?page=list_kategori');
    exit();
}
?>