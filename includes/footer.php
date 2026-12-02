    <!-- Main Footer -->
    <footer class="mt-auto bg-darker text-light pt-5 pb-4 border-top border-secondary-subtle">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-3 brand-text">VITORA <span class="brand-accent">HOLDINGS</span></h5>
                    <p class="text-secondary small pe-lg-4">
                        A diversified Pan-African corporate group building long-term sustainable value across agribusiness, logistics, fleet telematics, and health solutions.
                    </p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="text-gold text-uppercase fw-semibold mb-3 small tracking-wider">Navigation</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="<?php echo $base_url; ?>index.php" class="text-secondary text-decoration-none hover-gold">Home</a></li>
                        <li><a href="<?php echo $base_url; ?>about.php" class="text-secondary text-decoration-none hover-gold">About Us</a></li>
                        <li><a href="<?php echo $base_url; ?>services.php" class="text-secondary text-decoration-none hover-gold">Services</a></li>
                        <li><a href="<?php echo $base_url; ?>gallery.php" class="text-secondary text-decoration-none hover-gold">Photo Gallery</a></li>
                        <li><a href="<?php echo $base_url; ?>contact.php" class="text-secondary text-decoration-none hover-gold">Contact Desk</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 col-6">
                    <h6 class="text-gold text-uppercase fw-semibold mb-3 small tracking-wider">Dynamic Portal</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <?php if (isLoggedIn()): ?>
                            <?php if (isAdmin()): ?>
                                <li><a href="<?php echo $base_url; ?>admin/dashboard.php" class="text-secondary text-decoration-none hover-gold">Admin Dashboard</a></li>
                                <li><a href="<?php echo $base_url; ?>admin/gallery.php" class="text-secondary text-decoration-none hover-gold">Manage Gallery</a></li>
                                <li><a href="<?php echo $base_url; ?>admin/contacts.php" class="text-secondary text-decoration-none hover-gold">Client Inquiries</a></li>
                                <li><a href="<?php echo $base_url; ?>admin/quotes.php" class="text-secondary text-decoration-none hover-gold">B2B Quotations</a></li>
                            <?php else: ?>
                                <li><a href="<?php echo $base_url; ?>user/dashboard.php" class="text-secondary text-decoration-none hover-gold">Client Dashboard</a></li>
                            <?php endif; ?>
                            <li><a href="<?php echo $base_url; ?>logout.php" class="text-danger text-decoration-none">Sign Out</a></li>
                        <?php else: ?>
                            <li><a href="<?php echo $base_url; ?>login.php" class="text-secondary text-decoration-none hover-gold">Client Sign In</a></li>
                            <li><a href="<?php echo $base_url; ?>register.php" class="text-secondary text-decoration-none hover-gold">Register Account</a></li>
                        <?php endif; ?>
                        <li><span class="text-muted">Google CAPTCHA Protected</span></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-gold text-uppercase fw-semibold mb-3 small tracking-wider">Kampala Headquarters</h6>
                    <p class="small text-secondary mb-2">
                        <i class="bi bi-geo-alt-fill text-gold me-2"></i> Plot 14, Lumumba Avenue, Nakasero, Kampala, Uganda
                    </p>
                    <p class="small text-secondary mb-2">
                        <i class="bi bi-telephone-fill text-gold me-2"></i> +256 700 000 000 / +256 414 123 456
                    </p>
                    <p class="small text-secondary mb-0">
                        <i class="bi bi-envelope-fill text-gold me-2"></i> info@vitoraholdings.com
                    </p>
                </div>
            </div>
            
            <hr class="border-secondary opacity-25">
            
            <div class="row align-items-center small text-secondary">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    &copy; <?php echo date('Y'); ?> <strong>Vitora Holdings</strong>. All Rights Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="badge bg-navy border border-gold-subtle text-light fw-normal py-1 px-2">
                        Academic Project &bull; SITM Semester II Dynamic Web
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top shadow" id="backToTopBtn" title="Back to Top" aria-label="Back to Top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap 5.3.3 Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Main Application Scripts -->
    <script src="<?php echo $base_url; ?>assets/js/main.js"></script>

    <?php if (isset($extra_scripts)) echo $extra_scripts; ?>
</body>
</html>
