<?php
include 'config.php';
if(session_status()===PHP_SESSION_NONE){
    session_start();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<script>alert('Iklan tidak ditemukan!');window.location='index.php';</script>";
    exit;
}

try {
    // Ambil data iklan menggunakan PDO
    $sql = "SELECT ads.*, categories.name AS category_name, users.name AS user_name, users.whatsapp
            FROM ads
            JOIN categories ON ads.category_id = categories.id
            JOIN users ON ads.user_id = users.id
            WHERE ads.id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $ad = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ad) {
        echo "<script>alert('Iklan tidak ditemukan!');window.location='index.php';</script>";
        exit;
    }

    // Ambil gambar iklan menggunakan PDO
    $img_stmt = $db->prepare("SELECT image_path FROM ad_images WHERE ad_id = :ad_id LIMIT 1");
    $img_stmt->bindParam(':ad_id', $id, PDO::PARAM_INT);
    $img_stmt->execute();
    $img_row = $img_stmt->fetch(PDO::FETCH_ASSOC);
    $image_path = $img_row ? 'uploads/' . $img_row['image_path'] : 'assets/images/noimage.png';
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ad['title'] ?? '') ?> - CLONE OLX</title>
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

        /* Main Content */
        .detail-section {
            padding: 80px 0 60px;
            min-height: calc(100vh - 76px);
        }

        .detail-container {
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            max-width: 1200px;
            margin: 0 auto;
            border: 1px solid var(--border-color);
        }

        .detail-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .detail-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .detail-header .meta {
            opacity: 0.9;
            font-size: 1rem;
        }

        .detail-body {
            display: flex;
            flex-wrap: wrap;
        }

        .detail-image {
            flex: 1;
            min-width: 400px;
            max-width: 600px;
            padding: 30px;
            background: var(--accent-color);
        }

        .detail-image img {
            width: 100%;
            height: auto;
            border-radius: 16px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            object-fit: cover;
            max-height: 500px;
        }

        .detail-image:hover img {
            transform: scale(1.02);
            box-shadow: var(--shadow-lg);
        }

        .detail-info {
            flex: 1;
            min-width: 400px;
            padding: 30px;
            display: flex;
            flex-direction: column;
        }

        .price-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
            text-align: center;
            border: 2px solid rgba(102, 126, 234, 0.2);
        }

        .price {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin: 0;
            line-height: 1;
        }

        .location-section {
            background: var(--accent-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary-color);
        }

        .location-section i {
            color: var(--primary-color);
            margin-right: 10px;
        }

        .description-section {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            flex: 1;
        }

        .description-section h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }

        .description-content {
            line-height: 1.8;
            color: var(--text-dark);
            font-size: 1rem;
        }

        .seller-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid var(--border-color);
        }

        .seller-section h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }

        .seller-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .seller-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .seller-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1.1rem;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: auto;
        }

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
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-whatsapp {
            background: #25D366;
            color: white;
        }

        .btn-whatsapp:hover {
            background: #128C7E;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.3);
        }

        .btn-secondary {
            background: var(--text-light);
            color: white;
        }

        .btn-secondary:hover {
            background: var(--text-dark);
            transform: translateY(-2px);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .detail-body {
                flex-direction: column;
            }
            
            .detail-image,
            .detail-info {
                min-width: 100%;
            }
            
            .detail-image {
                padding: 20px;
            }
            
            .detail-info {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .detail-section {
                padding: 60px 0 40px;
            }
            
            .detail-header {
                padding: 20px;
            }
            
            .detail-header h1 {
                font-size: 1.5rem;
            }
            
            .price {
                font-size: 2rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .detail-header h1 {
                font-size: 1.3rem;
            }
            
            .price {
                font-size: 1.8rem;
            }
            
            .detail-image,
            .detail-info {
                padding: 15px;
            }
            
            .price-section,
            .location-section,
            .description-section,
            .seller-section {
                padding: 15px;
                margin-bottom: 15px;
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
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="my_ads.php">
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
                    <?php else: ?>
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
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <section class="detail-section">
        <div class="container">
            <div class="detail-container">
                <!-- Header -->
                <div class="detail-header">
                    <h1><?= htmlspecialchars($ad['title'] ?? '') ?></h1>
                    <div class="meta">
                        <i class="bi bi-tags"></i> <?= htmlspecialchars($ad['category_name'] ?? '') ?>
                    </div>
                </div>

                <!-- Body -->
                <div class="detail-body">
                    <!-- Image Section -->
                    <div class="detail-image">
                        <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($ad['title'] ?? '') ?>">
                    </div>

                    <!-- Info Section -->
                    <div class="detail-info">
                        <!-- Price Section -->
                        <div class="price-section">
                            <div class="price">Rp <?= number_format($ad['price'], 0, ',', '.') ?></div>
                        </div>

                        <!-- Location Section -->
                        <div class="location-section">
                            <i class="bi bi-geo-alt"></i>
                            <?= htmlspecialchars($ad['location'] ?? '') ?>
                        </div>

                        <!-- Description Section -->
                        <div class="description-section">
                            <h3><i class="bi bi-text-paragraph"></i> Deskripsi</h3>
                            <div class="description-content">
                                <?= nl2br(htmlspecialchars($ad['description'] ?? '')) ?>
                            </div>
                        </div>

                        <!-- Seller Section -->
                        <div class="seller-section">
                            <h3><i class="bi bi-person"></i> Informasi Penjual</h3>
                            <div class="seller-info">
                                <div class="seller-avatar">
                                    <?= strtoupper(substr($ad['user_name'], 0, 1)) ?>
                                </div>
                                <div class="seller-name">
                                    <?= htmlspecialchars($ad['user_name'] ?? '') ?>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $ad['user_id']): ?>
                            <div class="action-buttons">
                                <?php if ($ad['whatsapp']): ?>
                                    <a href="https://wa.me/62<?= ltrim(preg_replace('/[^0-9]/', '', $ad['whatsapp']), '0') ?>?text=Halo%20saya%20tertarik%20dengan%20iklan%20Anda%20di%20CLONE%20OLX"
                                       target="_blank"
                                       class="btn btn-whatsapp">
                                        <i class="bi bi-whatsapp"></i>
                                        Hubungi via WhatsApp
                                    </a>
                                <?php endif; ?>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i>
                                    Kembali ke Beranda
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="action-buttons">
                                <a href="login.php" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Login untuk Hubungi Penjual
                                </a>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i>
                                    Kembali ke Beranda
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>