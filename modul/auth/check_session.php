<?php
/**
 * ============================================
 * SESSION CHECKER
 * ============================================
 * File untuk mengecek session dan melindungi halaman
 * yang memerlukan autentikasi
 */

// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Fungsi untuk cek apakah user sudah login
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Fungsi untuk memaksa user login
 * Redirect ke halaman login jika belum login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Silakan login terlebih dahulu!';
        header('Location: index.php?page=login');
        exit();
    }
}

/**
 * Fungsi untuk cek role user
 * @param string|array $allowed_roles - Role yang diizinkan
 * @return bool
 */
function checkRole($allowed_roles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (is_array($allowed_roles)) {
        return in_array($_SESSION['role'], $allowed_roles);
    }
    
    return $_SESSION['role'] === $allowed_roles;
}

/**
 * Fungsi untuk memaksa role tertentu
 * Redirect jika role tidak sesuai
 * @param string|array $allowed_roles
 * @param string $redirect_page - Halaman redirect jika ditolak
 */
function requireRole($allowed_roles, $redirect_page = 'dashboard') {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Silakan login terlebih dahulu!';
        header('Location: index.php?page=login');
        exit();
    }
    
    if (!checkRole($allowed_roles)) {
        $_SESSION['error'] = 'Anda tidak memiliki akses ke halaman ini!';
        header('Location: index.php?page=' . $redirect_page);
        exit();
    }
}

/**
 * Fungsi untuk mendapatkan data user yang sedang login
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'nama_lengkap' => $_SESSION['nama_lengkap'],
        'role' => $_SESSION['role']
    ];
}

/**
 * Fungsi untuk cek timeout session (opsional)
 * @param int $timeout - Waktu timeout dalam detik (default: 3600 = 1 jam)
 */
function checkSessionTimeout($timeout = 3600) {
    if (isset($_SESSION['last_activity'])) {
        $elapsed_time = time() - $_SESSION['last_activity'];
        
        if ($elapsed_time > $timeout) {
            // Session timeout
            session_destroy();
            $_SESSION = [];
            $_SESSION['error'] = 'Session Anda telah berakhir. Silakan login kembali.';
            header('Location: index.php?page=login');
            exit();
        }
    }
    
    // Update waktu aktivitas terakhir
    $_SESSION['last_activity'] = time();
}

/**
 * Fungsi untuk membuat session login
 * @param array $user_data - Data user dari database
 */
function createLoginSession($user_data) {
    // Regenerate session ID untuk keamanan
    session_regenerate_id(true);
    
    // Set session data
    $_SESSION['user_id'] = $user_data['id'];
    $_SESSION['username'] = $user_data['username'];
    $_SESSION['nama_lengkap'] = $user_data['nama_lengkap'];
    $_SESSION['role'] = $user_data['role'];
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();
    
    // Set IP dan User Agent untuk keamanan tambahan (opsional)
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
}

/**
 * Fungsi untuk destroy session (logout)
 */
function destroyLoginSession() {
    // Unset semua session variables
    $_SESSION = [];
    
    // Destroy session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destroy session
    session_destroy();
}

/**
 * Fungsi untuk validasi session berdasarkan IP & User Agent
 * Mencegah session hijacking
 * @return bool
 */
function validateSession() {
    if (!isLoggedIn()) {
        return false;
    }
    
    // Cek IP Address (opsional, bisa dimatikan jika user sering ganti IP)
    // if (isset($_SESSION['ip_address']) && $_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
    //     destroyLoginSession();
    //     return false;
    // }
    
    // Cek User Agent
    if (isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
        destroyLoginSession();
        return false;
    }
    
    return true;
}

/**
 * Fungsi untuk log aktivitas user (opsional)
 * @param string $action - Aksi yang dilakukan
 * @param string $description - Deskripsi aksi
 */
function logUserActivity($action, $description = '') {
    if (!isLoggedIn()) {
        return;
    }
    
    // TODO: Simpan log ke database jika diperlukan
    // INSERT INTO user_logs (user_id, action, description, ip_address, created_at)
    // VALUES (?, ?, ?, ?, NOW())
}

// Auto check session timeout (uncomment jika ingin aktifkan)
// checkSessionTimeout(3600); // 1 jam
?>