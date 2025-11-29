<?php
/**
 * ============================================
 * LOGIN PAGE
 * ============================================
 * Halaman untuk login user
 */

// Jika ada notifikasi dari logout atau error
$error_message = isset($_SESSION['error']) ? $_SESSION['error'] : '';
$success_message = isset($_SESSION['success']) ? $_SESSION['success'] : '';

// Hapus notifikasi setelah ditampilkan
unset($_SESSION['error']);
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Rumah Makan</title>
    <link rel="stylesheet" href="style/css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Header -->
            <div class="login-header">
                <i class="fas fa-utensils" style="font-size: 48px; color: var(--primary-color); margin-bottom: 15px;"></i>
                <h1>Rumah Makan</h1>
                <p style="color: #6b7280; font-size: 14px;">Silakan login untuk melanjutkan</p>
            </div>
            
            <!-- Alert Messages -->
            <?php if ($error_message): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form action="config/auth_proses.php?action=login" method="POST" id="loginForm">
                <div class="form-group">
                    <label for="username" class="form-label required">Username</label>
                    <div style="position: relative;">
                        <i class="fas fa-user" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #6b7280;"></i>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            class="form-control" 
                            style="padding-left: 45px;"
                            placeholder="Masukkan username" 
                            required 
                            autofocus
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label required">Password</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #6b7280;"></i>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control" 
                            style="padding-left: 45px; padding-right: 45px;"
                            placeholder="Masukkan password" 
                            required
                        >
                        <i 
                            class="fas fa-eye" 
                            id="togglePassword" 
                            style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #6b7280; cursor: pointer;"
                            onclick="togglePasswordVisibility()"
                        ></i>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="remember" style="cursor: pointer;">
                        <span style="font-size: 14px; color: #6b7280;">Ingat saya</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 16px;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <!-- Demo Accounts Info -->
            <div style="margin-top: 25px; padding: 15px; background-color: var(--light-color); border-radius: 8px; border-left: 4px solid var(--primary-color);">
                <div style="font-weight: 600; margin-bottom: 10px; font-size: 13px;">
                    <i class="fas fa-info-circle"></i> Akun Demo:
                </div>
                <div style="font-size: 12px; color: #6b7280; line-height: 1.8;">
                    <strong>Admin:</strong> username: <code>admin</code> | password: <code>admin123</code><br>
                    <strong>Kasir:</strong> username: <code>kasir1</code> | password: <code>admin123</code>
                </div>
            </div>
            
            <!-- Footer -->
            <div style="text-align: center; margin-top: 25px; font-size: 12px; color: #6b7280;">
                &copy; <?php echo date('Y'); ?> Aplikasi Rumah Makan - PKL
            </div>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePassword');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!username || !password) {
                e.preventDefault();
                alert('Username dan password harus diisi!');
                return false;
            }
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            submitBtn.disabled = true;
        });
        
        // Auto hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.3s';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html>