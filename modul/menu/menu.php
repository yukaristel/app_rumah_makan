<?php
/**
 * ============================================
 * SIDEBAR NAVIGATION MENU
 * ============================================
 * Menampilkan menu navigasi sidebar
 */

// Ambil halaman aktif
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Fungsi untuk cek menu aktif
function isActive($page_name, $current) {
    if (is_array($page_name)) {
        return in_array($current, $page_name) ? 'active' : '';
    }
    return $page_name === $current ? 'active' : '';
}

// Ambil role user untuk kontrol akses menu
$user_role = $_SESSION['role'];
?>

<aside class="sidebar">
    <ul class="sidebar-menu">
        <!-- Dashboard -->
        <li class="menu-item">
            <a href="index.php?page=dashboard" class="menu-link <?php echo isActive('dashboard', $current_page); ?>">
                <i class="fas fa-home menu-icon"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <!-- Divider -->
        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin: 10px 0;"></li>
        
        <!-- BAHAN BAKU -->
        <li class="menu-item">
            <a href="index.php?page=list_bahan" class="menu-link <?php echo isActive(['list_bahan', 'tambah_bahan', 'edit_bahan'], $current_page); ?>">
                <i class="fas fa-box menu-icon"></i>
                <span>Bahan Baku</span>
            </a>
        </li>
        
        <!-- Pembelian Bahan -->
        <li class="menu-item">
            <a href="index.php?page=pembelian_bahan" class="menu-link <?php echo isActive(['pembelian_bahan', 'history_pembelian'], $current_page); ?>">
                <i class="fas fa-shopping-cart menu-icon"></i>
                <span>Pembelian Bahan</span>
            </a>
        </li>
        
        <!-- Divider -->
        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin: 10px 0;"></li>
        
        <!-- KATEGORI MENU -->
        <li class="menu-item">
            <a href="index.php?page=list_kategori" class="menu-link <?php echo isActive(['list_kategori', 'tambah_kategori', 'edit_kategori'], $current_page); ?>">
                <i class="fas fa-tags menu-icon"></i>
                <span>Kategori Menu</span>
            </a>
        </li>
        
        <!-- MENU MAKANAN -->
        <li class="menu-item">
            <a href="index.php?page=list_menu" class="menu-link <?php echo isActive(['list_menu', 'tambah_menu', 'edit_menu', 'detail_menu', 'resep_menu', 'tambah_resep'], $current_page); ?>">
                <i class="fas fa-utensils menu-icon"></i>
                <span>Menu Makanan</span>
            </a>
        </li>
        
        <!-- Divider -->
        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin: 10px 0;"></li>
        
        <!-- TRANSAKSI -->
        <li class="menu-item">
            <a href="index.php?page=buat_transaksi" class="menu-link <?php echo isActive('buat_transaksi', $current_page); ?>">
                <i class="fas fa-cash-register menu-icon"></i>
                <span>Transaksi Baru</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="index.php?page=list_transaksi" class="menu-link <?php echo isActive(['list_transaksi', 'detail_transaksi', 'struk_transaksi'], $current_page); ?>">
                <i class="fas fa-receipt menu-icon"></i>
                <span>Riwayat Transaksi</span>
            </a>
        </li>
        
        <!-- Divider -->
        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin: 10px 0;"></li>
        
        <!-- LAPORAN (Hanya untuk Admin) -->
        <?php if ($user_role == 'admin' || $user_role == 'kasir'): ?>
        <li class="menu-item">
            <a href="index.php?page=laporan_harian" class="menu-link <?php echo isActive('laporan_harian', $current_page); ?>">
                <i class="fas fa-chart-line menu-icon"></i>
                <span>Laporan Harian</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="index.php?page=laporan_bulanan" class="menu-link <?php echo isActive('laporan_bulanan', $current_page); ?>">
                <i class="fas fa-calendar-alt menu-icon"></i>
                <span>Laporan Bulanan</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="index.php?page=laporan_stok" class="menu-link <?php echo isActive('laporan_stok', $current_page); ?>">
                <i class="fas fa-warehouse menu-icon"></i>
                <span>Laporan Stok</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="index.php?page=laporan_menu" class="menu-link <?php echo isActive('laporan_menu', $current_page); ?>">
                <i class="fas fa-chart-pie menu-icon"></i>
                <span>Laporan Menu</span>
            </a>
        </li>
        <?php endif; ?>
        
        <!-- Divider -->
        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin: 10px 0;"></li>
        
        <!-- USER INFO (di bawah) -->
        <li class="menu-item" style="margin-top: auto; padding: 15px 20px; background-color: rgba(255,255,255,0.05); border-radius: 8px; margin: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 16px;">
                    <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                </div>
                <div>
                    <div style="font-size: 13px; font-weight: 600; color: white;">
                        <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>
                    </div>
                    <div style="font-size: 11px; color: #d1d5db;">
                        <?php 
                        switch($_SESSION['role']) {
                            case 'admin': echo 'Administrator'; break;
                            case 'kasir': echo 'Kasir'; break;
                            default: echo 'Karyawan';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </li>
    </ul>
</aside>

<style>
/* Styling tambahan untuk sidebar */
.sidebar {
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,0.2) transparent;
}

.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar::-webkit-scrollbar-thumb {
    background-color: rgba(255,255,255,0.2);
    border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background-color: rgba(255,255,255,0.3);
}

/* Animation untuk menu */
.menu-link {
    transition: all 0.3s ease;
}

.menu-link:hover {
    padding-left: 25px;
}

.menu-link.active {
    padding-left: 16px;
}

/* Mobile Toggle */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        z-index: 99;
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
}
</style>

<script>
// Toggle sidebar untuk mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('active');
}

// Close sidebar saat klik di luar (mobile)
document.addEventListener('click', function(event) {
    const sidebar = document.querySelector('.sidebar');
    const toggleBtn = document.querySelector('[onclick="toggleSidebar()"]');
    
    if (window.innerWidth <= 768) {
        if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    }
});
</script>