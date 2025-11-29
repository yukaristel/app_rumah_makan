<?php
/**
 * ============================================
 * APLIKASI RUMAH MAKAN - MAIN ROUTER
 * ============================================
 * File utama yang mengatur routing halaman
 */

// Start session
session_start();

// Include database connection
require_once 'config/database.php';

// Cek apakah user sudah login
$is_logged_in = isset($_SESSION['user_id']);

// Jika belum login dan bukan halaman login, redirect ke login
if (!$is_logged_in && (!isset($_GET['page']) || $_GET['page'] != 'login')) {
    header('Location: index.php?page=login');
    exit();
}

// Jika sudah login dan akses halaman login, redirect ke dashboard
if ($is_logged_in && isset($_GET['page']) && $_GET['page'] == 'login') {
    header('Location: index.php?page=dashboard');
    exit();
}

// Ambil halaman yang diminta
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Whitelist halaman yang diizinkan (keamanan)
$allowed_pages = [
    // Auth
    'login',
    'logout',
    
    // Dashboard
    'dashboard',
    
    // Bahan Baku
    'list_bahan',
    'tambah_bahan',
    'edit_bahan',
    'pembelian_bahan',
    'history_pembelian',
    
    // Kategori
    'list_kategori',
    'tambah_kategori',
    'edit_kategori',
    
    // Menu
    'list_menu',
    'tambah_menu',
    'edit_menu',
    'detail_menu',
    'resep_menu',
    'tambah_resep',
    
    // Transaksi
    'list_transaksi',
    'buat_transaksi',
    'detail_transaksi',
    'struk_transaksi',
    
    // Laporan
    'laporan_harian',
    'laporan_bulanan',
    'laporan_stok',
    'laporan_menu'
];

// Validasi halaman
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}

// Jika halaman login, tampilkan halaman login saja
if ($page == 'login') {
    include 'modul/auth/login.php';
    exit();
}

// Untuk halaman lain, tampilkan dengan layout lengkap
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Rumah Makan - <?php echo ucwords(str_replace('_', ' ', $page)); ?></title>
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="style/css.css">
    
    <!-- Font Awesome (untuk icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar Menu -->
        <?php include 'modul/menu/menu.php'; ?>
        
        <div style="flex: 1;">
            <!-- Header -->
            <?php include 'modul/layouts/header.php'; ?>
            
            <!-- Main Content -->
            <div class="main-content">
                <?php include 'modul/layouts/content.php'; ?>
            </div>
            
            <!-- Footer -->
            <?php include 'modul/layouts/footer.php'; ?>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script>
        // Fungsi konfirmasi hapus
        function confirmDelete(message) {
            return confirm(message || 'Apakah Anda yakin ingin menghapus data ini?');
        }
        
        // Fungsi format rupiah
        function formatRupiah(angka, prefix = 'Rp ') {
            let number_string = angka.toString().replace(/[^,\d]/g, '');
            let split = number_string.split(',');
            let sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
            
            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix + rupiah;
        }
        
        // Fungsi untuk input rupiah otomatis format
        function inputRupiah(element) {
            let value = element.value.replace(/[^,\d]/g, '');
            element.value = formatRupiah(value, '');
        }
        
        // Auto hide alert after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
        });
        
        // Print function
        function printContent() {
            window.print();
        }
        
        // Fungsi untuk validasi form
        function validateForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return true;
            
            const inputs = form.querySelectorAll('[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = 'var(--danger-color)';
                    isValid = false;
                } else {
                    input.style.borderColor = 'var(--border-color)';
                }
            });
            
            if (!isValid) {
                alert('Mohon lengkapi semua field yang wajib diisi (*)');
            }
            
            return isValid;
        }
        
        // Preview image sebelum upload
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(previewId).src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Toggle sidebar (untuk mobile)
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }
        
        // Loading indicator
        function showLoading() {
            // Tambahkan overlay loading jika diperlukan
            document.body.style.cursor = 'wait';
        }
        
        function hideLoading() {
            document.body.style.cursor = 'default';
        }
    </script>
</body>
</html>