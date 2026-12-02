<?php
/**
 * Vitora Holdings - Semester II Dynamic Web Application
 * Database Connection & Core Configuration
 * Sai Pali Institute of Technology & Management (SITM)
 * Student: Ajuna Emmanuel Praise | Semester: 2
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    // Set secure session cookie parameters
    session_set_cookie_params([
        'lifetime' => 86400, // 24 hours
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Environment Constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vitora_db');
define('DB_PORT', '3306');

define('SITE_NAME', 'Vitora Holdings');
define('SITE_TAGLINE', 'Building Lasting Value Across East Africa');
define('CONTACT_EMAIL', 'info@vitoraholdings.com');
define('ADMIN_EMAIL', 'admin@vitoraholdings.com');

// Google reCAPTCHA v3 Keys
// Replace with your live site & secret keys from Google reCAPTCHA Admin Console
define('RECAPTCHA_SITE_KEY', '6Le9ZjolAAAAAGM9vgnr7Eu-KiAjysg_xy7Muyse');
define('RECAPTCHA_SECRET_KEY', '');

// SMTP Configuration for PHPMailer (set SMTP_ENABLED to true with real Gmail App Password or Mailtrap credentials)
define('SMTP_ENABLED', false);
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM_EMAIL', 'no-reply@vitoraholdings.com');
define('SMTP_FROM_NAME', 'Vitora Holdings Web System');

// Database Connection via PDO
function getDBConnection() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // In development or local presentation, show graceful connection message
            error_log("Database connection failed: " . $e->getMessage());
            die("<div style='font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:24px;background:#fde8e8;border-left:5px solid #e02424;border-radius:6px;'>
                <h3 style='color:#9b1c1c;margin-top:0;'>Database Connection Error</h3>
                <p style='color:#333;font-size:14px;line-height:1.6;'>Could not connect to MySQL database <strong>" . htmlspecialchars(DB_NAME) . "</strong>.</p>
                <p style='color:#666;font-size:13px;'>Ensure MySQL service is running in XAMPP/WAMP, and import <code>database/vitora_db.sql</code> into phpMyAdmin.</p>
                <code style='display:block;background:#fff;padding:10px;border-radius:4px;font-size:12px;color:#c81e1e;'>" . htmlspecialchars($e->getMessage()) . "</code>
            </div>");
        }
    }
    return $pdo;
}

// Flash Message Helpers
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'danger', 'info', 'warning'
        'message' => $message
    ];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Authentication Helpers
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('warning', 'Please login to access your account dashboard.');
        header('Location: ../login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        setFlash('danger', 'Access denied. Administrator privileges required.');
        header('Location: ../login.php');
        exit;
    }
}

// Input Sanitization Helper (trim only; escape on output with htmlspecialchars)
function sanitizeInput($data) {
    return trim((string)$data);
}

// CSRF Protection Helpers
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

function verifyCsrfToken($token) {
    return !empty($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}
