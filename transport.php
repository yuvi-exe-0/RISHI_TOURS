<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific setup
$page_title = 'Transport Services';
$meta_description = 'Rent cars, buses, and tempo travellers for your journey. Affordable rates and well-maintained fleet.';

// 3. Fetch Vehicles
$query = "SELECT * FROM vehicles WHERE status = 'available' ORDER BY price_per_km ASC";
$vehicles = db_select($query);

// 4. Include header
include 'templates/header.php';
?>

<!-- Header Banner -->
<div class="bg-primary py-5 text-white mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Transport Services</h1>
        <p class="lead">Safe and comfortable travel with our well-maintained fleet</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h2 class="fw-bold mb-4">Why Choose Our Transport?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-3 border rounded h-100 shadow-sm">
                        <i class="fas fa-car fa-2x text-primary mb-3"></i>
                        <h5>Well Maintained</h5>
                        <p class="small text-muted mb-0">Regularly serviced vehicles for a breakdown-free journey.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded h-100 shadow-sm">
                        <i class="fas fa-user-tie fa-2x text-primary mb-3"></i>
                        <h5>Expert Drivers</h5>
                        <p class="small text-muted mb-0">Experienced, licensed, and courteous chauffeurs.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded h-100 shadow-sm">
                        <i class="fas fa-money-bill-wave fa-2x text-primary mb-3"></i>
                        <h5>Transparent Pricing</h5>
                        <p class="small text-muted mb-0">No hidden charges. Clear tariff for per-km and packages.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fleet Listing -->
    <h3 class="fw-bold mb-4">Our Fleet</h3>
    
    <?php if (empty($vehicles)): ?>
        <div class="alert alert-info text-center py-5">
            <h4>No vehicles available</h4>
            <p>Please contact us directly for transport requirements.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($vehicles as $vehicle): ?>
                <?php 
                    $vehicle_img = !empty($vehicle['image']) ? get_image_url($vehicle['image'], 'vehicles') : get_placeholder_image('vehicles');
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?php echo $vehicle_img; ?>" class="card-img-top" alt="<?php echo clean_output($vehicle['name']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="card-title fw-bold mb-0"><?php echo clean_output($vehicle['name']); ?></h4>
                                <span class="badge bg-secondary text-uppercase"><?php echo $vehicle['type']; ?></span>
                            </div>
                            
                            <ul class="list-unstyled mb-4">
                                <li class="mb-2"><i class="fas fa-users text-primary me-2"></i> Capacity: <strong><?php echo $vehicle['capacity']; ?> + 1 (Driver)</strong></li>
                                <li class="mb-2"><i class="fas fa-snowflake text-primary me-2"></i> Air Conditioned: <strong>Yes</strong></li>
                                <li class="mb-2"><i class="fas fa-music text-primary me-2"></i> Music System: <strong>Yes</strong></li>
                            </ul>
                            
                            <div class="bg-light p-3 rounded mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Rate Per KM:</span>
                                    <span class="fw-bold">₹<?php echo $vehicle['price_per_km']; ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Day Rental (8h/80km):</span>
                                    <span class="fw-bold">₹<?php echo $vehicle['price_per_day']; ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Driver Allowance:</span>
                                    <span class="fw-bold">₹<?php echo $vehicle['driver_allowance']; ?>/day</span>
                                </div>
                            </div>
                            
                            <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#bookingModal<?php echo $vehicle['id']; ?>">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Booking Modal -->
                <div class="modal fade" id="bookingModal<?php echo $vehicle['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Book <?php echo clean_output($vehicle['name']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="process-booking.php" method="POST" class="needs-validation" novalidate>
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="type" value="transport">
                                    <input type="hidden" name="item_id" value="<?php echo $vehicle['id']; ?>">
                                    <input type="hidden" name="item_name" value="<?php echo clean_output($vehicle['name']); ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" class="form-control" name="customer_name" required value="<?php echo is_logged_in() ? get_current_user()['full_name'] : ''; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="tel" class="form-control" name="customer_phone" required value="<?php echo is_logged_in() && isset(get_current_user()['phone']) ? get_current_user()['phone'] : ''; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Travel Date</label>
                                        <input type="date" class="form-control" name="travel_date" required min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Pickup Location</label>
                                        <input type="text" class="form-control" name="pickup_location" required placeholder="Enter pickup address">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Drop Location/Itinerary</label>
                                        <textarea class="form-control" name="notes" rows="2" placeholder="Where do you want to go?"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Send Request</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
// 5. Include footer
include 'templates/footer.php';
?>
