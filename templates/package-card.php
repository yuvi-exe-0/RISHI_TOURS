<?php
/**
 * Package Card Component
 * Requires $package array to be available
 */

// Get image URL
$image_path = '';
if (!empty($package['image'])) {
    $image_path = get_image_url($package['image'], 'packages');
} else {
    // If no main image, try to get from package_images table
    $query = "SELECT image_path FROM package_images WHERE package_id = ? ORDER BY is_featured DESC, sort_order ASC LIMIT 1";
    $pkg_image = db_select_one($query, [$package['id']]);
    
    if ($pkg_image) {
        $image_path = get_image_url($pkg_image['image_path'], 'packages');
    } else {
        $image_path = get_placeholder_image('packages');
    }
}

// Format duration
$duration = format_duration($package['duration_days'], $package['duration_nights']);
?>

<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 package-card shadow-sm border-0">
        <div class="position-relative overflow-hidden">
            <a href="<?php echo BASE_URL; ?>/package-details.php?slug=<?php echo $package['slug']; ?>">
                <img src="<?php echo $image_path; ?>" class="card-img-top" alt="<?php echo clean_output($package['title']); ?>">
            </a>
            <div class="position-absolute top-0 start-0 m-3">
                <span class="badge bg-primary"><?php echo $duration; ?></span>
            </div>
            <?php if (!empty($package['is_featured'])): ?>
            <div class="position-absolute top-0 end-0 m-3">
                <span class="badge bg-warning text-dark"><i class="fas fa-star"></i> Featured</span>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted"><i class="fas fa-map-marker-alt text-primary me-1"></i> <?php echo clean_output($package['destination_name'] ?? 'India'); ?></small>
                
                <?php if (!empty($package['category_name'])): ?>
                <small class="text-muted"><i class="fas fa-tag text-primary me-1"></i> <?php echo clean_output($package['category_name']); ?></small>
                <?php endif; ?>
            </div>
            
            <h5 class="card-title mb-3">
                <a href="<?php echo BASE_URL; ?>/package-details.php?slug=<?php echo $package['slug']; ?>" class="text-decoration-none text-dark">
                    <?php echo clean_output($package['title']); ?>
                </a>
            </h5>
            
            <p class="card-text text-muted small mb-3">
                <?php echo truncate_text($package['description'] ?? '', 100); ?>
            </p>
            
            <div class="d-flex justify-content-between align-items-end mt-auto">
                <div class="price-box">
                    <small class="text-muted d-block">Starting from</small>
                    <div class="fw-bold text-primary fs-5">
                        <?php echo format_price_with_discount($package['price'], $package['discount_price']); ?>
                    </div>
                </div>
                <a href="<?php echo BASE_URL; ?>/package-details.php?slug=<?php echo $package['slug']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
            </div>
        </div>
    </div>
</div>
