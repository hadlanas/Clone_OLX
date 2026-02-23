<?php

include 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}
try {
    // Mengambil data kategori menggunakan PDO
    $stmt = $db->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasang Iklan - CLONE OLX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .post-ad-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 0;
        }
        .post-ad-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
        }
        .post-ad-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .post-ad-body {
            padding: 40px;
        }
        .form-control:focus, .form-select:focus {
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
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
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
        .preview-container {
            margin-top: 10px;
            display: none;
        }
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid #dee2e6;
        }
        .location-input-group {
            display: flex;
            gap: 10px;
        }
        .location-input-group .form-control {
            flex: 1;
        }
        .location-input-group .form-select {
            flex: 2;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        @media (max-width: 768px) {
            .post-ad-body {
                padding: 30px 20px;
            }
            .post-ad-card {
                margin: 0 15px;
            }
            .location-input-group {
                flex-direction: column;
                gap: 0;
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
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="post_ad.php">
                            <i class="bi bi-plus-circle"></i> Pasang Iklan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">
                            <i class="bi bi-person-plus"></i> Daftar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="post-ad-container">
        <div class="container">
            <div class="post-ad-card">
                <div class="post-ad-header">
                    <i class="bi bi-plus-circle display-4 mb-3"></i>
                    <h2 class="mb-0">Pasang Iklan Baru</h2>
                    <p class="mb-0 mt-2">Jual produk Anda dengan mudah dan cepat</p>
                </div>
                
                <div class="post-ad-body">
                    <form action="post_process.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="bi bi-type"></i> Judul Iklan <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-type"></i>
                                </span>
                                <input type="text" class="form-control with-icon" id="title" name="title" 
                                       placeholder="Masukkan judul iklan yang menarik" required>
                            </div>
                            <div class="form-text">Judul yang jelas akan menarik lebih banyak pembeli</div>
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label">
                                <i class="bi bi-tags"></i> Kategori <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-tags"></i>
                                </span>
                                <select class="form-select with-icon" id="category_id" name="category_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-text">Pilih kategori yang sesuai dengan produk Anda</div>
                        </div>

                        <div class="mb-4">
                            <label for="price" class="form-label">
                                <i class="bi bi-currency-dollar"></i> Harga <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-currency-dollar"></i>
                                </span>
                                <input type="number" class="form-control with-icon" id="price" name="price" 
                                       placeholder="0" min="0" step="0.01" required>
                            </div>
                            <div class="form-text">Masukkan harga yang wajar untuk produk Anda</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-geo-alt"></i> Lokasi <span class="text-danger">*</span>
                            </label>
                            <div class="location-input-group">
                                <select class="form-select" id="locationSelect" name="locationSelect">
                                    <option value="">Pilih Lokasi</option>
                                    <option value="DKI Jakarta">DKI Jakarta</option>
                                    <option value="Jawa Barat">Jawa Barat</option>
                                    <option value="Jawa Tengah">Jawa Tengah</option>
                                    <option value="Jawa Timur">Jawa Timur</option>
                                    <option value="Bali">Bali</option>
                                    <option value="Sumatera Utara">Sumatera Utara</option>
                                    <option value="Sumatera Barat">Sumatera Barat</option>
                                    <option value="Sulawesi Selatan">Sulawesi Selatan</option>
                                    <option value="Kalimantan Timur">Kalimantan Timur</option>
                                </select>
                                <input type="text" class="form-control" id="locationCustom" name="location" 
                                       placeholder="Atau ketik lokasi lainnya">
                            </div>
                            <div class="form-text">Pilih lokasi dari dropdown atau ketik lokasi lainnya</div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="bi bi-text-paragraph"></i> Deskripsi <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-text-paragraph"></i>
                                </span>
                                <textarea class="form-control with-icon" id="description" name="description" 
                                          rows="5" placeholder="Jelaskan kondisi, spesifikasi, dan keunggulan produk Anda" required></textarea>
                            </div>
                            <div class="form-text">Deskripsi yang detail akan membantu pembeli memahami produk Anda</div>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">
                                <i class="bi bi-image"></i> Foto Produk <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-image"></i>
                                </span>
                                <input type="file" class="form-control with-icon" id="image" name="image" 
                                       accept="image/*" required>
                            </div>
                            <div class="form-text">Upload foto yang jelas dan berkualitas baik (max 5MB)</div>
                            <div class="preview-container" id="previewContainer">
                                <img id="previewImage" class="preview-image" alt="Preview">
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-plus-circle"></i> Pasang Iklan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Image preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('previewContainer');
            const previewImage = document.getElementById('previewImage');
            
            if (file) {
                // Check file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file maksimal 5MB');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });

        // Location handling
        const locationSelect = document.getElementById('locationSelect');
        const locationCustom = document.getElementById('locationCustom');
        
        locationSelect.addEventListener('change', function() {
            if (this.value) {
                locationCustom.value = this.value;
                locationCustom.disabled = true;
            } else {
                locationCustom.disabled = false;
                locationCustom.value = '';
                locationCustom.focus();
            }
        });

        locationCustom.addEventListener('input', function() {
            if (this.value) {
                locationSelect.value = '';
            }
        });

        // Add input animations
        document.querySelectorAll('.form-control, .form-select').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('shadow-sm');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('shadow-sm');
            });
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const location = locationCustom.value.trim();
            
            if (!location) {
                e.preventDefault();
                alert('Silakan pilih atau masukkan lokasi');
                locationCustom.focus();
                return false;
            }
        });
    </script>
</body>
</html>

