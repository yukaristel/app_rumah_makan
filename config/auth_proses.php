<?php
/**
 * ============================================
 * AUTH PROCESS
 * ============================================
 * Menangani proses login dan logout
 */

session_start();
require_once 'database.php';

// Ambil action yang diminta
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'login':
        handleLogin();
        break;
    
    case 'logout':
        handleLogout();
        break;
    
    default:
        header('Location: ../index.php?page=login');
        exit();
}

/**
 * Handle Login Process
 */
function handleLogin() {
    // Validasi input
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        $_SESSION['error'] = 'Username dan password harus diisi!';
        header('Location: ../index.php?page=login');
        exit();
    }
    
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $remember = isset($_POST['remember']);
    
    // Validasi tidak boleh kosong
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = 'Username dan password tidak boleh kosong!';
        header('Location: ../index.php?page=login');
        exit();
    }
    
    // Cari user di database
    $username_escaped = escape($username);
    $password_escaped = escape($password);
    $query = "SELECT * FROM users WHERE username = '$username_escaped' AND password = '$password_escaped' LIMIT 1";
    $user = fetchOne($query);
    
    // Cek apakah user ditemukan
    if (!$user) {
        $_SESSION['error'] = 'Username atau password salah!';
        header('Location: ../index.php?page=login');
        exit();
    }
    
    // Login berhasil - Buat session
    session_regenerate_id(true); // Regenerate untuk keamanan
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
    
    // Set cookie remember me (opsional)
    if ($remember) {
        $remember_token = bin2hex(random_bytes(32));
        setcookie('remember_token', $remember_token, time() + (86400 * 30), '/'); // 30 hari
        
        // TODO: Simpan token ke database jika diperlukan
        // UPDATE users SET remember_token = '$remember_token' WHERE id = {$user['id']}
    }
    
    // Log aktivitas (opsional)
    logLoginActivity($user['id'], 'login', 'User login ke sistem');
    
    // Redirect ke dashboard
    $_SESSION['success'] = 'Selamat datang, ' . $user['nama_lengkap'] . '!';
    header('Location: ../index.php?page=dashboard');
    exit();
}

/**
 * Handle Logout Process
 */
function handleLogout() {
    // Log aktivitas sebelum logout (opsional)
    if (isset($_SESSION['user_id'])) {
        logLoginActivity($_SESSION['user_id'], 'logout', 'User logout dari sistem');
    }
    
    // Hapus remember me cookie
    if (isset($_COOKIE['remember_token'])) {
        setcookie('remember_token', '', time() - 3600, '/');
    }
    
    // Unset semua session variables
    $_SESSION = [];
    
    // Destroy session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destroy session
    session_destroy();
    
    // Redirect ke login
    session_start(); // Start lagi untuk set message
    $_SESSION['success'] = 'Anda telah berhasil logout.';
    header('Location: ../index.php?page=login');
    exit();
}

/**
 * Log aktivitas login/logout (opsional)
 * Bisa disimpan ke database jika diperlukan
 */
function logLoginActivity($user_id, $action, $description) {
    // TODO: Implementasi jika diperlukan
    // Buat tabel user_logs dulu:
    // CREATE TABLE user_logs (
    //     id INT PRIMARY KEY AUTO_INCREMENT,
    //     user_id INT,
    //     action VARCHAR(50),
    //     description TEXT,
    //     ip_address VARCHAR(50),
    //     user_agent TEXT,
    //     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    // );
    
    // $ip = $_SERVER['REMOTE_ADDR'];
    // $user_agent = $_SERVER['HTTP_USER_AGENT'];
    // $query = "INSERT INTO user_logs (user_id, action, description, ip_address, user_agent) 
    //           VALUES ($user_id, '$action', '$description', '$ip', '$user_agent')";
    // query($query);
}
?>