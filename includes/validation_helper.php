<?php
/**
 * Validation Helper Functions
 * Rishi Tours & Travels
 */

// Prevent direct access
if (!defined('RISHI_TOURS')) {
    die('Direct access not permitted');
}

/**
 * Validate CSRF token
 * @param string $token Token to validate
 * @return bool True if valid
 */
function validate_csrf_token($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Get CSRF token for forms
 * @return string CSRF token
 */
function get_csrf_token() {
    return $_SESSION[CSRF_TOKEN_NAME] ?? '';
}

/**
 * Generate CSRF token field for forms
 * @return string HTML hidden input field
 */
function csrf_field() {
    $token = get_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Validate email address
 * @param string $email Email to validate
 * @return bool True if valid
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (Indian format)
 * @param string $phone Phone number
 * @return bool True if valid
 */
function validate_phone($phone) {
    // Remove spaces, dashes, and plus signs
    $phone = preg_replace('/[\s\-\+]/', '', $phone);
    
    // Check if it matches Indian phone patterns
    // 10 digits or 12 digits with country code (91)
    return preg_match('/^(?:91)?[6-9]\d{9}$/', $phone);
}

/**
 * Validate date format
 * @param string $date Date string
 * @param string $format Expected format (default: Y-m-d)
 * @return bool True if valid
 */
function validate_date($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validate URL
 * @param string $url URL to validate
 * @return bool True if valid
 */
function validate_url($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Sanitize string (prevent XSS)
 * @param string $string String to sanitize
 * @return string Sanitized string
 */
function sanitize_string($string) {
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize integer
 * @param mixed $value Value to sanitize
 * @return int Sanitized integer
 */
function sanitize_int($value) {
    return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
}

/**
 * Sanitize float
 * @param mixed $value Value to sanitize
 * @return float Sanitized float
 */
function sanitize_float($value) {
    return (float) filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
}

/**
 * Validate file upload
 * @param array $file $_FILES array element
 * @param array $allowed_types Allowed MIME types
 * @param int $max_size Maximum file size in bytes
 * @return array Result with success and message
 */
function validate_file_upload($file, $allowed_types = null, $max_size = null) {
    if ($allowed_types === null) {
        $allowed_types = ALLOWED_IMAGE_TYPES;
    }
    
    if ($max_size === null) {
        $max_size = MAX_FILE_SIZE;
    }
    
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'No file uploaded'];
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension',
        ];
        
        $message = $error_messages[$file['error']] ?? 'Unknown upload error';
        return ['success' => false, 'message' => $message];
    }
    
    // Check file size
    if ($file['size'] > $max_size) {
        $max_mb = $max_size / 1048576;
        return ['success' => false, 'message' => "File size exceeds maximum allowed size of {$max_mb}MB"];
    }
    
    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed types: ' . implode(', ', $allowed_types)];
    }
    
    // Check file extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file extension'];
    }
    
    // Additional check: verify image file
    if (in_array($mime_type, ALLOWED_IMAGE_TYPES)) {
        $image_info = @getimagesize($file['tmp_name']);
        if ($image_info === false) {
            return ['success' => false, 'message' => 'File is not a valid image'];
        }
    }
    
    return ['success' => true, 'message' => 'File is valid', 'mime_type' => $mime_type, 'extension' => $ext];
}

/**
 * Validate required fields
 * @param array $data Data array
 * @param array $required_fields Required field names
 * @return array Result with success and message
 */
function validate_required_fields($data, $required_fields) {
    $missing = [];
    
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || trim($data[$field]) === '') {
            $missing[] = ucwords(str_replace('_', ' ', $field));
        }
    }
    
    if (!empty($missing)) {
        return [
            'success' => false,
            'message' => 'Required fields missing: ' . implode(', ', $missing)
        ];
    }
    
    return ['success' => true, 'message' => 'All required fields present'];
}

/**
 * Validate booking form data
 * @param array $data Booking form data
 * @return array Result with success and errors
 */
function validate_booking_data($data) {
    $errors = [];
    
    // Required fields
    $required = ['customer_name', 'customer_email', 'customer_phone', 'travel_date'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $errors[$field] = ucwords(str_replace('_', ' ', $field)) . ' is required';
        }
    }
    
    // Validate email
    if (!empty($data['customer_email']) && !validate_email($data['customer_email'])) {
        $errors['customer_email'] = 'Invalid email address';
    }
    
    // Validate phone
    if (!empty($data['customer_phone']) && !validate_phone($data['customer_phone'])) {
        $errors['customer_phone'] = 'Invalid phone number';
    }
    
    // Validate travel date
    if (!empty($data['travel_date'])) {
        if (!validate_date($data['travel_date'])) {
            $errors['travel_date'] = 'Invalid date format';
        } else if (strtotime($data['travel_date']) < strtotime('today')) {
            $errors['travel_date'] = 'Travel date cannot be in the past';
        }
    }
    
    // Validate number of travelers
    if (isset($data['num_adults'])) {
        $num_adults = sanitize_int($data['num_adults']);
        if ($num_adults < 1) {
            $errors['num_adults'] = 'At least one adult is required';
        }
    }
    
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    return ['success' => true, 'message' => 'Booking data is valid'];
}

/**
 * Validate inquiry form data
 * @param array $data Inquiry form data
 * @return array Result with success and errors
 */
function validate_inquiry_data($data) {
    $errors = [];
    
    // Required fields
    $required = ['customer_name', 'customer_email', 'customer_phone', 'message'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $errors[$field] = ucwords(str_replace('_', ' ', $field)) . ' is required';
        }
    }
    
    // Validate email
    if (!empty($data['customer_email']) && !validate_email($data['customer_email'])) {
        $errors['customer_email'] = 'Invalid email address';
    }
    
    // Validate phone
    if (!empty($data['customer_phone']) && !validate_phone($data['customer_phone'])) {
        $errors['customer_phone'] = 'Invalid phone number';
    }
    
    // Validate message length
    if (!empty($data['message']) && strlen($data['message']) < 10) {
        $errors['message'] = 'Message must be at least 10 characters';
    }
    
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    return ['success' => true, 'message' => 'Inquiry data is valid'];
}

/**
 * Clean and validate input data array
 * @param array $data Input data
 * @param array $fields Fields to clean
 * @return array Cleaned data
 */
function clean_input_data($data, $fields) {
    $cleaned = [];
    
    foreach ($fields as $field) {
        if (isset($data[$field])) {
            $cleaned[$field] = sanitize_string($data[$field]);
        }
    }
    
    return $cleaned;
}
