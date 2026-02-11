<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific setup
$page_title = 'Banquets & Events';
$meta_description = 'Host your weddings, conferences, and parties at top venues. Event management services by Rishi Tours & Travels.';

// 3. Include header
include 'templates/header.php';
?>

<!-- Header Banner -->
<div class="bg-primary py-5 text-white mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Events & Banquets</h1>
        <p class="lead">Celebrate your special moments with us</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <img src="<?php echo ASSETS_URL; ?>/images/banquet.jpg" alt="Banquet Hall" class="img-fluid rounded shadow" onerror="this.src='https://via.placeholder.com/600x400?text=Banquet+Hall'">
        </div>
        <div class="col-lg-6 ps-lg-5">
            <h2 class="fw-bold mb-3">Premium Venues for Every Occasion</h2>
            <p class="lead text-muted mb-4">From grandeur weddings to professional corporate conferences, we provide the perfect setting for your events.</p>
            
            <ul class="list-unstyled mb-4">
                <li class="mb-3 d-flex align-items-start">
                    <i class="fas fa-check-circle text-primary mt-1 me-3 fa-lg"></i>
                    <div>
                        <h5 class="fw-bold mb-1">Destination Weddings</h5>
                        <p class="text-muted mb-0">Plan your dream wedding at exotic locations like Udaipur, Jaipur, or Goa.</p>
                    </div>
                </li>
                <li class="mb-3 d-flex align-items-start">
                    <i class="fas fa-check-circle text-primary mt-1 me-3 fa-lg"></i>
                    <div>
                        <h5 class="fw-bold mb-1">Corporate Events</h5>
                        <p class="text-muted mb-0">Conference halls equipped with modern audio-visual technology.</p>
                    </div>
                </li>
                <li class="mb-3 d-flex align-items-start">
                    <i class="fas fa-check-circle text-primary mt-1 me-3 fa-lg"></i>
                    <div>
                        <h5 class="fw-bold mb-1">Social Gatherings</h5>
                        <p class="text-muted mb-0">Birthday parties, anniversaries, and family get-togethers.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Services Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 text-center p-4 shadow-sm border-0">
                <div class="mb-3 text-primary"><i class="fas fa-utensils fa-3x"></i></div>
                <h5 class="fw-bold">Catering</h5>
                <p class="text-muted small">Delicious multi-cuisine menus customized for your guests.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 text-center p-4 shadow-sm border-0">
                <div class="mb-3 text-primary"><i class="fas fa-music fa-3x"></i></div>
                <h5 class="fw-bold">Entertainment</h5>
                <p class="text-muted small">Live music, DJ, and cultural performances accommodation.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 text-center p-4 shadow-sm border-0">
                <div class="mb-3 text-primary"><i class="fas fa-camera fa-3x"></i></div>
                <h5 class="fw-bold">Photography</h5>
                <p class="text-muted small">Professional photographers to capture your memories.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 text-center p-4 shadow-sm border-0">
                <div class="mb-3 text-primary"><i class="fas fa-paint-brush fa-3x"></i></div>
                <h5 class="fw-bold">Decor</h5>
                <p class="text-muted small">Thematic decorations to match your event style.</p>
            </div>
        </div>
    </div>
    
    <!-- Inquiry Form -->
    <div class="bg-light p-5 rounded shadow-sm">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Plan Your Event With Us</h2>
                    <p class="mb-0">Fill out the form below and our event planners will get in touch with you.</p>
                </div>
                
                <form action="process-inquiry.php" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="type" value="general">
                    <input type="hidden" name="subject" value="Event Inquiry">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="customer_name" required value="<?php echo is_logged_in() ? get_current_user()['full_name'] : ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="customer_phone" required value="<?php echo is_logged_in() && isset(get_current_user()['phone']) ? get_current_user()['phone'] : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Event Type</label>
                            <select class="form-select" name="event_type">
                                <option>Wedding</option>
                                <option>Conference</option>
                                <option>Birthday Party</option>
                                <option>Anniversary</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Approx. Guests</label>
                            <input type="number" class="form-control" name="guests" min="10">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Message / Requirements</label>
                        <textarea class="form-control" name="message" rows="3" required></textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Send Inquiry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// 4. Include footer
include 'templates/footer.php';
?>
