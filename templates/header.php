<?php
if (!defined('RISHI_TOURS')) {
    die('Direct access not permitted');
}

$current_page = basename($_SERVER['PHP_SELF']);
$page_title = isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME . ' - ' . SITE_TAGLINE;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo clean_output($page_title); ?></title>
    <meta name="description" content="<?php echo isset($meta_description) ? clean_output($meta_description) : META_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo META_KEYWORDS; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo ASSETS_URL; ?>/images/favicon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate Config -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">
    
    <?php if (isset($extra_css)): ?>
        <?php echo $extra_css; ?>
    <?php endif; ?>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar py-2 d-none d-lg-block">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex gap-3 text-white">
                    <span><i class="fas fa-phone-alt me-2"></i> <?php echo COMPANY_PHONE; ?></span>
                    <span><i class="fas fa-envelope me-2"></i> <?php echo COMPANY_EMAIL; ?></span>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <div class="d-flex justify-content-end gap-3 text-white">
                    <a href="<?php echo FACEBOOK_URL; ?>" class="text-white"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo INSTAGRAM_URL; ?>" class="text-white"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo TWITTER_URL; ?>" class="text-white"><i class="fab fa-twitter"></i></a>
                    <?php if (is_logged_in()): ?>
                        <div class="dropdown">
                            <a class="dropdown-toggle text-white text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i> <?php echo get_current_user()['username']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/admin/dashboard.php">Admin Dashboard</a></li>
                                <?php elseif (is_agent()): ?>
                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/agent/dashboard.php">Agent Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/logout.php">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>/agent/login.php" class="text-white text-decoration-none"><i class="fas fa-sign-in-alt me-1"></i> Agent Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Header / Navigation -->
<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>">
            <span class="fs-4 fw-bold text-primary">Rishi<span class="text-dark">Tours</span></span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'packages.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/packages.php">Packages</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'destinations.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/destinations.php">Destinations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'hotels.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/hotels.php">Hotels</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'transport.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/transport.php">Transport</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'banquets.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/banquets.php">Banquets</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/contact.php">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php 
$flash = get_flash_message();
if ($flash): 
    $alert_type = match($flash['type']) {
        'error' => 'danger',
        'success' => 'success',
        'warning' => 'warning',
        default => 'info'
    };
?>
<div class="container mt-3">
    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $flash['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endif; ?>
