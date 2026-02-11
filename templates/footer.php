<!-- Footer -->
<footer class="footer bg-dark text-white pt-5 pb-3 mt-auto">
    <div class="container">
        <div class="row g-4">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6">
                <h4 class="mb-4 text-primary fw-bold"><?php echo SITE_NAME; ?></h4>
                <p class="text-white-50"><?php echo SITE_DESCRIPTION; ?></p>
                <div class="contact-info mt-4">
                    <p class="mb-2"><i class="fas fa-map-marker-alt text-primary me-2"></i> <?php echo COMPANY_ADDRESS; ?></p>
                    <p class="mb-2"><i class="fas fa-phone-alt text-primary me-2"></i> <?php echo COMPANY_PHONE; ?></p>
                    <p class="mb-2"><i class="fas fa-envelope text-primary me-2"></i> <?php echo COMPANY_EMAIL; ?></p>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="mb-4 text-white">Quick Links</h5>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>/index.php" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>/packages.php" class="text-white-50 text-decoration-none">Packages</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>/destinations.php" class="text-white-50 text-decoration-none">Destinations</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>/hotels.php" class="text-white-50 text-decoration-none">Hotels</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>/about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>/contact.php" class="text-white-50 text-decoration-none">Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Services -->
            <div class="col-lg-2 col-md-6">
                <h5 class="mb-4 text-white">Services</h5>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Tour Packages</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Hotel Booking</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Car Rental</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Flight Booking</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Train Tickets</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Event Management</a></li>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div class="col-lg-4 col-md-6">
                <h5 class="mb-4 text-white">Newsletter</h5>
                <p class="text-white-50">Subscribe to our newsletter for latest updates and offers.</p>
                <form class="mt-3">
                    <div class="input-group">
                        <input type="email" class="form-control bg-transparent text-white border-secondary" placeholder="Your Email Address">
                        <button class="btn btn-primary" type="button"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
                <div class="social-links mt-4">
                    <a href="<?php echo FACEBOOK_URL; ?>" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo INSTAGRAM_URL; ?>" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo TWITTER_URL; ?>" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        
        <hr class="border-secondary my-4">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-white-50">&copy; <?php echo date('Y'); ?> <span class="text-white"><?php echo SITE_NAME; ?></span>. All Rights Reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0 text-white-50">Designed by <a href="#" class="text-white-50 text-decoration-none">Rishi Technologies</a></p>
            </div>
        </div>
    </div>
</footer>

<!-- To Top Button -->
<a href="#" class="btn btn-primary rounded-circle back-to-top" style="position: fixed; bottom: 20px; right: 20px; display: none;"><i class="fas fa-arrow-up"></i></a>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo ASSETS_URL; ?>/js/script.js"></script>

<?php if (isset($extra_scripts)): ?>
    <?php echo $extra_scripts; ?>
<?php endif; ?>

</body>
</html>
