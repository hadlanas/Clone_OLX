<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

try {
    // Ambil data user saat ini
    $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "<script>alert('User tidak ditemukan.');window.location='index.php';</script>";
        exit;
    }

    // Proses update jika form disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validasi input
        if (empty($name) || empty($email)) {
            $error_message = "Nama dan email harus diisi!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Format email tidak valid!";
        } elseif (strlen($name) < 3) {
            $error_message = "Nama minimal 3 karakter!";
        } elseif (strlen($name) > 100) {
            $error_message = "Nama maksimal 100 karakter!";
        } else {
            // Cek apakah email sudah digunakan oleh user lain
            $email_check = $db->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
            $email_check->bindParam(':email', $email);
            $email_check->bindParam(':id', $user_id, PDO::PARAM_INT);
            $email_check->execute();
            
            if ($email_check->fetch()) {
                $error_message = "Email sudah digunakan oleh user lain!";
            } else {
                // Update data dasar (nama dan email)
                $update_stmt = $db->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
                $update_stmt->bindParam(':name', $name);
                $update_stmt->bindParam(':email', $email);
                $update_stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
                
                if ($update_stmt->execute()) {
                    // Update session name
                    $_SESSION['user_name'] = $name;
                    
                    // Jika ingin mengubah password
                    if (!empty($current_password)) {
                        if (empty($new_password) || empty($confirm_password)) {
                            $error_message = "Password baru dan konfirmasi harus diisi!";
                        } elseif (strlen($new_password) < 6) {
                            $error_message = "Password baru minimal 6 karakter!";
                        } elseif ($new_password !== $confirm_password) {
                            $error_message = "Password baru dan konfirmasi tidak cocok!";
                        } elseif (!password_verify($current_password, $user['password'])) {
                            $error_message = "Password saat ini salah!";
                        } else {
                            // Update password
                            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                            $password_stmt = $db->prepare("UPDATE users SET password = :password WHERE id = :id");
                            $password_stmt->bindParam(':password', $hashed_password);
                            $password_stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
                            
                            if ($password_stmt->execute()) {
                                $success_message = "Profil dan password berhasil diperbarui!";
                            } else {
                                $error_message = "Gagal memperbarui password!";
                            }
                        }
                    } else {
                        $success_message = "Profil berhasil diperbarui!";
                    }
                } else {
                    $error_message = "Gagal memperbarui profil!";
                }
            }
        }
    }

} catch(PDOException $e) {
    $error_message = "Terjadi kesalahan: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - CLONE OLX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f8f9fa;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
            --border-color: #dee2e6;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
            --shadow-md: 0 8px 25px rgba(0,0,0,0.12);
            --shadow-lg: 0 15px 35px rgba(0,0,0,0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }

        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            box-shadow: var(--shadow-md);
            padding: 1rem 0;
            transition: var(--transition);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            transition: var(--transition);
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            margin: 0 0.25rem;
            transition: var(--transition);
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-1px);
        }

        .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #ffffff !important;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ffffff 0%, rgba(255,255,255,0.8) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-weight: 700;
            font-size: 0.9rem;
            border: 2px solid rgba(255,255,255,0.3);
            transition: var(--transition);
        }

        .user-avatar:hover {
            transform: scale(1.1);
            border-color: rgba(255,255,255,0.6);
        }

        /* Main Content */
        .profile-section {
            padding: 80px 0 60px;
            min-height: calc(100vh - 76px);
        }

        .profile-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .profile-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .profile-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .profile-body {
            padding: 40px;
        }

        /* Profile Info Card */
        .profile-info-card {
            background: var(--accent-color);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 2rem;
            margin: 0 auto 15px;
            box-shadow: var(--shadow-md);
        }

        .profile-info h3 {
            color: var(--text-dark);
            margin-bottom: 5px;
            font-size: 1.3rem;
        }

        .profile-info p {
            color: var(--text-light);
            margin: 0;
            font-size: 0.95rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.95rem;
        }

        .form-control {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: var(--transition);
            background: #ffffff;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
            outline: none;
        }

        .form-control:hover {
            border-color: #adb5bd;
        }

        /* Password Section */
        .password-section {
            background: #fff8f8;
            border: 2px solid #ffe0e0;
            border-radius: 15px;
            padding: 25px;
            margin-top: 30px;
        }

        .password-section h4 {
            color: #dc3545;
            margin-bottom: 20px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .password-help {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-top: 5px;
        }

        /* Alert Styles */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.2);
        }

        /* Buttons */
        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: none;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            width: 100%;
            justify-content: center;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: var(--text-light);
            color: white;
        }

        .btn-secondary:hover {
            background: var(--text-dark);
            transform: translateY(-2px);
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-group .btn-secondary {
            flex: 1;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .profile-section {
                padding: 60px 0 40px;
            }
            
            .profile-body {
                padding: 30px;
            }
        }

        @media (max-width: 768px) {
            .profile-section {
                padding: 50px 0 30px;
            }
            
            .profile-header {
                padding: 20px;
            }
            
            .profile-header h1 {
                font-size: 1.5rem;
            }
            
            .profile-body {
                padding: 20px;
            }
            
            .btn-group {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .profile-section {
                padding: 40px 0 20px;
            }
            
            .profile-header {
                padding: 15px;
            }
            
            .profile-header h1 {
                font-size: 1.3rem;
            }
            
            .profile-body {
                padding: 15px;
            }
            
            .form-control {
                padding: 10px 14px;
                font-size: 0.95rem;
            }
            
            .btn {
                padding: 10px 20px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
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
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="post_ad.php">
                            <i class="bi bi-plus-circle"></i> Pasang Iklan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_ads.php">
                            <i class="bi bi-list-ul"></i> Iklan Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">
                            <i class="bi bi-person"></i> Profil
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                <?= strtoupper(substr($_SESSION['user_name'] ?? '', 0, 1)) ?>
                            </div>
                            <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="bi bi-person"></i> Profil
                            </a></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <section class="profile-section">
        <div class="container">
            <div class="profile-container">
                <!-- Header -->
                <div class="profile-header">
                    <h1><i class="bi bi-person-gear"></i> Edit Profil</h1>
                    <p>Kelola informasi profil dan keamanan akun Anda</p>
                </div>

                <!-- Body -->
                <div class="profile-body">
                    <?php if ($success_message): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> <?= htmlspecialchars($success_message) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error_message) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Profile Info Card -->
                    <div class="profile-info-card">
                        <div class="profile-avatar">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                        <div class="profile-info">
                            <h3><?= htmlspecialchars($user['name']) ?></h3>
                            <p><?= htmlspecialchars($user['email']) ?></p>
                            <p class="text-muted">
                                <small><i class="bi bi-calendar"></i> Bergabung sejak <?= date('d M Y', strtotime($user['created_at'])) ?></small>
                            </p>
                        </div>
                    </div>

                    <!-- Edit Form -->
                    <form method="POST" action="">
                        <!-- Basic Information -->
                        <div class="form-group">
                            <label class="form-label" for="name">
                                <i class="bi bi-person"></i> Nama Lengkap
                            </label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($user['name']) ?>" required
                                   minlength="3" maxlength="100">
                            <small class="password-help">Nama akan ditampilkan di iklan Anda</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">
                                <i class="bi bi-envelope"></i> Email Address
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                            <small class="password-help">Email digunakan untuk login dan notifikasi</small>
                        </div>

                        <!-- Password Section -->
                        <div class="password-section">
                            <h4><i class="bi bi-shield-lock"></i> Ubah Password</h4>
                            <p class="password-help">Kosongkan jika tidak ingin mengubah password</p>

                            <div class="form-group">
                                <label class="form-label" for="current_password">
                                    <i class="bi bi-key"></i> Password Saat Ini
                                </label>
                                <input type="password" class="form-control" id="current_password" name="current_password">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="new_password">
                                    <i class="bi bi-lock"></i> Password Baru
                                </label>
                                <input type="password" class="form-control" id="new_password" name="new_password" 
                                       minlength="6">
                                <small class="password-help">Minimal 6 karakter</small>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="confirm_password">
                                    <i class="bi bi-lock-fill"></i> Konfirmasi Password Baru
                                </label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Simpan Perubahan
                            </button>
                            <a href="my_ads.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (newPassword && confirmPassword && newPassword !== confirmPassword) {
                this.setCustomValidity('Password tidak cocok!');
            } else {
                this.setCustomValidity('');
            }
        });

        document.getElementById('new_password').addEventListener('input', function() {
            const confirmPassword = document.getElementById('confirm_password');
            if (confirmPassword.value) {
                confirmPassword.dispatchEvent(new Event('input'));
            }
        });

        // Show/hide password functionality
        function togglePassword(inputId, buttonId) {
            const input = document.getElementById(inputId);
            const button = document.getElementById(buttonId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // Add toggle buttons to password fields
        document.addEventListener('DOMContentLoaded', function() {
            const passwordFields = [
                { id: 'current_password', buttonId: 'toggle_current' },
                { id: 'new_password', buttonId: 'toggle_new' },
                { id: 'confirm_password', buttonId: 'toggle_confirm' }
            ];

            passwordFields.forEach(field => {
                const input = document.getElementById(field.id);
                const wrapper = input.parentElement;
                
                // Create toggle button
                const toggleBtn = document.createElement('button');
                toggleBtn.type = 'button';
                toggleBtn.id = field.buttonId;
                toggleBtn.className = 'btn btn-outline-secondary position-absolute end-0 top-50 translate-middle-y me-2';
                toggleBtn.style = 'border-radius: 0 12px 12px 0; z-index: 10;';
                toggleBtn.innerHTML = '<i class="bi bi-eye"></i>';
                toggleBtn.onclick = () => togglePassword(field.id, field.buttonId);
                
                // Make input position relative
                wrapper.style.position = 'relative';
                wrapper.appendChild(toggleBtn);
            });
        });
    </script>
</body>
</html>
