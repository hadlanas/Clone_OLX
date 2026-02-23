<?php
/**
 * Database Configuration File
 * CLONE OLX Project
 * Uses PDO for database connections
 */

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

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Start session
session_start();

/**
 * Database class for PDO connections
 */
class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $conn;
    
    /**
     * Get database connection
     * @return PDO
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Set PDO attributes
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}

/**
 * User class for user operations
 */
class User {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Create new user
     * @param string $name
     * @param string $email
     * @param string $whatsapp
     * @param string $password
     * @return bool
     */
    public function create($name, $email, $whatsapp, $password) {
        try {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $query = "INSERT INTO users (name, email, whatsapp, password) VALUES (:name, :email, :whatsapp, :password)";
            $stmt = $this->conn->prepare($query);
            
            // Bind parameters
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':whatsapp', $whatsapp);
            $stmt->bindParam(':password', $hashed_password);
            
            return $stmt->execute();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * User login
     * @param string $email
     * @param string $password
     * @return array|false
     */
    public function login($email, $password) {
        try {
            $query = "SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Remove password from returned data
                unset($user['password']);
                return $user;
            }
            
            return false;
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Get user by ID
     * @param int $user_id
     * @return array|false
     */
    public function getById($user_id) {
        try {
            $query = "SELECT id, name, email, created_at FROM users WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Check if email exists
     * @param string $email
     * @return bool
     */
    public function emailExists($email) {
        try {
            $query = "SELECT id FROM users WHERE email = :email LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            return $stmt->rowCount() > 0;
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Update user profile
     * @param int $user_id
     * @param string $name
     * @param string $email
     * @return bool
     */
    public function update($user_id, $name, $email) {
        try {
            $query = "UPDATE users SET name = :name, email = :email WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $user_id);
            
            return $stmt->execute();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
}

/**
 * Category class for category operations
 */
class Category {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Get all categories
     * @return array
     */
    public function getAll() {
        try {
            $query = "SELECT * FROM categories ORDER BY name ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return [];
        }
    }
    
    /**
     * Get category by ID
     * @param int $category_id
     * @return array|false
     */
    public function getById($category_id) {
        try {
            $query = "SELECT * FROM categories WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $category_id);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Create new category
     * @param string $name
     * @param string $icon
     * @return bool
     */
    public function create($name, $icon = '') {
        try {
            $query = "INSERT INTO categories (name, icon) VALUES (:name, :icon)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':icon', $icon);
            
            return $stmt->execute();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
}

/**
 * Ad class for advertisement operations
 */
class Ad {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Create new ad
     * @param int $user_id
     * @param int $category_id
     * @param string $title
     * @param string $description
     * @param float $price
     * @param string $location
     * @return bool|string
     */
    public function create($user_id, $category_id, $title, $description, $price, $location) {
        try {
            $query = "INSERT INTO ads (user_id, category_id, title, description, price, location) 
                      VALUES (:user_id, :category_id, :title, :description, :price, :location)";
            $stmt = $this->conn->prepare($query);
            
            // Bind parameters
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':location', $location);
            
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            
            return false;
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Get ad by ID with user and category info
     * @param int $ad_id
     * @return array|false
     */
    public function getById($ad_id) {
        try {
            $query = "SELECT a.*, u.name as user_name, c.name as category_name 
                      FROM ads a 
                      LEFT JOIN users u ON a.user_id = u.id 
                      LEFT JOIN categories c ON a.category_id = c.id 
                      WHERE a.id = :id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $ad_id);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Get all ads with pagination
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAll($limit = 10, $offset = 0) {
        try {
            $query = "SELECT a.*, u.name as user_name, c.name as category_name 
                      FROM ads a 
                      LEFT JOIN users u ON a.user_id = u.id 
                      LEFT JOIN categories c ON a.category_id = c.id 
                      ORDER BY a.created_at DESC 
                      LIMIT :limit OFFSET :offset";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return [];
        }
    }
    
    /**
     * Get ads by user
     * @param int $user_id
     * @return array
     */
    public function getByUser($user_id) {
        try {
            $query = "SELECT a.*, c.name as category_name 
                      FROM ads a 
                      LEFT JOIN categories c ON a.category_id = c.id 
                      WHERE a.user_id = :user_id 
                      ORDER BY a.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return [];
        }
    }
    
    /**
     * Get ads by category
     * @param int $category_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getByCategory($category_id, $limit = 10, $offset = 0) {
        try {
            $query = "SELECT a.*, u.name as user_name 
                      FROM ads a 
                      LEFT JOIN users u ON a.user_id = u.id 
                      WHERE a.category_id = :category_id 
                      ORDER BY a.created_at DESC 
                      LIMIT :limit OFFSET :offset";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return [];
        }
    }
    
    /**
     * Search ads
     * @param string $keyword
     * @param int $category_id
     * @param string $location
     * @return array
     */
    public function search($keyword = '', $category_id = 0, $location = '') {
        try {
            $query = "SELECT a.*, u.name as user_name, c.name as category_name 
                      FROM ads a 
                      LEFT JOIN users u ON a.user_id = u.id 
                      LEFT JOIN categories c ON a.category_id = c.id 
                      WHERE 1=1";
            
            $params = [];
            
            if (!empty($keyword)) {
                $query .= " AND (a.title LIKE :keyword OR a.description LIKE :keyword)";
                $keyword_param = '%' . $keyword . '%';
                $params[':keyword'] = $keyword_param;
            }
            
            if ($category_id > 0) {
                $query .= " AND a.category_id = :category_id";
                $params[':category_id'] = $category_id;
            }
            
            if (!empty($location)) {
                $query .= " AND a.location LIKE :location";
                $location_param = '%' . $location . '%';
                $params[':location'] = $location_param;
            }
            
            $query .= " ORDER BY a.created_at DESC";
            
            $stmt = $this->conn->prepare($query);
            
            foreach ($params as $key => $value) {
                $stmt->bindParam($key, $value);
            }
            
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return [];
        }
    }
    
    /**
     * Update ad
     * @param int $ad_id
     * @param int $category_id
     * @param string $title
     * @param string $description
     * @param float $price
     * @param string $location
     * @return bool
     */
    public function update($ad_id, $category_id, $title, $description, $price, $location) {
        try {
            $query = "UPDATE ads SET category_id = :category_id, title = :title, 
                      description = :description, price = :price, location = :location 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':location', $location);
            $stmt->bindParam(':id', $ad_id);
            
            return $stmt->execute();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Delete ad
     * @param int $ad_id
     * @return bool
     */
    public function delete($ad_id) {
        try {
            $query = "DELETE FROM ads WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $ad_id);
            
            return $stmt->execute();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
}

/**
 * AdImage class for ad image operations
 */
class AdImage {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Add image to ad
     * @param int $ad_id
     * @param string $image_path
     * @return bool|string
     */
    public function create($ad_id, $image_path) {
        try {
            $query = "INSERT INTO ad_images (ad_id, image_path) VALUES (:ad_id, :image_path)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':ad_id', $ad_id);
            $stmt->bindParam(':image_path', $image_path);
            
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            
            return false;
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Get images by ad ID
     * @param int $ad_id
     * @return array
     */
    public function getByAdId($ad_id) {
        try {
            $query = "SELECT * FROM ad_images WHERE ad_id = :ad_id ORDER BY id ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':ad_id', $ad_id);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return [];
        }
    }
    
    /**
     * Delete image
     * @param int $image_id
     * @return bool
     */
    public function delete($image_id) {
        try {
            $query = "DELETE FROM ad_images WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $image_id);
            
            return $stmt->execute();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * Delete all images for an ad
     * @param int $ad_id
     * @return bool
     */
    public function deleteByAdId($ad_id) {
        try {
            $query = "DELETE FROM ad_images WHERE ad_id = :ad_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':ad_id', $ad_id);
            
            return $stmt->execute();
            
        } catch(PDOException $exception) {
            echo "Error: " . $exception->getMessage();
            return false;
        }
    }
}

/**
 * Helper functions
 */

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 * @return int|null
 */
function getCurrentUserId() {
    return isLoggedIn() ? $_SESSION['user_id'] : null;
}

/**
 * Get current user data
 * @return array|null
 */
function getCurrentUser() {
    if (isLoggedIn()) {
        $database = new Database();
        $db = $database->getConnection();
        $user = new User($db);
        return $user->getCurrentUser();
    }
    return null;
}

/**
 * Redirect to URL
 * @param string $url
 * @return void
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Clean input data
 * @param string $data
 * @return string
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Generate random string
 * @param int $length
 * @return string
 */
function generateRandomString($length = 10) {
    return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
}

/**
 * Format price to Rupiah
 * @param float $price
 * @return string
 */
function formatPrice($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

/**
 * Format date
 * @param string $date
 * @return string
 */
function formatDate($date) {
    return date('d M Y H:i', strtotime($date));
}

/**
 * Time ago function
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'Baru saja';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' menit yang lalu';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' jam yang lalu';
    } elseif ($diff < 2592000) {
        return floor($diff / 86400) . ' hari yang lalu';
    } else {
        return date('d M Y', $time);
    }
}

/**
 * Create upload directory if not exists
 * @return void
 */
function ensureUploadDirectory() {
    if (!file_exists(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0777, true);
    }
}

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Ensure upload directory exists
ensureUploadDirectory();
?>
