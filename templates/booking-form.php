<?php
/**
 * Reusable Booking Form Component
 * Can be used on package details, hotels, or standalone booking page
 */
?>
<div class="booking-form-container bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4">Book This Tour</h3>
    
    <form action="<?php echo BASE_URL; ?>/process-booking.php" method="POST" id="bookingForm" class="needs-validation" novalidate>
        <?php echo csrf_field(); ?>
        
        <!-- Hidden fields for context -->
        <?php if (isset($package)): ?>
            <input type="hidden" name="type" value="package">
            <input type="hidden" name="item_id" value="<?php echo $package['id']; ?>">
            <input type="hidden" name="item_name" value="<?php echo clean_output($package['title']); ?>">
        <?php elseif (isset($hotel)): ?>
            <input type="hidden" name="type" value="hotel">
            <input type="hidden" name="item_id" value="<?php echo $hotel['id']; ?>">
            <input type="hidden" name="item_name" value="<?php echo clean_output($hotel['name']); ?>">
        <?php else: ?>
            <input type="hidden" name="type" value="general">
        <?php endif; ?>
        
        <div class="mb-3">
            <label for="customer_name" class="form-label">Full Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="customer_name" name="customer_name" required value="<?php echo is_logged_in() ? get_current_user()['full_name'] : ''; ?>">
            <div class="invalid-feedback">Please enter your name.</div>
        </div>
        
        <div class="mb-3">
            <label for="customer_email" class="form-label">Email Address <span class="text-danger">*</span></label>
            <input type="email" class="form-control" id="customer_email" name="customer_email" required value="<?php echo is_logged_in() ? get_current_user()['email'] : ''; ?>">
            <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>
        
        <div class="mb-3">
            <label for="customer_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">+91</span>
                <input type="tel" class="form-control" id="customer_phone" name="customer_phone" pattern="[0-9]{10}" required placeholder="10-digit mobile number" value="<?php echo is_logged_in() && isset(get_current_user()['phone']) ? get_current_user()['phone'] : ''; ?>">
                <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="travel_date" class="form-label">Travel Date <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="travel_date" name="travel_date" required min="<?php echo date('Y-m-d'); ?>">
                <div class="invalid-feedback">Please select a travel date.</div>
            </div>
            <div class="col-md-3 mb-3">
                <label for="num_adults" class="form-label">Adults <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="num_adults" name="num_adults" min="1" value="2" required>
            </div>
            <div class="col-md-3 mb-3">
                <label for="num_children" class="form-label">Children</label>
                <input type="number" class="form-control" id="num_children" name="num_children" min="0" value="0">
                <div class="form-text text-muted" style="font-size: 0.75rem;">(Below 12 yrs)</div>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="notes" class="form-label">Special Requests / Notes</label>
            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Any specific requirements..."></textarea>
        </div>
        
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-paper-plane me-2"></i> Send Inquiry
            </button>
        </div>
        
        <div class="mt-3 text-center">
            <small class="text-muted">Our travel experts will contact you shortly.</small>
        </div>
    </form>
</div>

<script>
// Logic to set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
    var yyyy = today.getFullYear();
    today = yyyy + '-' + mm + '-' + dd;
    document.getElementById("travel_date").setAttribute("min", today);
});
</script>
