<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Get Package Slug
$slug = isset($_GET['slug']) ? clean_input($_GET['slug']) : '';

if (empty($slug)) {
    redirect('packages.php');
}

// 3. Fetch Package Details
// Get basic details
$query = "
    SELECT p.*, c.name as category_name, d.name as destination_name 
    FROM packages p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN destinations d ON p.destination_id = d.id 
    WHERE p.slug = ? AND p.status = 'published'
    LIMIT 1
";
$package = db_select_one($query, [$slug]);

if (!$package) {
    // Package not found
    header("HTTP/1.0 404 Not Found");
    include 'templates/header.php';
    echo '<div class="container py-5 text-center"><h1>404</h1><p>Package not found.</p><a href="packages.php" class="btn btn-primary">Browse Packages</a></div>';
    include 'templates/footer.php';
    exit;
}

// Get Itinerary
$itinerary = db_select("SELECT * FROM package_itineraries WHERE package_id = ? ORDER BY day_number ASC", [$package['id']]);

// Get Images
$images = db_select("SELECT * FROM package_images WHERE package_id = ? ORDER BY is_featured DESC, sort_order ASC", [$package['id']]);

// 4. Page Metadata
$page_title = $package['title'];
$meta_description = truncate_text($package['description'], 160, '');

// 5. Include header
include 'templates/header.php';
?>

<!-- Package Header -->
<div class="bg-light py-5 mb-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="packages.php">Packages</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo clean_output($package['title']); ?></li>
            </ol>
        </nav>
        
        <h1 class="display-4 fw-bold"><?php echo clean_output($package['title']); ?></h1>
        <div class="d-flex align-items-center gap-4 mt-3">
            <span class="text-muted"><i class="fas fa-map-marker-alt text-primary me-2"></i> <?php echo clean_output($package['destination_name']); ?></span>
            <span class="text-muted"><i class="fas fa-clock text-primary me-2"></i> <?php echo format_duration($package['duration_days'], $package['duration_nights']); ?></span>
            <span class="text-muted"><i class="fas fa-tag text-primary me-2"></i> <?php echo clean_output($package['category_name']); ?></span>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Image Gallery -->
            <div id="packageCarousel" class="carousel slide mb-5 rounded overflow-hidden shadow-sm" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php if (empty($images) && empty($package['image'])): ?>
                        <div class="carousel-item active">
                            <img src="<?php echo get_placeholder_image('packages'); ?>" class="d-block w-100" alt="<?php echo clean_output($package['title']); ?>" style="height: 400px; object-fit: cover;">
                        </div>
                    <?php else: ?>
                        <!-- Main Image FIRST -->
                         <?php if (!empty($package['image'])): ?>
                            <div class="carousel-item active">
                                <img src="<?php echo get_image_url($package['image'], 'packages'); ?>" class="d-block w-100" alt="Main Image" style="height: 400px; object-fit: cover;">
                            </div>
                         <?php endif; ?>
                         
                         <!-- Additional Images -->
                         <?php 
                         $active_set = empty($package['image']) ? true : false;
                         foreach ($images as $img): 
                         ?>
                            <div class="carousel-item <?php echo $active_set ? 'active' : ''; ?>">
                                <img src="<?php echo get_image_url($img['image_path'], 'packages'); ?>" class="d-block w-100" alt="Gallery Image" style="height: 400px; object-fit: cover;">
                            </div>
                            <?php $active_set = false; ?>
                         <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#packageCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#packageCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            
            <!-- Overview -->
            <div class="mb-5">
                <h3 class="fw-bold mb-3">Overview</h3>
                <div class="lead text-muted">
                    <?php echo nl2br(clean_output($package['overview'] ?? $package['description'])); ?>
                </div>
            </div>
            
            <!-- Itinerary -->
            <?php if (!empty($itinerary)): ?>
            <div class="mb-5">
                <h3 class="fw-bold mb-4">Itinerary</h3>
                <div class="accordion" id="itineraryAccordion">
                    <?php foreach ($itinerary as $index => $day): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                <button class="accordion-button <?php echo $index !== 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="collapse<?php echo $index; ?>">
                                    <span class="fw-bold me-3">Day <?php echo $day['day_number']; ?>:</span> <?php echo clean_output($day['title']); ?>
                                </button>
                            </h2>
                            <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $index; ?>" data-bs-parent="#itineraryAccordion">
                                <div class="accordion-body">
                                    <?php echo nl2br(clean_output($day['description'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Inclusions & Exclusions -->
            <div class="row mb-5">
                <div class="col-md-6 mb-4 mb-md-0">
                    <div class="card h-100 border-success border-start-4">
                        <div class="card-body">
                            <h4 class="card-title text-success"><i class="fas fa-check-circle me-2"></i> Inclusions</h4>
                            <hr>
                            <div class="card-text">
                                <?php 
                                $inclusions = explode("\n", $package['inclusions']);
                                echo '<ul class="list-unstyled">';
                                foreach ($inclusions as $inc) {
                                    if (trim($inc)) echo '<li class="mb-2"><i class="fas fa-check text-success me-2 small"></i> ' . clean_output(trim($inc)) . '</li>';
                                }
                                echo '</ul>';
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-danger border-start-4">
                        <div class="card-body">
                            <h4 class="card-title text-danger"><i class="fas fa-times-circle me-2"></i> Exclusions</h4>
                            <hr>
                            <div class="card-text">
                                <?php 
                                $exclusions = explode("\n", $package['exclusions']);
                                echo '<ul class="list-unstyled">';
                                foreach ($exclusions as $exc) {
                                    if (trim($exc)) echo '<li class="mb-2"><i class="fas fa-times text-danger me-2 small"></i> ' . clean_output(trim($exc)) . '</li>';
                                }
                                echo '</ul>';
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Terms -->
             <?php if (!empty($package['terms_conditions'])): ?>
            <div class="mb-5">
                <h4 class="fw-bold mb-3">Terms & Conditions</h4>
                <div class="bg-light p-4 rounded text-muted small">
                    <?php echo nl2br(clean_output($package['terms_conditions'])); ?>
                </div>
            </div>
            <?php endif; ?>
            
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px; z-index: 100;">
                <div class="card shadow border-0 mb-4 bg-primary text-white">
                    <div class="card-body text-center p-4">
                        <p class="mb-1 text-white-50">Starting from</p>
                        <h2 class="fw-bold mb-0">
                            <?php 
                            if ($package['discount_price']) {
                                echo format_price($package['discount_price']);
                                echo ' <small class="text-white-50 text-decoration-line-through fs-6">' . format_price($package['price']) . '</small>';
                            } else {
                                echo format_price($package['price']);
                            }
                            ?>
                        </h2>
                        <span class="badge bg-white text-primary mt-2">per person</span>
                    </div>
                </div>
                
                <?php include 'templates/booking-form.php'; ?>
                
                <div class="card mt-4 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Need Help?</h5>
                        <div class="d-flex align-items-center mb-3">
                            <div class="btn-lg-square bg-light rounded-circle text-primary me-3 align-items-center justify-content-center d-flex" style="width: 40px; height: 40px;">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Call us anytime</small>
                                <span class="fw-bold text-dark"><?php echo COMPANY_PHONE; ?></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="btn-lg-square bg-light rounded-circle text-primary me-3 align-items-center justify-content-center d-flex" style="width: 40px; height: 40px;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Email us</small>
                                <span class="fw-bold text-dark"><?php echo COMPANY_EMAIL; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// 6. Include footer
include 'templates/footer.php';
?>
