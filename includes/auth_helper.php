<?php
/**
 * Authentication Helper Functions
 * Rishi Tours & Travels
 */

// Prevent direct access
if (!defined('RISHI_TOURS')) {
    die('Direct access not permitted');
}

/**
 * Login user
 * @param string $username Username or email
 * @param string $password Password
 * @return array Result with success status and message
 */
function login_user($username, $password) {
    $db = get_db_connection();
    
    // Find user by username or email
    $query = "SELECT * FROM users WHERE (username = ? OR email = ?) AND deleted_at IS NULL LIMIT 1";
    $user = db_select_one($query, [$username, $username]);
    
    if (!$user) {
        return ['success' => false, 'message' => 'Invalid username or password'];
    }
    
    // Check if account is locked
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        $remaining = ceil((strtotime($user['locked_until']) - time()) / 60);
        return ['success' => false, 'message' => "Account locked. Please try again in {$remaining} minutes."];
    }
    
    // Check if account is active
    if ($user['status'] !== 'active') {
        return ['success' => false, 'message' => 'Account is inactive or suspended'];
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        // Increment failed login attempts
        $failed_attempts = $user['failed_login_attempts'] + 1;
        
        $update_query = "UPDATE users SET failed_login_attempts = ? WHERE id = ?";
        db_execute($update_query, [$failed_attempts, $user['id']]);
        
        // Lock account if max attempts reached
        if ($failed_attempts >= MAX_LOGIN_ATTEMPTS) {
            $locked_until = date('Y-m-d H:i:s', time() + LOGIN_LOCKOUT_TIME);
            $lock_query = "UPDATE users SET locked_until = ? WHERE id = ?";
            db_execute($lock_query, [$locked_until, $user['id']]);
            
            return ['success' => false, 'message' => 'Too many failed attempts. Account locked for 15 minutes.'];
        }
        
        return ['success' => false, 'message' => 'Invalid username or password'];
    }
    
    // Reset failed attempts and update last login
    $update_query = "UPDATE users SET failed_login_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id = ?";
    db_execute($update_query, [$user['id']]);
    
    // Create session
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['logged_in_at'] = time();
    
    return ['success' => true, 'message' => 'Login successful', 'user' => $user];
}

/**
 * Logout user
 */
function logout_user() {
    session_unset();
    session_destroy();
    session_start();
    session_regenerate_id(true);
}

/**
 * Check if user is logged in, redirect if not
 * @param string $redirect_url URL to redirect to if not logged in
 */
function require_login($redirect_url = null) {
    if (!is_logged_in()) {
        if ($redirect_url === null) {
            $redirect_url = BASE_URL . '/agent/login.php';
        }
        redirect($redirect_url);
        exit();
    }
}

/**
 * Check if user has required role
 * @param string|array $required_roles Allowed roles
 * @param string $redirect_url URL to redirect if unauthorized
 * @return bool
 */
function require_role($required_roles, $redirect_url = null) {
    require_login();
    
    if (!is_array($required_roles)) {
        $required_roles = [$required_roles];
    }
    
    $user_role = $_SESSION['user_role'] ?? null;
    
    if (!in_array($user_role, $required_roles)) {
        if ($redirect_url) {
            redirect($redirect_url);
            exit();
        }
        return false;
    }
    
    return true;
}

/**
 * Check if current user is admin
 * @return bool
 */
function is_admin() {
    return is_logged_in() && $_SESSION['user_role'] === 'admin';
}

/**
 * Check if current user is agent or staff
 * @return bool
 */
function is_agent() {
    return is_logged_in() && in_array($_SESSION['user_role'], ['agent', 'staff']);
}

/**
 * Hash password
 * @param string $password Plain text password
 * @return string Hashed password
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify password meets minimum requirements
 * @param string $password Password to check
 * @return array Result with success and message
 */
function validate_password($password) {
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        return [
            'success' => false,
            'message' => 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long'
        ];
    }
    
    // Check for at least one uppercase, one lowercase, and one number
    if (!preg_match('/[A-Z]/', $password)) {
        return ['success' => false, 'message' => 'Password must contain at least one uppercase letter'];
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        return ['success' => false, 'message' => 'Password must contain at least one lowercase letter'];
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        return ['success' => false, 'message' => 'Password must contain at least one number'];
    }
    
    return ['success' => true, 'message' => 'Password is valid'];
}

/**
 * Register new user (admin function)
 * @param array $data User data
 * @return array Result with success status
 */
function register_user($data) {
    $required = ['username', 'email', 'password', 'full_name', 'role'];
    
    foreach ($required as $field) {
        if (empty($data[$field])) {
            return ['success' => false, 'message' => ucfirst($field) . ' is required'];
        }
    }
    
    // Validate password
    $password_check = validate_password($data['password']);
    if (!$password_check['success']) {
        return $password_check;
    }
    
    // Check if username exists
    if (db_exists('users', 'username', $data['username'])) {
        return ['success' => false, 'message' => 'Username already exists'];
    }
    
    // Check if email exists
    if (db_exists('users', 'email', $data['email'])) {
        return ['success' => false, 'message' => 'Email already exists'];
    }
    
    // Validate role
    $valid_roles = ['admin', 'agent', 'staff'];
    if (!in_array($data['role'], $valid_roles)) {
        return ['success' => false, 'message' => 'Invalid role'];
    }
    
    // Insert user
    $query = "INSERT INTO users (username, email, password, full_name, phone, role, status) 
              VALUES (?, ?, ?, ?, ?, ?, 'active')";
    
    $params = [
        $data['username'],
        $data['email'],
        hash_password($data['password']),
        $data['full_name'],
        $data['phone'] ?? null,
        $data['role']
    ];
    
    $user_id = db_insert($query, $params);
    
    if ($user_id) {
        return ['success' => true, 'message' => 'User registered successfully', 'user_id' => $user_id];
    }
    
    return ['success' => false, 'message' => 'Failed to register user'];
}

/**
 * Change user password
 * @param int $user_id User ID
 * @param string $old_password Old password
 * @param string $new_password New password
 * @return array Result
 */
function change_password($user_id, $old_password, $new_password) {
    $query = "SELECT password FROM users WHERE id = ? AND deleted_at IS NULL";
    $user = db_select_one($query, [$user_id]);
    
    if (!$user) {
        return ['success' => false, 'message' => 'User not found'];
    }
    
    if (!password_verify($old_password, $user['password'])) {
        return ['success' => false, 'message' => 'Current password is incorrect'];
    }
    
    $password_check = validate_password($new_password);
    if (!$password_check['success']) {
        return $password_check;
    }
    
    $update_query = "UPDATE users SET password = ? WHERE id = ?";
    $result = db_execute($update_query, [hash_password($new_password), $user_id]);
    
    if ($result) {
        return ['success' => true, 'message' => 'Password changed successfully'];
    }
    
    return ['success' => false, 'message' => 'Failed to change password'];
}
