<?php
// config/config.php
session_start();

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'tekabe_generation');
define('DB_USER', 'root');
define('DB_PASS', ''); // <-- isi sesuai environment

// URL root (sesuaikan jika diletakkan di subfolder, mis "/tekabe-generation/")
// define('BASE_URL', '/');
define('BASE_URL', '/tekabe-generation/');


define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');

function getPDO(){
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // In production, don't echo error. For dev, uncomment:
            // echo "DB Error: " . $e->getMessage();
            die("Database connection failed.");
        }
    }
    return $pdo;
}

function isLoggedIn(){
    return isset($_SESSION['admin_id']);
}

function requireLogin(){
    if(!isLoggedIn()){
        header('Location: ' . BASE_URL . 'signin.php');
        exit;
    }
}
