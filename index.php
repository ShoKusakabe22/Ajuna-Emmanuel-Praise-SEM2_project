<?php
require_once __DIR__ . '/config/db.php';

$pdo = getDBConnection();
$page_title = 'Building Lasting Value Across East Africa';

// Fetch Featured Gallery Images dynamically from MySQL
$featuredImages = $pdo->query("
    SELECT g.id, g.title, g.description, g.image_path, c.name AS category_name
    FROM gallery_images g
    LEFT JOIN gallery_categories c ON g.category_id = c.id
    WHERE g.is_featured = 1
    ORDER BY g.created_at DESC
    LIMIT 3
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="flex-grow-1">
    <!-- Hero Section with Dual Background Video & Particle Canvas -->
    <section id="hero" class="position-relative overflow-hidden min-vh-100 d-flex align-items-center text-light bg-darker">
        <canvas id="hero-canvas" class="hero-canvas position-absolute top-0 start-0 w-100 h-100"></canvas>
        
        <video autoplay loop muted playsinline class="video-bg position-absolute top-0 start-0 w-100 h-100 object-fit-cover opacity-25">
            <source src="assets/videos/hero-video.mp4" type="video/mp4">
            <source src="assets/videos/hero-videoB.mp4" type="video/mp4">
        </video>
        
        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>

        <div class="container position-relative z-2 py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-inline-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-gold text-dark px-3 py-1 text-uppercase fw-bold small">Enterprise Group</span>
                        <span class="text-gold small fw-semibold">Kampala &bull; Nairobi &bull; Mombasa &bull; Kigali</span>
                    </div>

                    <h1 class="hero-title display-3 fw-bold mb-3" style="font-family: var(--font-serif); line-height: 1.15;">
                        Building Value.<br>
                        Driving Regional Growth.<br>
                        Creating Impact.
                    </h1>

                    <p class="lead text-secondary mb-4" style="max-width: 620px;">
                        Vitora Holdings is a premier East African conglomerate deploying catalytic capital, enterprise telematics, and cross-border supply chains.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="services.php" class="btn btn-gold btn-lg px-4 py-2.5 fw-bold shadow-sm">
                            <i class="bi bi-briefcase-fill me-2"></i> Explore Services
                        </a>
                        <a href="gallery.php" class="btn btn-outline-gold btn-lg px-4 py-2.5 fw-semibold">
                            <i class="bi bi-images me-2"></i> Operations Gallery
                        </a>
                        <a href="contact.php" class="btn btn-link text-light text-decoration-none d-flex align-items-center px-3">
                            Contact Advisory Desk <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Stats Bar -->
    <section class="py-5 bg-navy border-bottom border-gold-subtle text-light">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3">
                    <div class="h2 fw-bold text-gold mb-1" style="font-family: var(--font-serif);">$50M+</div>
                    <div class="small text-uppercase text-secondary tracking-wider">Capital Deployed</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="h2 fw-bold text-gold mb-1" style="font-family: var(--font-serif);">12,000+</div>
                    <div class="small text-uppercase text-secondary tracking-wider">Smallholder Partners</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="h2 fw-bold text-gold mb-1" style="font-family: var(--font-serif);">4 Core</div>
                    <div class="small text-uppercase text-secondary tracking-wider">Business Pillars</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="h2 fw-bold text-gold mb-1" style="font-family: var(--font-serif);">4 EAC</div>
                    <div class="small text-uppercase text-secondary tracking-wider">Operational Hubs</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Business Pillars -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Our Diversified Model</span>
                <h2 class="display-6 fw-bold" style="font-family: var(--font-serif);">Strategic Business Pillars</h2>
                <p class="text-secondary mx-auto" style="max-width: 600px;">
                    Four high-impact sectors driving sustainable commercial growth across East Africa.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="text-gold fs-2 mb-3"><i class="bi bi-cup-hot-fill"></i></div>
                        <h5 class="fw-bold mb-2" style="font-family: var(--font-serif);">Specialty Coffee</h5>
                        <p class="text-secondary small flex-grow-1">
                            Direct-trade Grade 1 Arabica micro-lots partnering with 12,000+ farming cooperatives across Mt. Elgon and Great Lakes origins.
                        </p>
                        <a href="services.php" class="text-gold small fw-semibold text-decoration-none mt-2">Explore B2B Desk &rarr;</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="text-gold fs-2 mb-3"><i class="bi bi-truck-front-fill"></i></div>
                        <h5 class="fw-bold mb-2" style="font-family: var(--font-serif);">Fuel Eco Tech</h5>
                        <p class="text-secondary small flex-grow-1">
                            IoT fleet telematics, GPS vehicle monitoring, and real-time fuel efficiency analytics reducing carbon emissions and pilferage.
                        </p>
                        <a href="services.php" class="text-gold small fw-semibold text-decoration-none mt-2">Fleet Integration &rarr;</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="text-gold fs-2 mb-3"><i class="bi bi-box-seam-fill"></i></div>
                        <h5 class="fw-bold mb-2" style="font-family: var(--font-serif);">Regional Freight</h5>
                        <p class="text-secondary small flex-grow-1">
                            Bonded transit warehousing, EAC cross-border customs brokerage, and FOB Mombasa container export logistics.
                        </p>
                        <a href="services.php" class="text-gold small fw-semibold text-decoration-none mt-2">Logistics Hub &rarr;</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="text-gold fs-2 mb-3"><i class="bi bi-heart-pulse-fill"></i></div>
                        <h5 class="fw-bold mb-2" style="font-family: var(--font-serif);">SEAL Healthcare</h5>
                        <p class="text-secondary small flex-grow-1">
                            Regional distribution of tactical trauma wound sprays, rapid surgical closures, and critical clinical care supplies.
                        </p>
                        <a href="services.php" class="text-gold small fw-semibold text-decoration-none mt-2">Medical Procurement &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Featured Gallery Highlight (Live from MySQL) -->
    <section class="py-5 bg-navy text-light border-top border-bottom border-gold-subtle">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
                <div>
                    <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Live from Database</span>
                    <h2 class="h3 fw-bold mb-0" style="font-family: var(--font-serif);">Featured Operational Visuals</h2>
                </div>
                <a href="gallery.php" class="btn btn-outline-gold btn-sm"><i class="bi bi-grid-3x3-gap-fill me-1"></i> View Complete Dynamic Gallery</a>
            </div>

            <div class="row g-4">
                <?php foreach ($featuredImages as $fImg): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-card h-100">
                            <div class="gallery-img-wrapper">
                                <img src="<?php echo htmlspecialchars($fImg['image_path']); ?>" alt="<?php echo htmlspecialchars($fImg['title']); ?>" onerror="this.src='assets/images/logo1.jpg';">
                            </div>
                            <div class="p-3">
                                <span class="badge bg-navy text-gold border border-gold-subtle small mb-2"><?php echo htmlspecialchars($fImg['category_name'] ?? 'Pillar'); ?></span>
                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($fImg['title']); ?></h6>
                                <p class="text-secondary small mb-0"><?php echo htmlspecialchars($fImg['description']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Partner Voices</span>
                <h2 class="display-6 fw-bold" style="font-family: var(--font-serif);">Trusted by Regional Leaders</h2>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="text-gold fs-4 mb-2"><i class="bi bi-quote"></i></div>
                        <p class="text-secondary small fst-italic flex-grow-1">
                            "Vitora Holdings brought not just FOB export financing, but on-ground washing station quality controls that unlocked direct-trade premiums for 1,200 coffee farming families."
                        </p>
                        <div class="d-flex align-items-center gap-3 mt-3 pt-3 border-top border-secondary-subtle">
                            <img src="assets/images/testimonial-james-mukasa.jpg" alt="James Mukasa" class="rounded-circle object-fit-cover" style="width: 48px; height: 48px;" onerror="this.src='assets/images/logo1.jpg';">
                            <div>
                                <div class="fw-bold small">James Mukasa</div>
                                <div class="text-gold" style="font-size: 11px;">CEO, GreenFields Agri-Tech Cooperative</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="text-gold fs-4 mb-2"><i class="bi bi-quote"></i></div>
                        <p class="text-secondary small fst-italic flex-grow-1">
                            "Deploying Fuel Eco Tech telematics slashed our fleet fuel pilferage by 28% across the Northern Transit Corridor between Mombasa and Kampala within 90 days."
                        </p>
                        <div class="d-flex align-items-center gap-3 mt-3 pt-3 border-top border-secondary-subtle">
                            <img src="assets/images/testimonial-robert-ochieng.jpg" alt="Robert Ochieng" class="rounded-circle object-fit-cover" style="width: 48px; height: 48px;" onerror="this.src='assets/images/logo1.jpg';">
                            <div>
                                <div class="fw-bold small">Robert Ochieng</div>
                                <div class="text-gold" style="font-size: 11px;">Operations Director, Atlas Regional Freight</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="text-gold fs-4 mb-2"><i class="bi bi-quote"></i></div>
                        <p class="text-secondary small fst-italic flex-grow-1">
                            "The responsiveness of Vitora's advisory desk and transparency in contract terms makes them the premier commercial partner in the East African Community."
                        </p>
                        <div class="d-flex align-items-center gap-3 mt-3 pt-3 border-top border-secondary-subtle">
                            <img src="assets/images/testimonial-amara-nankunda.jpg" alt="Amara Nankunda" class="rounded-circle object-fit-cover" style="width: 48px; height: 48px;" onerror="this.src='assets/images/logo1.jpg';">
                            <div>
                                <div class="fw-bold small">Amara Nankunda</div>
                                <div class="text-gold" style="font-size: 11px;">Founder, PaySwift & Artisan Foods</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="py-5 bg-navy text-light border-top border-gold-subtle text-center">
        <div class="container py-4">
            <h2 class="display-6 fw-bold mb-3" style="font-family: var(--font-serif);">Ready to Partner with Vitora Holdings?</h2>
            <p class="lead text-secondary mx-auto mb-4" style="max-width: 600px;">
                Access our dynamic portal to submit inquiries, review allocations, or register for customized telematics reports.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="contact.php" class="btn btn-gold btn-lg px-4 fw-bold">Initiate Discussion</a>
                <a href="register.php" class="btn btn-outline-gold btn-lg px-4">Create Enterprise Account</a>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
