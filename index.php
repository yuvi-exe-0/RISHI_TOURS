<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific content
$page_title = 'Home';
$meta_description = 'Best Travel Agency in India. Explore tour packages, book hotels and transport with Rishi Tours & Travels.';

// Fetch featured packages
$featured_packages = db_select("
    SELECT p.*, c.name as category_name, d.name as destination_name 
    FROM packages p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN destinations d ON p.destination_id = d.id 
    WHERE p.status = 'published' AND p.is_featured = 1 
    ORDER BY p.price ASC
    LIMIT 6
");

// Fetch featured destinations
$featured_destinations = db_select("SELECT * FROM destinations WHERE is_featured = 1 LIMIT 4");

// 3. Include header
include 'templates/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center text-white" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo ASSETS_URL; ?>/images/hero-bg.jpg') no-repeat center center/cover;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 animate__animated animate__fadeInUp">
                <h1 class="display-3 fw-bold mb-4">Discover Incredible India</h1>
                <p class="lead mb-5">Experience the rich culture, heritage, and beauty of India with our curated tour packages. 17+ years of excellence.</p>
                
                <!-- Search Form -->
                <div class="search-box p-4 bg-white rounded shadow text-dark mx-auto" style="max-width: 800px;">
                    <form action="packages.php" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="search" name="q" placeholder="Where to?">
                                <label for="search">Where do you want to go?</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="duration" name="duration">
                                    <option value="">Any Duration</option>
                                    <option value="1-3">1-3 Days</option>
                                    <option value="4-7">4-7 Days</option>
                                    <option value="8+">8+ Days</option>
                                </select>
                                <label for="duration">Duration</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="budget" name="budget">
                                    <option value="">Any Budget</option>
                                    <option value="low">Budget</option>
                                    <option value="mid">Standard</option>
                                    <option value="high">Luxury</option>
                                </select>
                                <label for="budget">Budget</label>
                            </div>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary h-100">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Packages -->
<section class="section-padding bg-light-gray">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="text-primary text-uppercase letter-spacing-2">Best Selling Tours</h5>
            <h2 class="display-5 fw-bold">Featured Packages</h2>
            <div class="divider mx-auto mt-3" style="width: 80px; height: 3px; background-color: var(--primary-color);"></div>
        </div>
        
        <div class="row">
            <?php if (empty($featured_packages)): ?>
                <div class="col-12 text-center">
                    <p>No featured packages available at the moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($featured_packages as $package): ?>
                    <?php include 'templates/package-card.php'; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="packages.php" class="btn btn-outline-primary btn-lg">View All Packages</a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="<?php echo ASSETS_URL; ?>/images/about-us.jpg" alt="About Rishi Tours" class="img-fluid rounded shadow-lg" onerror="this.src='https://via.placeholder.com/600x400?text=About+Us'">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h5 class="text-primary text-uppercase">Why Choose Us</h5>
                <h2 class="mb-4 fw-bold">17+ Years of Excellence in Travel</h2>
                <p class="mb-4">Founded with a vision to provide authentic and memorable travel experiences, Rishi Tours & Travels has been a trusted name in the industry. We specialize in crafting personalized itineraries that showcase the best of India.</p>
                
                <div class="row g-4 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-lg-square bg-primary rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">Best Price Guarantee</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-lg-square bg-primary rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">Secure Booking</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-lg-square bg-primary rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">24/7 Support</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-lg-square bg-primary rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-route"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">Custom Itineraries</h5>
                            </div>
                        </div>
                    </div>
                </div>
                
                <a href="about.php" class="btn btn-primary">Read More</a>
            </div>
        </div>
    </div>
</section>

<!-- Popular Destinations -->
<section class="section-padding bg-light-gray">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="text-primary text-uppercase">Top Places</h5>
            <h2 class="display-5 fw-bold">Popular Destinations</h2>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featured_destinations as $dest): ?>
                <?php 
                    $dest_img = !empty($dest['image']) ? get_image_url($dest['image'], 'packages') : get_placeholder_image('packages');
                ?>
                <div class="col-md-6 col-lg-3">
                    <div class="destination-card">
                        <img src="<?php echo $dest_img; ?>" alt="<?php echo clean_output($dest['name']); ?>">
                        <div class="destination-overlay">
                            <h4 class="text-white mb-0"><?php echo clean_output($dest['name']); ?></h4>
                            <small class="text-white-50">View Packages <i class="fas fa-arrow-right ms-1"></i></small>
                            <a href="packages.php?destination=<?php echo $dest['slug']; ?>" class="stretched-link"></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="text-primary text-uppercase">Testimonials</h5>
            <h2 class="display-5 fw-bold">What Our Clients Say</h2>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <!-- Static testimonials for now (replace with DB later if needed) -->
                        <div class="carousel-item active">
                            <div class="testimonial-card">
                                <img src="https://via.placeholder.com/80?text=JD" class="testimonial-img" alt="John Doe">
                                <p class="lead fst-italic mb-3">"Amazing experience! The Golden Triangle tour was perfectly organized. The guide was knowledgeable and the driver was very professional."</p>
                                <h5 class="fw-bold">John Doe</h5>
                                <small class="text-muted">USA</small>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="testimonial-card">
                                <img src="https://via.placeholder.com/80?text=AS" class="testimonial-img" alt="Anita Singh">
                                <p class="lead fst-italic mb-3">"We booked our honeymoon package for Kerala. Everything was taken care of. Great hotels and smooth transfers. Highly recommended!"</p>
                                <h5 class="fw-bold">Anita Singh</h5>
                                <small class="text-muted">Mumbai</small>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-primary rounded-circle" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-primary rounded-circle" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// 4. Include footer
include 'templates/footer.php';
?>
