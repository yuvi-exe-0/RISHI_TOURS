<?php
// 1. Include configuration
require_once 'config/config.php';

// 2. Page specific setup
$page_title = 'Contact Us';
$meta_description = 'Get in touch with Rishi Tours & Travels. Visit our office in Indore or call us for travel inquiries.';

// 3. Include header
include 'templates/header.php';
?>

<!-- Header Banner -->
<div class="bg-primary py-5 text-white mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Contact Us</h1>
        <p class="lead">We're here to help you plan your next adventure</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Contact Info -->
        <div class="col-lg-4 mb-5 mb-lg-0">
            <h3 class="fw-bold mb-4">Get In Touch</h3>
            
            <div class="d-flex mb-4">
                <div class="flex-shrink-0 btn-square bg-light rounded text-primary p-3 me-3">
                    <i class="fas fa-map-marker-alt fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold">Our Office</h5>
                    <p class="text-muted"><?php echo COMPANY_ADDRESS; ?></p>
                </div>
            </div>
            
            <div class="d-flex mb-4">
                <div class="flex-shrink-0 btn-square bg-light rounded text-primary p-3 me-3">
                    <i class="fas fa-phone-alt fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold">Phone Number</h5>
                    <p class="text-muted"><?php echo COMPANY_PHONE; ?></p>
                    <small class="text-muted">Mon-Sat, 9am-7pm</small>
                </div>
            </div>
            
            <div class="d-flex mb-4">
                <div class="flex-shrink-0 btn-square bg-light rounded text-primary p-3 me-3">
                    <i class="fas fa-envelope fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold">Email Address</h5>
                    <p class="text-muted"><?php echo COMPANY_EMAIL; ?></p>
                    <small class="text-muted">We reply within 24 hours</small>
                </div>
            </div>
            
            <h4 class="fw-bold mt-5 mb-3">Follow Us</h4>
            <div class="d-flex gap-2">
                <a href="<?php echo FACEBOOK_URL; ?>" class="btn btn-outline-primary rounded-circle"><i class="fab fa-facebook-f"></i></a>
                <a href="<?php echo INSTAGRAM_URL; ?>" class="btn btn-outline-primary rounded-circle"><i class="fab fa-instagram"></i></a>
                <a href="<?php echo TWITTER_URL; ?>" class="btn btn-outline-primary rounded-circle"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="col-lg-8">
            <div class="bg-white p-5 rounded shadow-sm border">
                <h3 class="fw-bold mb-4">Send Us a Message</h3>
                
                <form action="process-inquiry.php" method="POST" class="needs-validation" novalidate id="contactForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="type" value="general">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="customer_name" required value="<?php echo is_logged_in() ? get_current_user()['full_name'] : ''; ?>">
                            <div class="invalid-feedback">Please enter your name.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="customer_email" required value="<?php echo is_logged_in() ? get_current_user()['email'] : ''; ?>">
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" name="customer_phone" required value="<?php echo is_logged_in() && isset(get_current_user()['phone']) ? get_current_user()['phone'] : ''; ?>">
                            <div class="invalid-feedback">Please enter your phone number.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subject</label>
                            <select class="form-select" name="subject">
                                <option>General Inquiry</option>
                                <option>Tour Package</option>
                                <option>Hotel Booking</option>
                                <option>Transport</option>
                                <option>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="message" rows="5" required minlength="10"></textarea>
                        <div class="invalid-feedback">Please enter your message (min 10 chars).</div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Map -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="rounded overflow-hidden shadow-sm" style="height: 400px;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d117925.21662694726!2d75.83404285854655!3d22.72391167431268!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3962fcad1b410ddb%3A0x96e9499791e7c632!2sIndore%2C%20Madhya%20Pradesh!5e0!3m2!1sen!2sin!4v1645524350616!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation script
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()
</script>

<?php
// 4. Include footer
include 'templates/footer.php';
?>
