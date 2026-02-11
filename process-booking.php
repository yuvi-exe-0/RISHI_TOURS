<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Validate Request Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

// 3. Validate CSRF Token
if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash_message('Invalid form submission. Please refresh and try again.', 'error');
    redirect_back();
}

// 4. Sanitize & Validate Inputs
$type = clean_input($_POST['type']); // package, hotel, transport, general
$item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : null;
$item_name = clean_input($_POST['item_name'] ?? '');

$customer_name = clean_input($_POST['customer_name']);
$customer_email = clean_input($_POST['customer_email']);
$customer_phone = clean_input($_POST['customer_phone']);
$travel_date = clean_input($_POST['travel_date']);
$num_adults = isset($_POST['num_adults']) ? (int)$_POST['num_adults'] : 1;
$num_children = isset($_POST['num_children']) ? (int)$_POST['num_children'] : 0;
$notes = clean_input($_POST['notes'] ?? '');
$pickup_location = clean_input($_POST['pickup_location'] ?? '');

// Basic Validation
$errors = [];
if (empty($customer_name)) $errors[] = "Name is required.";
if (empty($customer_email) || !filter_var($customer_email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
if (empty($customer_phone)) $errors[] = "Phone number is required.";
if (empty($travel_date)) $errors[] = "Travel date is required.";

if (!empty($errors)) {
    set_flash_message(implode('<br>', $errors), 'error');
    redirect_back();
}

// 5. Get or Create User
// Check if user exists by email
$user_id = null;
if (is_logged_in()) {
    $user_id = get_current_user_id();
} else {
    // If guest, we could check if email exists in users table, else store just in bookings
    // For now, we will store customer details directly in bookings table 
    // or link to user if exists.
    $existing_user = db_select_one("SELECT id FROM users WHERE email = ?", [$customer_email]);
    if ($existing_user) {
        $user_id = $existing_user['id'];
    }
}

// 6. Insert Booking
$booking_ref = generate_booking_reference();
$status = 'pending';
$total_price = 0; // Calculated later by admin or logic based on pricing

$data = [
    'booking_reference' => $booking_ref,
    'user_id' => $user_id,
    'package_id' => ($type == 'package') ? $item_id : null,
    'customer_name' => $customer_name,
    'customer_email' => $customer_email,
    'customer_phone' => $customer_phone,
    'travel_date' => $travel_date,
    'adults' => $num_adults,
    'children' => $num_children,
    'total_price' => $total_price,
    'status' => $status,
    'special_requests' => $notes . ($pickup_location ? "\nPickup: $pickup_location" : "") . ($type != 'package' ? "\nType: $type\nItem: $item_name" : "")
];

$sql = "INSERT INTO bookings (booking_reference, user_id, package_id, customer_name, customer_email, customer_phone, travel_date, adults, children, total_price, status, special_requests) VALUES (:booking_reference, :user_id, :package_id, :customer_name, :customer_email, :customer_phone, :travel_date, :adults, :children, :total_price, :status, :special_requests)";

if (db_execute($sql, $data)) {
    // 7. Send Email Notification (Simulated)
    // send_booking_confirmation_email($customer_email, $data);
    
    set_flash_message("Booking request received! Reference ID: $booking_ref. We will contact you shortly.", 'success');
    
    // Redirect logic
    if ($type == 'package') {
        redirect('packages.php');
    } elseif ($type == 'hotel') {
        redirect('hotels.php');
    } elseif ($type == 'transport') {
        redirect('transport.php');
    } else {
        redirect('index.php');
    }
} else {
    set_flash_message("Failed to process booking. Please try again.", 'error');
    redirect_back();
}
