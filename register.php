<?php
/**
 * Registration Page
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

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and clean input data
    $name = cleanInput($_POST['name'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $whatsapp = cleanInput($_POST['whatsapp'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $terms = isset($_POST['terms']) ? 1 : 0;
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Nama harus diisi';
    } elseif (strlen($name) < 2) {
        $errors[] = 'Nama minimal 2 karakter';
    } elseif (strlen($name) > 100) {
        $errors[] = 'Nama maksimal 100 karakter';
    }
    
    if (empty($email)) {
        $errors[] = 'Email harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email maksimal 100 karakter';
    }
    
    if (empty($whatsapp)) {
        $errors[] = 'Nomor whatsapp harus diisi';
    } elseif (strlen($whatsapp) < 10) {
        $errors[] = 'Nomor whatsapp minimal 10 digit';
    } elseif (strlen($whatsapp) > 15) {
        $errors[] = 'Nomor whatsapp maksimal 15 digit';
    }
    
    if (empty($password)) {
        $errors[] = 'Password harus diisi';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter';
    } elseif (strlen($password) > 255) {
        $errors[] = 'Password maksimal 255 karakter';
    }
    
    if (empty($confirmPassword)) {
        $errors[] = 'Konfirmasi password harus diisi';
    } elseif ($password !== $confirmPassword) {
        $errors[] = 'Password dan konfirmasi password tidak cocok';
    }
    
    if (!$terms) {
        $errors[] = 'Anda harus menyetujui syarat dan ketentuan';
    }
    
    // If no errors, proceed with registration
    if (empty($errors)) {
        try {
            // Initialize User class
            $user = new User($db);
            
            // Check if email already exists
            if ($user->emailExists($email)) {
                $errors[] = 'Email sudah terdaftar. Silakan gunakan email lain.';
            } else {
                // Create user
                if ($user->create($name, $email, $whatsapp, $password)) {
                    $success = true;
                    
                    // Auto-login after successful registration
                    $userData = $user->login($email, $password);
                    if ($userData) {
                        $_SESSION['user_id'] = $userData['id'];
                        $_SESSION['user_name'] = $userData['name'];
                        $_SESSION['user_email'] = $userData['email'];
                        $_SESSION['logged_in'] = true;
                        
                        // Redirect to dashboard after 2 seconds
                        header('refresh:2;url=login.php');
                    }
                } else {
                    $errors[] = 'Terjadi kesalahan. Silakan coba lagi.';
                }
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
    <title>Daftar - CLONE OLX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .register-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
        }
        .register-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .register-right {
            padding: 40px;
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
        .password-strength {
            height: 5px;
            border-radius: 3px;
            margin-top: 5px;
            transition: all 0.3s ease;
        }
        .strength-weak { background-color: #dc3545; width: 33%; }
        .strength-medium { background-color: #ffc107; width: 66%; }
        .strength-strong { background-color: #28a745; width: 100%; }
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
        .terms-checkbox {
            font-size: 0.9rem;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        @media (max-width: 768px) {
            .register-left {
                display: none;
            }
            .register-right {
                padding: 30px 20px;
            }
            .register-card {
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
                        <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="register.php"><i class="bi bi-person-plus"></i> Daftar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Register Section -->
    <div class="register-container">
        <a href="index.php" class="back-to-home">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
        
        <div class="register-card">
            <div class="row g-0">
                <!-- Left Side - Benefits -->
                <div class="col-lg-6">
                    <div class="register-left">
                        <h2 class="mb-4">Bergabung dengan CLONE OLX</h2>
                        <p class="mb-4">Daftar sekarang dan nikmati kemudahan jual beli online dengan jutaan pengguna di seluruh Indonesia.</p>
                        
                        <div class="benefits-list">
                            <div class="feature-item">
                                <i class="bi bi-gift"></i>
                                <div>
                                    <h6 class="mb-1">Daftar Gratis</h6>
                                    <small>Tidak ada biaya pendaftaran, mulai jual beli sekarang</small>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-bag-check"></i>
                                <div>
                                    <h6 class="mb-1">Pasang Iklan Unlimited</h6>
                                    <small>Posting iklan sebanyak yang Anda butuhkan</small>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-people"></i>
                                <div>
                                    <h6 class="mb-1">Jangkauan Luas</h6>
                                    <small>Temukan pembeli dari seluruh Indonesia</small>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-shield-check"></i>
                                <div>
                                    <h6 class="mb-1">Keamanan Terjamin</h6>
                                    <small>Sistem verifikasi dan perlindungan data pribadi</small>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-headset"></i>
                                <div>
                                    <h6 class="mb-1">Support 24/7</h6>
                                    <small>Bantuan profesional kapan saja Anda butuhkan</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <p class="mb-2">Sudah punya akun?</p>
                            <a href="login.php" class="btn btn-light">
                                <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Register Form -->
                <div class="col-lg-6">
                    <div class="register-right">
                        <h3 class="mb-4">Buat Akun Baru</h3>
                        
                        <!-- Alert Messages -->
                        <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="bi bi-check-circle"></i> 
                                Pendaftaran berhasil! Anda akan dialihkan ke halaman utama...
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
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" class="form-control with-icon" id="name" name="name" 
                                           placeholder="Masukkan nama lengkap Anda" 
                                           value="<?php echo htmlspecialchars($name ?? ''); ?>" 
                                           maxlength="100" required>
                                </div>
                                <div class="form-text">Nama lengkap Anda (2-100 karakter)</div>
                            </div>
                            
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
                                <div class="form-text">Email akan digunakan untuk login dan verifikasi</div>
                            </div>

                             <div class="mb-3">
                                <label for="whatsapp" class="form-label">No Whatsapp <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-whatsapp"></i>
                                    </span>
                                    <input type="text" class="form-control with-icon" id="whatsapp" name="whatsapp" 
                                           placeholder="081234567890" 
                                           value="<?php echo htmlspecialchars($whatsapp ?? ''); ?>" 
                                           maxlength="15" required>
                                </div>
                                <div class="form-text">Nomor whatsapp Anda (10-15 digit)</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control with-icon" id="password" name="password" 
                                           placeholder="Minimal 8 karakter" 
                                           maxlength="255" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="password-strength" id="passwordStrength"></div>
                                <div class="form-text">Gunakan kombinasi huruf, angka, dan simbol (8-255 karakter)</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input type="password" class="form-control with-icon" id="confirmPassword" name="confirmPassword" 
                                           placeholder="Ulangi password" 
                                           maxlength="255" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">Masukkan password yang sama untuk konfirmasi</div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required>
                                    <label class="form-check-label terms-checkbox" for="terms">
                                        Saya setuju dengan <a href="#" class="text-decoration-none">Syarat & Ketentuan</a> 
                                        dan <a href="#" class="text-decoration-none">Kebijakan Privasi</a> CLONE OLX
                                    </label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-3" <?php echo $success ? 'disabled' : ''; ?>>
                                <i class="bi bi-person-plus"></i> <?php echo $success ? 'Mendaftar...' : 'Daftar Sekarang'; ?>
                            </button>
                        </form>
                        
                        <div class="divider">
                            <span>atau daftar dengan</span>
                        </div>
                        
                        <!-- Social Register -->
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <button class="social-login-btn w-100" onclick="socialRegister('google')">
                                    <i class="bi bi-google text-danger"></i> Google
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="social-login-btn w-100" onclick="socialRegister('facebook')">
                                    <i class="bi bi-facebook text-primary"></i> Facebook
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold">Masuk sekarang</a></p>
                        </div>
                        
                        <!-- Security Info -->
                        <div class="mt-4 p-3 bg-light rounded">
                            <small class="text-muted">
                                <i class="bi bi-shield-check"></i> 
                                Data Anda aman dan terenkripsi. Kami tidak pernah membagikan informasi pribadi Anda kepada pihak ketiga.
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

        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const confirmPasswordInput = document.getElementById('confirmPassword');
            const icon = this.querySelector('i');
            
            if (confirmPasswordInput.type === 'password') {
                confirmPasswordInput.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                confirmPasswordInput.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            strengthBar.className = 'password-strength';
            if (password.length > 0) {
                if (strength <= 1) {
                    strengthBar.classList.add('strength-weak');
                } else if (strength === 2) {
                    strengthBar.classList.add('strength-medium');
                } else {
                    strengthBar.classList.add('strength-strong');
                }
            }
        });

        // Form validation and submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const location = document.getElementById('location').value;
            const terms = document.getElementById('terms').checked;
            
            // Basic validation
            if (!firstName || !lastName || !email || !phone || !password || !confirmPassword || !location) {
                showAlert('Silakan lengkapi semua field', 'danger');
                return;
            }
            
            // Name validation
            if (firstName.length < 2 || lastName.length < 2) {
                showAlert('Nama minimal 2 karakter', 'danger');
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showAlert('Format email tidak valid', 'danger');
                return;
            }
            
            // Phone validation
            const phoneRegex = /^[0-9+\-\s()]+$/;
            if (!phoneRegex.test(phone) || phone.length < 10) {
                showAlert('Nomor telepon tidak valid', 'danger');
                return;
            }
            
            // Password validation
            if (password.length < 8) {
                showAlert('Password minimal 8 karakter', 'danger');
                return;
            }
            
            if (password !== confirmPassword) {
                showAlert('Password dan konfirmasi password tidak cocok', 'danger');
                return;
            }
            
            // Terms validation
            if (!terms) {
                showAlert('Anda harus menyetujui syarat dan ketentuan', 'danger');
                return;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mendaftar...';
            submitBtn.disabled = true;
            
            // Simulate API call (replace with actual API call)
            setTimeout(() => {
                // For demo purposes, we'll just show success
                // In real implementation, this would be an actual API call
                console.log('Register attempt:', {
                    name: firstName + ' ' + lastName,
                    email,
                    phone,
                    password,
                    location,
                    terms
                });
                
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Show success message
                showAlert('Pendaftaran berhasil! Mengalihkan ke halaman login...', 'success');
                
                // Redirect to login after successful registration
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
                
            }, 2000);
        });

        // Show alert function
        function showAlert(message, type) {
            // Remove existing alerts
            const existingAlerts = document.querySelectorAll('.alert');
            existingAlerts.forEach(alert => alert.remove());
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> 
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Update error message if danger alert
            if (type === 'danger') {
                document.getElementById('errorMessage').textContent = message;
            }
            
            // Insert after form
            const form = document.getElementById('registerForm');
            form.parentNode.insertBefore(alertDiv, form.nextSibling);
            
            // Auto dismiss after 5 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 5000);
        }

        // Social register function
        function socialRegister(provider) {
            // For demo purposes, show message
            alert(`Daftar dengan ${provider} akan segera tersedia`);
            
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
        });
        
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        // Show success message
        showAlert('Pendaftaran berhasil! Mengalihkan ke halaman login...', 'success');
        
        // Redirect to login after successful registration
        setTimeout(() => {
            window.location.href = 'login.php';
        // Auto-hide success message after redirect
        <?php if ($success): ?>
        setTimeout(function() {
            // This will be handled by the meta refresh
        }, 2000);
        <?php endif; ?>
    </script>
</body>
</html>
