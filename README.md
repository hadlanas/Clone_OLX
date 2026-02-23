# CLONE OLX - Documentation

## 📋 Project Overview

CLONE OLX adalah aplikasi web marketplace sederhana yang dikembangkan dengan PHP dan MySQL, mengimplementasikan fitur-fitur dasar platform jual-beli online dengan desain modern dan responsive menggunakan Bootstrap 5.

## 🛠️ Teknologi yang Digunakan

### Backend
- **PHP 8.0+**
- **MySQL/MariaDB**
- **PDO (PHP Data Objects)** untuk database operations
- **Session Management** untuk user authentication

### Frontend
- **Bootstrap 5.3.0** - CSS Framework
- **Bootstrap Icons 1.11.0** - Icon library
- **Vanilla JavaScript** untuk interaktivitas
- **CSS3** dengan custom properties dan gradients

### Development Tools
- **XAMPP** sebagai local development server
- **phpMyAdmin** untuk database management

## 📁 Struktur Project

```
CLONE_OLX/
├── config.php              # Konfigurasi database dan session
├── index.php               # Halaman utama (landing page)
├── login.php               # Halaman login user
├── register.php            # Halaman registrasi user
├── logout.php              # Proses logout
├── profile.php             # Edit profil user
├── post_ad.php             # Form pasang iklan
├── post-process.php        # Proses penyimpanan iklan
├── detail.php              # Halaman detail iklan
├── my_ads.php              # Daftar iklan user
├── edit_ad.php             # Edit iklan
├── delete_ad.php           # Hapus iklan
├── uploads/                # Folder untuk upload gambar
└── README.md               # Dokumentasi project
```

## 🗄️ Database Schema

### Table: users
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### Table: categories
```sql
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### Table: ads
```sql
CREATE TABLE ads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    location VARCHAR(100) NOT NULL,
    whatsapp VARCHAR(20),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
```

### Table: ad_images
```sql
CREATE TABLE ad_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ad_id) REFERENCES ads(id) ON DELETE CASCADE
);
```

## 🔧 Konfigurasi Awal

### 1. Database Setup
```sql
-- Buat database
CREATE DATABASE kf_olx;

-- Import schema atau jalankan SQL queries di atas
```

### 2. Konfigurasi File
Edit `config.php` sesuai environment:
```php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'kf_olx');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application settings
define('APP_NAME', 'CLONE OLX');
define('APP_URL', 'http://localhost/CLONE_OLX');
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
```

### 3. Folder Permissions
Pastikan folder `uploads/` memiliki write permissions:
```bash
chmod 755 uploads/
```

## 🚀 Fitur-Fitur Utama

### 🔐 User Management
- **Registrasi** dengan validasi email dan password
- **Login** dengan session management
- **Edit Profil** (nama, email, password)
- **Logout** dengan session cleanup
- **Avatar** otomatis dari inisial nama

### 📦 Iklan Management
- **Pasang Iklan** dengan upload gambar
- **Edit Iklan** dengan form validation
- **Hapus Iklan** dengan image cleanup
- **Daftar Iklan** user (my ads)
- **Detail Iklan** dengan informasi lengkap

### 🔍 Search & Filter
- **Search** berdasarkan judul iklan
- **Filter** berdasarkan kategori
- **Filter** berdasarkan lokasi
- **Pagination** untuk hasil pencarian

### 📱 Responsive Design
- **Mobile-first** approach
- **Bootstrap 5** grid system
- **Touch-friendly** interface
- **Progressive enhancement**

## 🎨 Design System

### Color Scheme
- **Primary**: #667eea (Blue-purple gradient)
- **Secondary**: #764ba2 (Deep purple)
- **Accent**: #f8f9fa (Light gray)
- **Text Dark**: #2c3e50
- **Text Light**: #6c757d
- **Border**: #dee2e6

### Typography
- **Font Family**: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif
- **Font Weights**: 400 (regular), 500 (medium), 600 (semibold), 700 (bold)
- **Font Sizes**: 0.85rem - 2rem dengan responsive scaling

### Components
- **Cards** dengan rounded corners (12px - 20px)
- **Buttons** dengan gradient backgrounds
- **Forms** dengan modern styling
- **Navigation** dengan dropdown user menu
- **Alerts** dengan gradient backgrounds

## 🔒 Security Features

### Input Validation
- **XSS Prevention** dengan `htmlspecialchars()`
- **SQL Injection Prevention** dengan PDO prepared statements
- **Email Validation** dengan PHP filter
- **Input Sanitization** untuk semua user data

### Authentication & Authorization
- **Password Hashing** dengan `password_hash()`
- **Session Management** dengan secure settings
- **Access Control** untuk protected pages
- **CSRF Protection** melalui session validation

### File Upload Security
- **File Type Validation** (images only)
- **File Size Limit** (5MB max)
- **Secure File Naming** dengan `uniqid()`
- **Upload Path Validation**

## 📱 Responsive Breakpoints

- **Desktop**: 992px+ (Full layout)
- **Tablet**: 768px - 992px (Reduced padding)
- **Mobile**: 576px - 768px (Stacked layout)
- **Small Mobile**: <576px (Optimized controls)

## 🔄 User Flow

### Registration Flow
1. User mengakses `register.php`
2. Mengisi form registrasi (nama, email, password)
3. System melakukan validasi
4. Data disimpan ke database
5. Redirect ke halaman login

### Login Flow
1. User mengakses `login.php`
2. Memasukkan email dan password
3. System verifikasi credentials
4. Session dibuat
5. Redirect ke halaman utama

### Ad Posting Flow
1. User login dan klik "Pasang Iklan"
2. Mengisi form iklan (judul, kategori, harga, dll)
3. Upload gambar (opsional)
4. System validasi dan simpan data
5. Redirect ke halaman "Iklan Saya"

## 🐛 Troubleshooting

### Common Issues

#### 1. Session Errors
**Problem**: `Warning: session_start(): Cannot send session cache limiter`
**Solution**: Pastikan `session_start()` hanya dipanggil sekali di `config.php`

#### 2. Database Connection
**Problem**: `Connection failed: Access denied for user`
**Solution**: Periksa kredensial database di `config.php`

#### 3. Upload Issues
**Problem**: Gambar tidak terupload
**Solution**: Periksa permissions folder `uploads/` dan PHP settings

#### 4. htmlspecialchars() Warnings
**Problem**: `Passing null to parameter`
**Solution**: Gunakan null coalescing operator `?? ''`

### Debug Mode
Aktifkan error reporting di `config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Developer Information
- **Project Name**: CLONE OLX
- **Version**: 1.0.0
- **PHP Version**: 8.0+
- **MySQL Version**: 5.7+ / MariaDB 10.2+

**Note**: Project ini dikembangkan untuk tujuan pembelajaran dan demonstrasi implementasi aplikasi web marketplace sederhana. Untuk production use, disarankan untuk melakukan security audit dan implementasi fitur-fitur tambahan sesuai kebutuhan bisnis.
