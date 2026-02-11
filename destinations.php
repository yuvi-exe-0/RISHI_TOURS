<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific setup
$page_title = 'Destinations';
$meta_description = 'Explore top travel destinations in India. Visit Agra, Jaipur, Varanasi, and more with Rishi Tours & Travels.';

// 3. Fetch Destinations
$query = "SELECT * FROM destinations ORDER BY is_featured DESC, name ASC";
$destinations = db_select($query);

// 4. Include header
include 'templates/header.php';
?>

<!-- Header Banner -->
<div class="bg-primary py-5 text-white mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Explore Destinations</h1>
        <p class="lead">Discover the beauty and diversity of India</p>
    </div>
</div>

<div class="container mb-5">
    <?php if (empty($destinations)): ?>
        <div class="alert alert-info text-center py-5">
            <h4>No destinations found</h4>
            <p>Please check back later.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($destinations as $dest): ?>
                <?php 
                    $dest_img = !empty($dest['image']) ? get_image_url($dest['image'], 'packages') : get_placeholder_image('packages');
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden destination-card-page">
                        <div class="position-relative" style="height: 250px;">
                            <img src="<?php echo $dest_img; ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo clean_output($dest['name']); ?>">
                            <?php if ($dest['is_featured']): ?>
                                <span class="position-absolute top-0 end-0 m-3 badge bg-warning text-dark"><i class="fas fa-star"></i> Popular</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title fw-bold mb-3"><?php echo clean_output($dest['name']); ?></h3>
                            <p class="card-text text-muted mb-4">
                                <?php echo truncate_text($dest['description'], 120); ?>
                            </p>
                            <a href="packages.php?destination=<?php echo $dest['slug']; ?>" class="btn btn-outline-primary">View Packages <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.destination-card-page img {
    transition: transform 0.3s ease;
}
.destination-card-page:hover img {
    transform: scale(1.05);
}
</style>

<?php
// 5. Include footer
include 'templates/footer.php';
?>
