<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific setup
$page_title = 'About Us';
$meta_description = 'Learn about Rishi Tours & Travels. 17+ years of experience in providing memorable travel experiences across India.';

// 3. Include header
include 'templates/header.php';
?>

<!-- Header Banner -->
<div class="bg-primary py-5 text-white mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">About Us</h1>
        <p class="lead">17+ Years of Excellence in Travel & Tourism</p>
    </div>
</div>

<div class="container mb-5">
    <!-- Our Story -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <img src="<?php echo ASSETS_URL; ?>/images/about-story.jpg" alt="Our Story" class="img-fluid rounded shadow" onerror="this.src='https://via.placeholder.com/600x400?text=Our+Story'">
        </div>
        <div class="col-lg-6 ps-lg-5">
            <h5 class="text-primary text-uppercase">Our Story</h5>
            <h2 class="fw-bold mb-3">Bridging Distances, Creating Memories</h2>
            <p class="lead text-muted">Founded in 2008, Rishi Tours & Travels started with a simple mission: to show the world the incredible beauty of India.</p>
            <p>Over the years, we have grown from a small local operator to a full-service travel agency, serving thousands of happy customers from around the globe. Our passion for travel and commitment to quality service has earned us a reputation as one of the most trusted travel partners in the region.</p>
            <p>We specialize in crafting personalized itineraries that go beyond the standard tourist trails, offering authentic experiences that connect you with the local culture, heritage, and people.</p>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="row text-center py-5 bg-light rounded mb-5">
        <div class="col-md-3 mb-4 mb-md-0">
            <h2 class="display-4 fw-bold text-primary">17+</h2>
            <p class="text-uppercase letter-spacing-2">Years Experience</p>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <h2 class="display-4 fw-bold text-primary">5k+</h2>
            <p class="text-uppercase letter-spacing-2">Happy Travelers</p>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <h2 class="display-4 fw-bold text-primary">50+</h2>
            <p class="text-uppercase letter-spacing-2">Destinations</p>
        </div>
        <div class="col-md-3">
            <h2 class="display-4 fw-bold text-primary">24/7</h2>
            <p class="text-uppercase letter-spacing-2">Support</p>
        </div>
    </div>
    
    <!-- Mission & Vision -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="h-100 p-5 bg-white border rounded shadow-sm text-center">
                <div class="text-primary mb-3"><i class="fas fa-bullseye fa-3x"></i></div>
                <h3 class="fw-bold mb-3">Our Mission</h3>
                <p>To provide exceptional travel experiences that inspire and enrich our customers' lives, while promoting sustainable and responsible tourism practices.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="h-100 p-5 bg-white border rounded shadow-sm text-center">
                <div class="text-primary mb-3"><i class="fas fa-eye fa-3x"></i></div>
                <h3 class="fw-bold mb-3">Our Vision</h3>
                <p>To be the leading travel agency in India, recognized for our commitment to quality, innovation, and customer satisfaction.</p>
            </div>
        </div>
    </div>
    
    <!-- Call to Action -->
    <div class="bg-dark text-white p-5 rounded text-center" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?php echo ASSETS_URL; ?>/images/cta-bg.jpg') no-repeat center center/cover;">
        <h2 class="fw-bold mb-3">Ready to Start Your Journey?</h2>
        <p class="lead mb-4">Let us help you plan the trip of a lifetime.</p>
        <a href="contact.php" class="btn btn-primary btn-lg">Contact Us Today</a>
    </div>
</div>

<?php
// 4. Include footer
include 'templates/footer.php';
?>
