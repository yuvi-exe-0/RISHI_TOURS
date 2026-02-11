<?php
/**
 * Image Upload and Processing Helper Functions
 * Rishi Tours & Travels
 */

// Prevent direct access
if (!defined('RISHI_TOURS')) {
    die('Direct access not permitted');
}

/**
 * Upload image file
 * @param array $file $_FILES array element
 * @param string $upload_dir Upload directory path
 * @param string $prefix Filename prefix (optional)
 * @return array Result with success, message, and filename
 */
function upload_image($file, $upload_dir, $prefix = '') {
    // Validate file upload
    $validation = validate_file_upload($file);
    
    if (!$validation['success']) {
        return $validation;
    }
    
    // Create upload directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            return ['success' => false, 'message' => 'Failed to create upload directory'];
        }
    }
    
    // Generate unique filename
    $ext = $validation['extension'];
    $filename = $prefix . uniqid() . '_' . time() . '.' . $ext;
    $filepath = $upload_dir . '/' . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
    
    // Set file permissions
    chmod($filepath, 0644);
    
    return [
        'success' => true,
        'message' => 'File uploaded successfully',
        'filename' => $filename,
        'filepath' => $filepath
    ];
}

/**
 * Upload and resize image
 * @param array $file $_FILES array element
 * @param string $upload_dir Upload directory path
 * @param int $max_width Maximum width
 * @param int $max_height Maximum height
 * @param string $prefix Filename prefix
 * @return array Result
 */
function upload_and_resize_image($file, $upload_dir, $max_width = 1200, $max_height = 800, $prefix = '') {
    // Upload original file first
    $upload_result = upload_image($file, $upload_dir, $prefix);
    
    if (!$upload_result['success']) {
        return $upload_result;
    }
    
    $filepath = $upload_result['filepath'];
    
    // Resize image
    $resize_result = resize_image($filepath, $max_width, $max_height);
    
    if (!$resize_result['success']) {
        return $upload_result; // Return original if resize fails
    }
    
    return $upload_result;
}

/**
 * Resize image
 * @param string $filepath Image file path
 * @param int $max_width Maximum width
 * @param int $max_height Maximum height
 * @param bool $crop Crop to exact dimensions (default: false, maintain aspect ratio)
 * @return array Result
 */
function resize_image($filepath, $max_width, $max_height, $crop = false) {
    if (!file_exists($filepath)) {
        return ['success' => false, 'message' => 'File not found'];
    }
    
    // Get image info
    $image_info = getimagesize($filepath);
    if ($image_info === false) {
        return ['success' => false, 'message' => 'Invalid image file'];
    }
    
    list($orig_width, $orig_height, $image_type) = $image_info;
    
    // Check if resize is needed
    if ($orig_width <= $max_width && $orig_height <= $max_height) {
        return ['success' => true, 'message' => 'Image already within bounds'];
    }
    
    // Calculate new dimensions
    if ($crop) {
        $new_width = $max_width;
        $new_height = $max_height;
        $src_x = 0;
        $src_y = 0;
        $src_width = $orig_width;
        $src_height = $orig_height;
        
        // Calculate crop dimensions
        $ratio = max($max_width / $orig_width, $max_height / $orig_height);
        $temp_width = $orig_width * $ratio;
        $temp_height = $orig_height * $ratio;
        $src_x = ($temp_width - $max_width) / 2 / $ratio;
        $src_y = ($temp_height - $max_height) / 2 / $ratio;
    } else {
        $ratio = min($max_width / $orig_width, $max_height / $orig_height);
        $new_width = round($orig_width * $ratio);
        $new_height = round($orig_height * $ratio);
        $src_x = 0;
        $src_y = 0;
        $src_width = $orig_width;
        $src_height = $orig_height;
    }
    
    // Create image resource from file
    switch ($image_type) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($filepath);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($filepath);
            break;
        case IMAGETYPE_GIF:
            $source = imagecreatefromgif($filepath);
            break;
        case IMAGETYPE_WEBP:
            $source = imagecreatefromwebp($filepath);
            break;
        default:
            return ['success' => false, 'message' => 'Unsupported image type'];
    }
    
    // Create new image
    $destination = imagecreatetruecolor($new_width, $new_height);
    
    // Preserve transparency for PNG and GIF
    if ($image_type == IMAGETYPE_PNG || $image_type == IMAGETYPE_GIF) {
        imagealphablending($destination, false);
        imagesavealpha($destination, true);
        $transparent = imagecolorallocatealpha($destination, 255, 255, 255, 127);
        imagefilledrectangle($destination, 0, 0, $new_width, $new_height, $transparent);
    }
    
    // Resize
    imagecopyresampled(
        $destination, $source,
        0, 0, $src_x, $src_y,
        $new_width, $new_height, $src_width, $src_height
    );
    
    // Save resized image
    $result = false;
    switch ($image_type) {
        case IMAGETYPE_JPEG:
            $result = imagejpeg($destination, $filepath, 85);
            break;
        case IMAGETYPE_PNG:
            $result = imagepng($destination, $filepath, 8);
            break;
        case IMAGETYPE_GIF:
            $result = imagegif($destination, $filepath);
            break;
        case IMAGETYPE_WEBP:
            $result = imagewebp($destination, $filepath, 85);
            break;
    }
    
    // Free memory
    imagedestroy($source);
    imagedestroy($destination);
    
    if ($result) {
        return ['success' => true, 'message' => 'Image resized successfully'];
    }
    
    return ['success' => false, 'message' => 'Failed to save resized image'];
}

/**
 * Create thumbnail from image
 * @param string $filepath Original image path
 * @param int $thumb_width Thumbnail width
 * @param int $thumb_height Thumbnail height
 * @param string $suffix Thumbnail suffix (default: '_thumb')
 * @return array Result with thumbnail path
 */
function create_thumbnail($filepath, $thumb_width = 300, $thumb_height = 200, $suffix = '_thumb') {
    if (!file_exists($filepath)) {
        return ['success' => false, 'message' => 'File not found'];
    }
    
    $path_info = pathinfo($filepath);
    $thumb_path = $path_info['dirname'] . '/' . $path_info['filename'] . $suffix . '.' . $path_info['extension'];
    
    // Copy file
    if (!copy($filepath, $thumb_path)) {
        return ['success' => false, 'message' => 'Failed to create thumbnail copy'];
    }
    
    // Resize thumbnail (with crop for uniform size)
    $resize_result = resize_image($thumb_path, $thumb_width, $thumb_height, true);
    
    if (!$resize_result['success']) {
        @unlink($thumb_path); // Delete failed thumbnail
        return $resize_result;
    }
    
    return [
        'success' => true,
        'message' => 'Thumbnail created successfully',
        'thumbnail_path' => $thumb_path,
        'thumbnail_filename' => basename($thumb_path)
    ];
}

/**
 * Delete image file(s)
 * @param string $filepath Image file path
 * @param bool $delete_thumbnail Also delete thumbnail
 * @return bool Success status
 */
function delete_image($filepath, $delete_thumbnail = true) {
    if (!file_exists($filepath)) {
        return false;
    }
    
    $result = @unlink($filepath);
    
    // Delete thumbnail if requested
    if ($result && $delete_thumbnail) {
        $path_info = pathinfo($filepath);
        $thumb_path = $path_info['dirname'] . '/' . $path_info['filename'] . '_thumb.' . $path_info['extension'];
        
        if (file_exists($thumb_path)) {
            @unlink($thumb_path);
        }
    }
    
    return $result;
}

/**
 * Get image URL from filename
 * @param string $filename Image filename
 * @param string $category Image category (packages, hotels, vehicles, gallery, banners)
 * @return string Image URL
 */
function get_image_url($filename, $category = 'packages') {
    if (empty($filename)) {
        return get_placeholder_image($category);
    }
    
    return UPLOADS_URL . '/' . $category . '/' . $filename;
}

/**
 * Get placeholder image URL
 * @param string $category Image category
 * @return string Placeholder image URL
 */
function get_placeholder_image($category = 'packages') {
    $placeholders = [
        'packages' => ASSETS_URL . '/images/placeholder-package.jpg',
        'hotels' => ASSETS_URL . '/images/placeholder-hotel.jpg',
        'vehicles' => ASSETS_URL . '/images/placeholder-vehicle.jpg',
        'gallery' => ASSETS_URL . '/images/placeholder-gallery.jpg',
        'banners' => ASSETS_URL . '/images/placeholder-banner.jpg',
    ];
    
    return $placeholders[$category] ?? ASSETS_URL . '/images/placeholder.jpg';
}

/**
 * Optimize image file size
 * @param string $filepath Image file path
 * @param int $quality Quality (1-100, lower = smaller file)
 * @return array Result
 */
function optimize_image($filepath, $quality = 85) {
    if (!file_exists($filepath)) {
        return ['success' => false, 'message' => 'File not found'];
    }
    
    $image_info = getimagesize($filepath);
    if ($image_info === false) {
        return ['success' => false, 'message' => 'Invalid image file'];
    }
    
    list($width, $height, $image_type) = $image_info;
    
    // Load image
    switch ($image_type) {
        case IMAGETYPE_JPEG:
            $image = imagecreatefromjpeg($filepath);
            $result = imagejpeg($image, $filepath, $quality);
            break;
        case IMAGETYPE_PNG:
            $image = imagecreatefrompng($filepath);
            $png_quality = round(9 - ($quality / 100 * 9));
            $result = imagepng($image, $filepath, $png_quality);
            break;
        case IMAGETYPE_WEBP:
            $image = imagecreatefromwebp($filepath);
            $result = imagewebp($image, $filepath, $quality);
            break;
        default:
            return ['success' => false, 'message' => 'Unsupported image type for optimization'];
    }
    
    imagedestroy($image);
    
    if ($result) {
        return ['success' => true, 'message' => 'Image optimized successfully'];
    }
    
    return ['success' => false, 'message' => 'Failed to optimize image'];
}

/**
 * Handle multiple image uploads
 * @param array $files $_FILES array for multiple files
 * @param string $upload_dir Upload directory
 * @param int $max_files Maximum number of files
 * @return array Result with uploaded filenames
 */
function upload_multiple_images($files, $upload_dir, $max_files = 10) {
    $uploaded = [];
    $errors = [];
    
    $count = count($files['name']);
    
    if ($count > $max_files) {
        return [
            'success' => false,
            'message' => "Maximum {$max_files} files allowed"
        ];
    }
    
    for ($i = 0; $i < $count; $i++) {
        $file = [
            'name' => $files['name'][$i],
            'type' => $files['type'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error' => $files['error'][$i],
            'size' => $files['size'][$i]
        ];
        
        $result = upload_and_resize_image($file, $upload_dir);
        
        if ($result['success']) {
            $uploaded[] = $result['filename'];
        } else {
            $errors[] = $file['name'] . ': ' . $result['message'];
        }
    }
    
    if (!empty($uploaded)) {
        return [
            'success' => true,
            'message' => count($uploaded) . ' file(s) uploaded successfully',
            'filenames' => $uploaded,
            'errors' => $errors
        ];
    }
    
    return [
        'success' => false,
        'message' => 'No files uploaded',
        'errors' => $errors
    ];
}
