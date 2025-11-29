<?php
/**
 * ============================================
 * CONTENT ROUTER
 * ============================================
 * Mengatur routing konten berdasarkan parameter page
 */

// Ambil parameter page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Mapping halaman ke file
$page_files = [
    // Dashboard
    'dashboard' => 'modul/dashboard/dashboard.php',
    
    // Bahan Baku
    'list_bahan' => 'modul/bahan_baku/list_bahan.php',
    'tambah_bahan' => 'modul/bahan_baku/tambah_bahan.php',
    'edit_bahan' => 'modul/bahan_baku/edit_bahan.php',
    'pembelian_bahan' => 'modul/bahan_baku/pembelian_bahan.php',
    'history_pembelian' => 'modul/bahan_baku/history_pembelian.php',
    
    // Kategori
    'list_kategori' => 'modul/kategori/list_kategori.php',
    'tambah_kategori' => 'modul/kategori/tambah_kategori.php',
    'edit_kategori' => 'modul/kategori/edit_kategori.php',
    
    // Menu
    'list_menu' => 'modul/menu/list_menu.php',
    'tambah_menu' => 'modul/menu/tambah_menu.php',
    'edit_menu' => 'modul/menu/edit_menu.php',
    'detail_menu' => 'modul/menu/detail_menu.php',
    'resep_menu' => 'modul/menu/resep_menu.php',
    'tambah_resep' => 'modul/menu/tambah_resep.php',
    
    // Transaksi
    'list_transaksi' => 'modul/transaksi/list_transaksi.php',
    'buat_transaksi' => 'modul/transaksi/buat_transaksi.php',
    'detail_transaksi' => 'modul/transaksi/detail_transaksi.php',
    'struk_transaksi' => 'modul/transaksi/struk_transaksi.php',
    
    // Laporan
    'laporan_harian' => 'modul/laporan/laporan_harian.php',
    'laporan_bulanan' => 'modul/laporan/laporan_bulanan.php',
    'laporan_stok' => 'modul/laporan/laporan_stok.php',
    'laporan_menu' => 'modul/laporan/laporan_menu.php'
];

// Tampilkan notifikasi jika ada (dari session)
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success">';
    echo '<i class="fas fa-check-circle"></i> ' . $_SESSION['success'];
    echo '</div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger">';
    echo '<i class="fas fa-exclamation-circle"></i> ' . $_SESSION['error'];
    echo '</div>';
    unset($_SESSION['error']);
}

if (isset($_SESSION['warning'])) {
    echo '<div class="alert alert-warning">';
    echo '<i class="fas fa-exclamation-triangle"></i> ' . $_SESSION['warning'];
    echo '</div>';
    unset($_SESSION['warning']);
}

if (isset($_SESSION['info'])) {
    echo '<div class="alert alert-info">';
    echo '<i class="fas fa-info-circle"></i> ' . $_SESSION['info'];
    echo '</div>';
    unset($_SESSION['info']);
}

// Include file halaman yang diminta
if (isset($page_files[$page]) && file_exists($page_files[$page])) {
    include $page_files[$page];
} else {
    // Halaman tidak ditemukan
    echo '<div class="card">';
    echo '  <div class="card-body text-center">';
    echo '      <i class="fas fa-exclamation-triangle" style="font-size: 64px; color: var(--warning-color); margin-bottom: 20px;"></i>';
    echo '      <h2>Halaman Tidak Ditemukan</h2>';
    echo '      <p style="color: #6b7280; margin: 20px 0;">Maaf, halaman yang Anda cari tidak ditemukan.</p>';
    echo '      <a href="index.php?page=dashboard" class="btn btn-primary">';
    echo '          <i class="fas fa-home"></i> Kembali ke Dashboard';
    echo '      </a>';
    echo '  </div>';
    echo '</div>';
}
?>