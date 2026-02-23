<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

try {
    // Ambil data iklan menggunakan PDO
    $stmt = $db->prepare("SELECT * FROM ads WHERE id = :id AND user_id = :user_id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $ad = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ad) {
        echo "<script>alert('Iklan tidak ditemukan atau Anda tidak berhak mengedit.');window.location='my_ads.php';</script>";
        exit;
    }

    // Proses update jika form disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'];
        $category_id = $_POST['category_id'];
        $price = $_POST['price'];
        $location = $_POST['location'];
        $description = $_POST['description'];

        // Mulai transaksi
        $db->beginTransaction();

        try {
            // Update data iklan
            $update_stmt = $db->prepare("UPDATE ads SET title = :title, category_id = :category_id, 
                                         price = :price, location = :location, description = :description 
                                         WHERE id = :id AND user_id = :user_id");
            
            $update_stmt->bindParam(':title', $title);
            $update_stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
            $update_stmt->bindParam(':price', $price);
            $update_stmt->bindParam(':location', $location);
            $update_stmt->bindParam(':description', $description);
            $update_stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $update_stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $update_stmt->execute();

            // Jika ada upload gambar baru
            if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = uniqid().'.'.$ext;
                $upload_path = 'uploads/'.$filename;
                
                if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    // Hapus gambar lama (opsional)
                    $img_stmt = $db->prepare("SELECT image_path FROM ad_images WHERE ad_id = :ad_id LIMIT 1");
                    $img_stmt->bindParam(':ad_id', $id, PDO::PARAM_INT);
                    $img_stmt->execute();
                    $old_img = $img_stmt->fetch(PDO::FETCH_COLUMN);
                    
                    if($old_img && file_exists('uploads/'.$old_img)) {
                        unlink('uploads/'.$old_img);
                    }
                    
                    // Update gambar
                    $update_img_stmt = $db->prepare("UPDATE ad_images SET image_path = :image_path WHERE ad_id = :ad_id");
                    $update_img_stmt->bindParam(':image_path', $filename);
                    $update_img_stmt->bindParam(':ad_id', $id, PDO::PARAM_INT);
                    $update_img_stmt->execute();
                }
            }

            // Commit transaksi
            $db->commit();
            echo "<script>alert('Iklan berhasil diupdate!');window.location='my_ads.php';</script>";
            exit;

        } catch(PDOException $e) {
            // Rollback jika terjadi error
            $db->rollBack();
            echo "<script>alert('Gagal mengupdate iklan: ".addslashes($e->getMessage())."');</script>";
        }
    }

    // Ambil kategori
    $cats_stmt = $db->query("SELECT * FROM categories");
    $categories = $cats_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    echo "<script>alert('Terjadi kesalahan: ".addslashes($e->getMessage())."');</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Iklan - CLONE OLX</title>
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
        .edit-section {
            padding: 80px 0 60px;
            min-height: calc(100vh - 76px);
        }

        .edit-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .edit-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .edit-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .edit-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .edit-body {
            padding: 40px;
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

        .form-control, .form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: var(--transition);
            background: #ffffff;
            width: 100%;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
            outline: none;
        }

        .form-control:hover, .form-select:hover {
            border-color: #adb5bd;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        /* File Upload */
        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-upload input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 20px;
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            background: var(--accent-color);
            cursor: pointer;
            transition: var(--transition);
            color: var(--text-light);
        }

        .file-upload-label:hover {
            border-color: var(--primary-color);
            background: rgba(102, 126, 234, 0.05);
            color: var(--primary-color);
        }

        .file-upload.has-file .file-upload-label {
            border-color: #28a745;
            background: rgba(40, 167, 69, 0.05);
            color: #28a745;
        }

        /* Current Image Preview */
        .current-image {
            margin-bottom: 20px;
            text-align: center;
        }

        .current-image img {
            max-width: 200px;
            max-height: 150px;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }

        .current-image p {
            margin-top: 10px;
            color: var(--text-light);
            font-size: 0.9rem;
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
            .edit-section {
                padding: 60px 0 40px;
            }
            
            .edit-body {
                padding: 30px;
            }
        }

        @media (max-width: 768px) {
            .edit-section {
                padding: 50px 0 30px;
            }
            
            .edit-header {
                padding: 20px;
            }
            
            .edit-header h1 {
                font-size: 1.5rem;
            }
            
            .edit-body {
                padding: 20px;
            }
            
            .btn-group {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .edit-header h1 {
                font-size: 1.3rem;
            }
            
            .edit-body {
                padding: 15px;
            }
            
            .form-control, .form-select {
                padding: 10px 14px;
            }
        }

        /* Loading Animation */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .loading {
            animation: pulse 1.5s infinite;
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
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
                        <a class="nav-link" href="post_ad.php">
                            <i class="bi bi-plus-circle"></i> Pasang Iklan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="my_ads.php">
                            <i class="bi bi-list-ul"></i> Iklan Saya
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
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
    <section class="edit-section">
        <div class="container">
            <div class="edit-container">
                <!-- Header -->
                <div class="edit-header">
                    <h1><i class="bi bi-pencil"></i> Edit Iklan</h1>
                    <p>Perbarui informasi iklan Anda</p>
                </div>

                <!-- Body -->
                <div class="edit-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <!-- Current Image Preview -->
                        <div class="current-image">
                            <?php
                            $img_stmt = $db->prepare("SELECT image_path FROM ad_images WHERE ad_id = :ad_id LIMIT 1");
                            $img_stmt->bindParam(':ad_id', $id, PDO::PARAM_INT);
                            $img_stmt->execute();
                            $current_img = $img_stmt->fetch(PDO::FETCH_COLUMN);
                            ?>
                            <?php if ($current_img): ?>
                                <img src="uploads/<?= htmlspecialchars($current_img) ?>" alt="Current Image">
                                <p><i class="bi bi-image"></i> Gambar saat ini</p>
                            <?php else: ?>
                                <img src="https://placehold.co/200x150/667eea/fff?text=No+Image" alt="No Image">
                                <p><i class="bi bi-image"></i> Belum ada gambar</p>
                            <?php endif; ?>
                        </div>

                        <!-- Form Fields -->
                        <div class="form-group">
                            <label class="form-label" for="title">
                                <i class="bi bi-type"></i> Judul Iklan
                            </label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?= htmlspecialchars($ad['title'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="category_id">
                                <i class="bi bi-tags"></i> Kategori
                            </label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $ad['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="price">
                                <i class="bi bi-currency-dollar"></i> Harga
                            </label>
                            <input type="number" class="form-control" id="price" name="price" 
                                   value="<?= htmlspecialchars($ad['price'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="location">
                                <i class="bi bi-geo-alt"></i> Lokasi
                            </label>
                            <input type="text" class="form-control" id="location" name="location" 
                                   value="<?= htmlspecialchars($ad['location'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="description">
                                <i class="bi bi-text-paragraph"></i> Deskripsi
                            </label>
                            <textarea class="form-control" id="description" name="description" required><?= htmlspecialchars($ad['description'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-camera"></i> Ganti Foto Produk (opsional)
                            </label>
                            <div class="file-upload" id="fileUpload">
                                <input type="file" name="image" accept="image/*" id="imageInput">
                                <label for="imageInput" class="file-upload-label">
                                    <i class="bi bi-cloud-upload"></i>
                                    <span>Klik untuk memilih gambar baru</span>
                                </label>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Iklan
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File upload preview
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const fileUpload = document.getElementById('fileUpload');
            const label = fileUpload.querySelector('.file-upload-label span');
            
            if (e.target.files.length > 0) {
                const fileName = e.target.files[0].name;
                label.textContent = `File selected: ${fileName}`;
                fileUpload.classList.add('has-file');
            } else {
                label.textContent = 'Klik untuk memilih gambar baru';
                fileUpload.classList.remove('has-file');
            }
        });
    </script>
</body>
</html>