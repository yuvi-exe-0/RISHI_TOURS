<?php
/**
 * Logout Handler
 * Destroys user session and redirects to homepage
 */

define('RISHI_TOURS', true);
require_once 'config/config.php';
require_once 'includes/auth_helper.php';

// Logout user
logout_user();

// Set flash message
set_flash_message('You have been logged out successfully.', 'success');

// Redirect to homepage
redirect(BASE_URL);
