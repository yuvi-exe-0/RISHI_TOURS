<?php
/**
 * Travel Utility Helper Functions
 * Rishi Tours & Travels
 */

// Prevent direct access
if (!defined('RISHI_TOURS')) {
    die('Direct access not permitted');
}

/**
 * Generate unique booking reference
 * @return string Booking reference
 */
function generate_booking_reference() {
    $prefix = BOOKING_REFERENCE_PREFIX;
    $timestamp = date('Ymd');
    $random = strtoupper(substr(uniqid(), -6));
    return $prefix . $timestamp . $random;
}

/**
 * Generate unique inquiry reference
 * @return string Inquiry reference
 */
function generate_inquiry_reference() {
    $prefix = INQUIRY_REFERENCE_PREFIX;
    $timestamp = date('Ymd');
    $random = strtoupper(substr(uniqid(), -6));
    return $prefix . $timestamp . $random;
}

/**
 * Format duration text
 * @param int $days Number of days
 * @param int $nights Number of nights
 * @return string Formatted duration (e.g., "3 Days / 2 Nights")
 */
function format_duration($days, $nights) {
    $day_text = $days == 1 ? 'Day' : 'Days';
    $night_text = $nights == 1 ? 'Night' : 'Nights';
    
    if ($nights == 0) {
        return "{$days} {$day_text}";
    }
    
    return "{$days} {$day_text} / {$nights} {$night_text}";
}

/**
 * Calculate days between two dates
 * @param string $start_date Start date
 * @param string $end_date End date
 * @return int Number of days
 */
function calculate_days($start_date, $end_date) {
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    return $interval->days;
}

/**
 * Format travel date range
 * @param string $start_date Start date
 * @param string $end_date End date
 * @return string Formatted date range
 */
function format_date_range($start_date, $end_date) {
    if (empty($start_date)) {
        return '-';
    }
    
    $start = date('d M Y', strtotime($start_date));
    
    if (empty($end_date) || $start_date === $end_date) {
        return $start;
    }
    
    $end = date('d M Y', strtotime($end_date));
    return $start . ' - ' . $end;
}

/**
 * Get package price after discount
 * @param float $original_price Original price
 * @param float $discount_price Discount price (null if no discount)
 * @return float Final price
 */
function get_final_price($original_price, $discount_price = null) {
    return $discount_price ? $discount_price : $original_price;
}

/**
 * Calculate discount percentage
 * @param float $original_price Original price
 * @param float $discount_price Discount price
 * @return int Discount percentage
 */
function calculate_discount_percentage($original_price, $discount_price) {
    if ($discount_price >= $original_price || $original_price == 0) {
        return 0;
    }
    
    return round((($original_price - $discount_price) / $original_price) * 100);
}

/**
 * Format price with discount badge
 * @param float $original_price Original price
 * @param float $discount_price Discount price
 * @return string HTML formatted price
 */
function format_price_with_discount($original_price, $discount_price = null) {
    $html = '';
    
    if ($discount_price && $discount_price < $original_price) {
        $percentage = calculate_discount_percentage($original_price, $discount_price);
        $html .= '<span class="original-price">' . format_price($original_price) . '</span> ';
        $html .= '<span class="discounted-price">' . format_price($discount_price) . '</span> ';
        $html .= '<span class="discount-badge">' . $percentage . '% OFF</span>';
    } else {
        $html .= '<span class="price">' . format_price($original_price) . '</span>';
    }
    
    return $html;
}

/**
 * Send email notification
 * @param string $to Recipient email
 * @param string $subject Email subject
 * @param string $message Email message (HTML)
 * @param array $headers Additional headers
 * @return bool True if sent successfully
 */
function send_email($to, $subject, $message, $headers = []) {
    // Email headers
    $default_headers = [
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=UTF-8',
        'From: ' . SMTP_FROM_NAME . ' <' . SMTP_FROM_EMAIL . '>',
        'Reply-To: ' . COMPANY_EMAIL,
    ];
    
    $all_headers = array_merge($default_headers, $headers);
    
    // If SMTP is enabled, use PHPMailer (not included in basic setup)
    // For now, use basic PHP mail() function
    if (ENVIRONMENT === 'production' && SMTP_ENABLED) {
        // TODO: Implement PHPMailer for production
        // This would require installing PHPMailer library
    }
    
    // Use basic mail function
    $result = @mail($to, $subject, $message, implode("\r\n", $all_headers));
    
    // Log email attempt
    if (ENVIRONMENT === 'development') {
        error_log("Email sent to: {$to}, Subject: {$subject}, Result: " . ($result ? 'Success' : 'Failed'));
    }
    
    return $result;
}

/**
 * Send booking confirmation email
 * @param array $booking Booking data
 * @return bool Success status
 */
function send_booking_confirmation($booking) {
    $to = $booking['customer_email'];
    $subject = 'Booking Confirmation - ' . $booking['booking_reference'];
    
    $message = get_email_template('booking_confirmation', [
        'customer_name' => $booking['customer_name'],
        'booking_reference' => $booking['booking_reference'],
        'package_name' => $booking['package_name'] ?? 'Travel Service',
        'travel_date' => format_date($booking['travel_date']),
        'num_adults' => $booking['num_adults'] ?? 1,
        'num_children' => $booking['num_children'] ?? 0,
        'total_amount' => format_price($booking['total_amount']),
    ]);
    
    return send_email($to, $subject, $message);
}

/**
 * Send inquiry acknowledgment email
 * @param array $inquiry Inquiry data
 * @return bool Success status
 */
function send_inquiry_acknowledgment($inquiry) {
    $to = $inquiry['customer_email'];
    $subject = 'Inquiry Received - ' . $inquiry['inquiry_reference'];
    
    $message = get_email_template('inquiry_acknowledgment', [
        'customer_name' => $inquiry['customer_name'],
        'inquiry_reference' => $inquiry['inquiry_reference'],
    ]);
    
    return send_email($to, $subject, $message);
}

/**
 * Get email template
 * @param string $template_name Template name
 * @param array $data Data to replace in template
 * @return string HTML email content
 */
function get_email_template($template_name, $data = []) {
    // Basic email template
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
            .content { background: #ffffff; padding: 30px; border: 1px solid #e0e0e0; }
            .footer { background: #f5f5f5; padding: 20px; text-align: center; font-size: 12px; color: #666; }
            .button { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            h1 { margin: 0; font-size: 24px; }
            h2 { color: #667eea; font-size: 20px; }
            .info-box { background: #f9f9f9; padding: 15px; border-left: 4px solid #667eea; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>' . SITE_NAME . '</h1>
                <p>' . SITE_TAGLINE . '</p>
            </div>
            <div class="content">';
    
    // Template-specific content
    switch ($template_name) {
        case 'booking_confirmation':
            $html .= '
                <h2>Booking Confirmed!</h2>
                <p>Dear ' . ($data['customer_name'] ?? 'Customer') . ',</p>
                <p>Thank you for choosing Rishi Tours & Travels. Your booking has been received and is being processed.</p>
                
                <div class="info-box">
                    <strong>Booking Reference:</strong> ' . ($data['booking_reference'] ?? 'N/A') . '<br>
                    <strong>Package:</strong> ' . ($data['package_name'] ?? 'N/A') . '<br>
                    <strong>Travel Date:</strong> ' . ($data['travel_date'] ?? 'N/A') . '<br>
                    <strong>Travelers:</strong> ' . ($data['num_adults'] ?? 1) . ' Adult(s), ' . ($data['num_children'] ?? 0) . ' Child(ren)<br>
                    <strong>Total Amount:</strong> ' . ($data['total_amount'] ?? 'TBD') . '
                </div>
                
                <p>Our team will contact you shortly to confirm the details and payment information.</p>
                <a href="' . BASE_URL . '" class="button">Visit Our Website</a>';
            break;
            
        case 'inquiry_acknowledgment':
            $html .= '
                <h2>Inquiry Received</h2>
                <p>Dear ' . ($data['customer_name'] ?? 'Customer') . ',</p>
                <p>Thank you for your inquiry. We have received your message and our team will get back to you within 24 hours.</p>
                
                <div class="info-box">
                    <strong>Inquiry Reference:</strong> ' . ($data['inquiry_reference'] ?? 'N/A') . '
                </div>
                
                <p>If you have any urgent questions, please call us at ' . COMPANY_PHONE . '</p>
                <a href="' . BASE_URL . '" class="button">Visit Our Website</a>';
            break;
            
        default:
            $html .= '<p>Email content not available.</p>';
    }
    
    $html .= '
            </div>
            <div class="footer">
                <p><strong>' . COMPANY_NAME . '</strong></p>
                <p>' . COMPANY_ADDRESS . '</p>
                <p>Phone: ' . COMPANY_PHONE . ' | Email: ' . COMPANY_EMAIL . '</p>
                <p>' . OFFICE_HOURS . '</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

/**
 * Get package category display name
 * @param string $category Category slug
 * @return string Display name
 */
function get_category_name($category) {
    $categories = [
        'cultural' => 'Cultural',
        'heritage' => 'Heritage',
        'religious' => 'Religious',
        'adventure' => 'Adventure',
        'leisure' => 'Leisure',
        'custom' => 'Custom'
    ];
    
    return $categories[$category] ?? ucfirst($category);
}

/**
 * Get booking status badge HTML
 * @param string $status Booking status
 * @return string HTML badge
 */
function get_status_badge($status) {
    $badges = [
        'pending' => '<span class="badge bg-warning">Pending</span>',
        'confirmed' => '<span class="badge bg-success">Confirmed</span>',
        'in-progress' => '<span class="badge bg-info">In Progress</span>',
        'completed' => '<span class="badge bg-primary">Completed</span>',
        'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
        'new' => '<span class="badge bg-info">New</span>',
        'quoted' => '<span class="badge bg-primary">Quoted</span>',
        'converted' => '<span class="badge bg-success">Converted</span>',
        'closed' => '<span class="badge bg-secondary">Closed</span>',
    ];
    
    return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
}

/**
 * Truncate text to specified length
 * @param string $text Text to truncate
 * @param int $length Maximum length
 * @param string $suffix Suffix to add
 * @return string Truncated text
 */
function truncate_text($text, $length = 150, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    return substr($text, 0, $length) . $suffix;
}
