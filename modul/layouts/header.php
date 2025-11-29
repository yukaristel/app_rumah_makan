<?php
/**
 * ============================================
 * HEADER LAYOUT
 * ============================================
 * Menampilkan header/navbar aplikasi
 */

// Ambil data user dari session
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$nama_lengkap = $_SESSION['nama_lengkap'];
$role = $_SESSION['role'];

// Ambil initial nama untuk avatar
$initial = strtoupper(substr($nama_lengkap, 0, 1));

// Format role untuk ditampilkan
$role_display = '';
switch($role) {
    case 'admin':
        $role_display = 'Administrator';
        break;
    case 'kasir':
        $role_display = 'Kasir';
        break;
    case 'karyawan':
        $role_display = 'Karyawan';
        break;
    default:
        $role_display = 'User';
}

// Ambil notifikasi stok menipis (opsional)
$query_stok_menipis = "SELECT COUNT(*) as total FROM bahan_baku WHERE stok_tersedia < stok_minimum";
$result_stok = fetchOne($query_stok_menipis);
$stok_menipis = $result_stok['total'];
?>

<header class="header">
    <nav class="navbar">
        <!-- Toggle Sidebar Button (untuk mobile) -->
        <button class="btn btn-secondary btn-sm no-print" onclick="toggleSidebar()" style="margin-right: 15px;">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Brand/Logo -->
        <div class="navbar-brand">
            <i class="fas fa-utensils"></i> Rumah Makan
        </div>
        
        <!-- Right Side Items -->
        <div class="navbar-user">
            <!-- Notifikasi Stok (opsional) -->
            <?php if ($stok_menipis > 0): ?>
            <a href="index.php?page=list_bahan" class="no-print" title="Ada bahan baku yang stok menipis">
                <div style="position: relative;">
                    <i class="fas fa-bell" style="font-size: 20px; color: var(--warning-color);"></i>
                    <span style="position: absolute; top: -5px; right: -5px; background: var(--danger-color); color: white; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: bold;">
                        <?php echo $stok_menipis; ?>
                    </span>
                </div>
            </a>
            <?php endif; ?>
            
            <!-- User Info -->
            <div class="user-info no-print">
                <div class="user-avatar"><?php echo $initial; ?></div>
                <div>
                    <div style="font-weight: 600; font-size: 14px;"><?php echo htmlspecialchars($nama_lengkap); ?></div>
                    <div style="font-size: 12px; color: #6b7280;"><?php echo $role_display; ?></div>
                </div>
            </div>
            
            <!-- Logout Button -->
            <a href="index.php?page=logout" class="btn btn-danger btn-sm no-print" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>
</header>

<style>
/* Additional styles untuk header yang lebih responsive */
@media (max-width: 768px) {
    .navbar-brand {
        font-size: 16px;
    }
    
    .user-info > div:last-child {
        display: none;
    }
    
    .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
    }
}
</style>