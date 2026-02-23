<?php
/**
 * Login Page
 * CLONE OLX Project
 */

// Include configuration
require_once 'config.php';

// Check if user is already logged in
// if (isLoggedIn()) {
//     redirect('index.php');
// }

// Initialize variables
$errors = [];
$success = false;

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and clean input data
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']) ? 1 : 0;
    
    // Validation
    if (empty($email)) {
        $errors[] = 'Email harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email maksimal 100 karakter';
    }
    
    if (empty($password)) {
        $errors[] = 'Password harus diisi';
    } elseif (strlen($password) > 255) {
        $errors[] = 'Password terlalu panjang';
    }
    
    // If no errors, proceed with login
    if (empty($errors)) {
        try {
            // Initialize User class
            $user = new User($db);
            
            // Attempt login
            $userData = $user->login($email, $password);
            
            if ($userData) {
                // Set session variables
                $_SESSION['user_id'] = $userData['id'];
                $_SESSION['user_name'] = $userData['name'];
                $_SESSION['user_email'] = $userData['email'];
                $_SESSION['logged_in'] = true;
                $_SESSION['login_time'] = time();
                
                // Handle remember me
                if ($remember) {
                    // Set remember me cookie (30 days)
                    $remember_token = bin2hex(random_bytes(32));
                    $expiry = time() + (30 * 24 * 60 * 60);
                    setcookie('remember_token', $remember_token, $expiry, '/', '', false, true);
                    
                    // Store token in database (you might want to add a remember_token field to users table)
                    // For now, we'll just store in session
                    $_SESSION['remember_token'] = $remember_token;
                }
                
                $success = true;
                
                // Redirect to dashboard after 2 seconds
                header('refresh:2;url=index.php');
                
            } else {
                $errors[] = 'Email atau password salah. Silakan coba lagi.';
            }
            
        } catch (Exception $e) {
            $errors[] = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - CLONE OLX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        .login-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-right {
            padding: 60px 40px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .feature-item i {
            font-size: 1.5rem;
            margin-right: 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        .social-login-btn {
            border: 1px solid #dee2e6;
            background: white;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .social-login-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .divider {
            text-align: center;
            position: relative;
            margin: 25px 0;
        }
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #dee2e6;
        }
        .divider span {
            background: white;
            padding: 0 15px;
            position: relative;
            color: #6c757d;
        }
        .input-group-text {
            background: transparent;
            border-right: none;
        }
        .form-control.with-icon {
            border-left: none;
        }
        .form-control.with-icon:focus {
            border-left: none;
        }
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        .back-to-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .back-to-home:hover {
            color: white;
            transform: translateX(-5px);
        }
        @media (max-width: 768px) {
            .login-left {
                display: none;
            }
            .login-right {
                padding: 40px 30px;
            }
            .login-card {
                margin: 0 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-shop"></i> CLONE OLX
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ads.php"><i class="bi bi-grid"></i> Semua Iklan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="post_ad.php"><i class="bi bi-plus-circle"></i> Pasang Iklan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php"><i class="bi bi-person-plus"></i> Daftar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <div class="login-container">
        <a href="index.php" class="back-to-home">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
        
        <div class="login-card">
            <div class="row g-0">
                <!-- Left Side - Features -->
                <div class="col-lg-6">
                    <div class="login-left">
                        <h2 class="mb-4">Selamat Datang Kembali!</h2>
                        <p class="mb-4">Masuk ke akun CLONE OLX Anda untuk melanjutkan jual beli online dengan aman dan nyaman.</p>
                        
                        <div class="features-list">
                            <div class="feature-item">
                                <i class="bi bi-shield-check"></i>
                                <div>
                                    <h6 class="mb-1">Transaksi Aman</h6>
                                    <small>Sistem keamanan terjamin untuk melindungi data Anda</small>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-lightning-charge"></i>
                                <div>
                                    <h6 class="mb-1">Proses Cepat</h6>
                                    <small>Daftar dan pasang iklan dalam hitungan menit</small>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-people"></i>
                                <div>
                                    <h6 class="mb-1">Komunitas Besar</h6>
                                    <small>Bergabung dengan jutaan pengguna di Indonesia</small>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-headset"></i>
                                <div>
                                    <h6 class="mb-1">Support 24/7</h6>
                                    <small>Tim customer service siap membantu kapan saja</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <p class="mb-2">Belum punya akun?</p>
                            <a href="register.php" class="btn btn-light">
                                <i class="bi bi-person-plus"></i> Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Login Form -->
                <div class="col-lg-6">
                    <div class="login-right">
                        <h3 class="mb-4">Masuk ke Akun Anda</h3>
                        
                        <!-- Alert Messages -->
                        <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="bi bi-check-circle"></i> 
                                Login berhasil! Anda akan dialihkan ke dashboard...
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" class="form-control with-icon" id="email" name="email" 
                                           placeholder="nama@email.com" 
                                           value="<?php echo htmlspecialchars($email ?? ''); ?>" 
                                           maxlength="100" required>
                                </div>
                                <div class="form-text">Masukkan email yang terdaftar</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control with-icon" id="password" name="password" 
                                           placeholder="Masukkan password" 
                                           maxlength="255" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">Minimal 8 karakter</div>
                            </div>
                            
                            <div class="remember-forgot">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                                    <label class="form-check-label" for="remember">
                                        Ingat saya
                                    </label>
                                </div>
                                <a href="forgot_password.php" class="text-decoration-none">Lupa password?</a>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-3" <?php echo $success ? 'disabled' : ''; ?>>
                                <i class="bi bi-box-arrow-in-right"></i> <?php echo $success ? 'Masuk...' : 'Masuk'; ?>
                            </button>
                        </form>
                        
                        <div class="divider">
                            <span>atau masuk dengan</span>
                        </div>
                        
                        <!-- Social Login -->
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <button class="social-login-btn w-100" onclick="socialLogin('google')">
                                    <i class="bi bi-google text-danger"></i> Google
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="social-login-btn w-100" onclick="socialLogin('facebook')">
                                    <i class="bi bi-facebook text-primary"></i> Facebook
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">Belum punya akun? <a href="register.php" class="text-decoration-none fw-bold">Daftar sekarang</a></p>
                        </div>
                        
                        <!-- Security Info -->
                        <div class="mt-4 p-3 bg-light rounded">
                            <small class="text-muted">
                                <i class="bi bi-shield-check"></i> 
                                Data Anda aman dan terenkripsi. Kami tidak pernah membagikan informasi pribadi Anda.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>CLONE OLX</h5>
                    <p>Platform jual beli online terpercaya di Indonesia</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2024 CLONE OLX. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        // Real-time email validation
        document.getElementById('email').addEventListener('blur', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && (!emailRegex.test(email) || email.length > 100)) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        // Password validation
        document.getElementById('password').addEventListener('blur', function() {
            const password = this.value;
            if (password && password.length > 255) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        // Social login function
        function socialLogin(provider) {
            // For demo purposes, show message
            alert(`Login dengan ${provider} akan segera tersedia`);
            
            // In real implementation, this would redirect to OAuth provider
            // Example for Google:
            // window.location.href = '/auth/google';
            
            // Example for Facebook:
            // window.location.href = '/auth/facebook';
        }

        // Add input animations
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('shadow-sm');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('shadow-sm');
            });
        });

        // Check for remembered email on page load
        window.addEventListener('DOMContentLoaded', function() {
            const rememberedEmail = localStorage.getItem('rememberedEmail');
            if (rememberedEmail) {
                document.getElementById('email').value = rememberedEmail;
                document.getElementById('remember').checked = true;
            }
        });

        // Remember email functionality
        document.getElementById('remember').addEventListener('change', function() {
            const email = document.getElementById('email').value;
            if (this.checked && email) {
                localStorage.setItem('rememberedEmail', email);
            } else {
                localStorage.removeItem('rememberedEmail');
            }
        });

        // Auto-hide success message after redirect
        <?php if ($success): ?>
        setTimeout(function() {
            // This will be handled by the meta refresh
        }, 2000);
        <?php endif; ?>
    </script>

        // Social login function
        function socialLogin(provider) {
            // For demo purposes, show message
            alert(`Login dengan ${provider} akan segera tersedia`);
            
            // In real implementation, this would redirect to OAuth provider
            // Example for Google:
            // window.location.href = '/auth/google';
            
            // Example for Facebook:
            // window.location.href = '/auth/facebook';
        }

        // Add input animations
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('shadow-sm');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('shadow-sm');
            });
        });

        // Check for remembered email on page load
        window.addEventListener('DOMContentLoaded', function() {
            const rememberedEmail = localStorage.getItem('rememberedEmail');
            if (rememberedEmail) {
                document.getElementById('email').value = rememberedEmail;
                document.getElementById('remember').checked = true;
            }
        });

        // Remember email functionality
        document.getElementById('remember').addEventListener('change', function() {
            const email = document.getElementById('email').value;
            if (this.checked && email) {
                localStorage.setItem('rememberedEmail', email);
            } else {
                localStorage.removeItem('rememberedEmail');
            }
        });

        // Auto-hide success message after redirect
        <?php if ($success): ?>
        setTimeout(function() {
            // This will be handled by the meta refresh
        }, 2000);
        <?php endif; ?>

        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>
