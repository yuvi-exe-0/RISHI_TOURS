<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Validate Request Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('contact.php');
}

// 3. Validate CSRF Token
if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash_message('Invalid form submission. Please refresh and try again.', 'error');
    redirect_back();
}

// 4. Sanitize & Validate Inputs
$name = clean_input($_POST['customer_name']);
$email = clean_input($_POST['customer_email']);
$phone = clean_input($_POST['customer_phone']);
$subject = clean_input($_POST['subject'] ?? 'General Inquiry');
$message = clean_input($_POST['message']);

// Specific fields for events/banquets
if (isset($_POST['event_type'])) {
    $subject = "Event: " . clean_input($_POST['event_type']);
    $message .= "\n\nEvent Type: " . clean_input($_POST['event_type']);
    if (!empty($_POST['guests'])) $message .= "\nGuests: " . clean_input($_POST['guests']);
    if (!empty($_POST['budget'])) $message .= "\nBudget: " . clean_input($_POST['budget']);
}

// Basic Validation
$errors = [];
if (empty($name)) $errors[] = "Name is required.";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
if (empty($message)) $errors[] = "Message is required.";

if (!empty($errors)) {
    set_flash_message(implode('<br>', $errors), 'error');
    redirect_back();
}

// 5. Insert Inquiry
$data = [
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'subject' => $subject,
    'message' => $message
];

$sql = "INSERT INTO inquiries (name, email, phone, subject, message) VALUES (:name, :email, :phone, :subject, :message)";

if (db_execute($sql, $data)) {
    set_flash_message("Thank you for contacting us! We will get back to you soon.", 'success');
} else {
    set_flash_message("Failed to send message. Please try again.", 'error');
}

redirect_back();
