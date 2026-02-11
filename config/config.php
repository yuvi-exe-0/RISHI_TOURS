<?php
/**
 * Rishi Tours & Travels - Configuration File
 * Version: 1.0
 * Single-File-Per-Page Architecture
 */

// Prevent direct access
if (!defined('RISHI_TOURS')) {
    define('RISHI_TOURS', true);
}

// ==============================================
// ENVIRONMENT CONFIGURATION
// ==============================================
// Set to 'production' when deploying to live server
define('ENVIRONMENT', 'development'); // development | production

// ==============================================
// ERROR REPORTING
// ==============================================
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/error.log');
}

// ==============================================
// DATABASE CONFIGURATION
// ==============================================
if (ENVIRONMENT === 'development') {
    // Local Development Settings
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'rishi_tours');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_CHARSET', 'utf8mb4');
} else {
    // Production Settings (Update with cPanel credentials)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'cpanel_user_rishi_tours');
    define('DB_USER', 'cpanel_user_dbuser');
    define('DB_PASS', 'your_secure_password_here');
    define('DB_CHARSET', 'utf8mb4');
}

// ==============================================
// SITE CONFIGURATION
// ==============================================
define('SITE_NAME', 'Rishi Tours & Travels');
define('SITE_TAGLINE', '17+ Years of Travel Excellence');
define('SITE_DESCRIPTION', 'Your trusted travel partner for exploring India. Curated tour packages, hotel bookings, and transport services.');

// Base URL Configuration
if (ENVIRONMENT === 'development') {
    define('BASE_URL', 'http://localhost/RISHI_TOURS_TRAVEL_AGENCY');
} else {
    define('BASE_URL', 'https://www.rishitours.com'); // Update with actual domain
}

define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOADS_URL', BASE_URL . '/uploads');

// ==============================================
// PATH CONSTANTS
// ==============================================
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('TEMPLATES_PATH', ROOT_PATH . '/templates');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// ==============================================
// COMPANY INFORMATION
// ==============================================
define('COMPANY_NAME', 'Rishi Tours & Travels');
define('COMPANY_PHONE', '+91-731-4567890');
define('COMPANY_EMAIL', 'info@rishitours.com');
define('COMPANY_ADDRESS', 'Shop No. 12, AB Road, Near Rajwada, Indore, Madhya Pradesh - 452001');
define('OFFICE_HOURS', 'Monday to Saturday: 9:00 AM - 7:00 PM, Sunday: Closed');

// ==============================================
// EMAIL CONFIGURATION (SMTP)
// ==============================================
define('SMTP_ENABLED', false); // Set to true when ready to use SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', ''); // Your email
define('SMTP_PASSWORD', ''); // Your email password or app password
define('SMTP_FROM_EMAIL', 'info@rishitours.com');
define('SMTP_FROM_NAME', 'Rishi Tours & Travels');
define('SMTP_ENCRYPTION', 'tls'); // tls | ssl

// ==============================================
// SOCIAL MEDIA LINKS
// ==============================================
define('FACEBOOK_URL', 'https://facebook.com/rishitours');
define('INSTAGRAM_URL', 'https://instagram.com/rishitours');
define('TWITTER_URL', 'https://twitter.com/rishitours');
define('YOUTUBE_URL', '');
define('LINKEDIN_URL', '');

// ==============================================
// SEO CONFIGURATION
// ==============================================
define('GOOGLE_ANALYTICS_ID', ''); // Add Google Analytics tracking ID
define('META_KEYWORDS', 'tour packages, travel agency, India tours, hotel booking, transport services, Agra tour, Taj Mahal, Golden Triangle');
define('META_DESCRIPTION', SITE_DESCRIPTION);

// ==============================================
// SESSION CONFIGURATION
// ==============================================
define('SESSION_TIMEOUT', 1800); // 30 minutes (in seconds)
define('SESSION_NAME', 'RISHI_TOURS_SESSION');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
    
    // Session timeout handler
    if (isset($_SESSION['LAST_ACTIVITY'])) {
        if (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT) {
            session_unset();
            session_destroy();
            session_start();
        }
    }
    $_SESSION['LAST_ACTIVITY'] = time();
}

// ==============================================
// SECURITY CONFIGURATION
// ==============================================
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes (in seconds)
define('PASSWORD_MIN_LENGTH', 8);
define('CSRF_TOKEN_NAME', 'csrf_token');

// ==============================================
// FILE UPLOAD CONFIGURATION
// ==============================================
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('UPLOAD_PATH_PACKAGES', UPLOADS_PATH . '/packages');
define('UPLOAD_PATH_HOTELS', UPLOADS_PATH . '/hotels');
define('UPLOAD_PATH_VEHICLES', UPLOADS_PATH . '/vehicles');
define('UPLOAD_PATH_GALLERY', UPLOADS_PATH . '/gallery');
define('UPLOAD_PATH_BANNERS', UPLOADS_PATH . '/banners');

// ==============================================
// PAGINATION SETTINGS
// ==============================================
define('ITEMS_PER_PAGE', 12);
define('PAGINATION_RANGE', 3);

// ==============================================
// BOOKING CONFIGURATION
// ==============================================
define('BOOKING_REFERENCE_PREFIX', 'RT');
define('INQUIRY_REFERENCE_PREFIX', 'INQ');

// ==============================================
// TIMEZONE
// ==============================================
date_default_timezone_set('Asia/Kolkata');

// ==============================================
// AUTO-LOAD REQUIRED FILES
// ==============================================
// These files will be available globally
require_once INCLUDES_PATH . '/db_helper.php';

// ==============================================
// GENERATE CSRF TOKEN
// ==============================================
if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
    $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
}

// ==============================================
// HELPER FUNCTIONS
// ==============================================

/**
 * Get setting value from database (cached in session)
 */
function get_setting($key, $default = '') {
    if (!isset($_SESSION['settings'])) {
        $_SESSION['settings'] = [];
    }
    
    if (isset($_SESSION['settings'][$key])) {
        return $_SESSION['settings'][$key];
    }
    
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1");
        $stmt->execute([$key]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $value = $result ? $result['setting_value'] : $default;
        $_SESSION['settings'][$key] = $value;
        
        return $value;
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    if (!headers_sent()) {
        header("Location: " . $url);
        exit();
    } else {
        echo "<script>window.location.href='" . $url . "';</script>";
        exit();
    }
}

/**
 * Flash message system
 */
function set_flash_message($message, $type = 'info') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type; // success, error, warning, info
}

function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

/**
 * Get current user data
 */
function get_current_user() {
    if (!is_logged_in()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'email' => $_SESSION['email'] ?? null,
        'full_name' => $_SESSION['full_name'] ?? null,
        'role' => $_SESSION['user_role'] ?? null,
    ];
}

/**
 * Sanitize output (prevent XSS)
 */
function clean_output($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize input
 */
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Format price in Indian rupees
 */
function format_price($amount) {
    return '₹' . number_format($amount, 2);
}

/**
 * Format date for display
 */
function format_date($date, $format = 'd M Y') {
    if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
        return '-';
    }
    return date($format, strtotime($date));
}

/**
 * Generate slug from string
 */
function generate_slug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

/**
 * Debug helper (only in development)
 */
function debug($data, $die = false) {
    if (ENVIRONMENT === 'development') {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        if ($die) die();
    }
}
