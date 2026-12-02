<?php
require_once __DIR__ . '/config/db.php';

$page_title = 'Operational Pillars & Commercial Services';
$quoteSuccess = '';
$quoteError = '';

$prefillName = isLoggedIn() ? $_SESSION['user_name'] : '';
$prefillEmail = isLoggedIn() ? $_SESSION['user_email'] : '';

// Process B2B Quote Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'request_quote') {
    $company = sanitizeInput($_POST['company_name'] ?? '');
    $person  = sanitizeInput($_POST['contact_person'] ?? '');
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone   = sanitizeInput($_POST['phone'] ?? '');
    $pillar  = sanitizeInput($_POST['pillar'] ?? '');
    $volume  = sanitizeInput($_POST['volume'] ?? '');
    $specs   = sanitizeInput($_POST['specifications'] ?? '');

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $quoteError = 'Security token expired. Please refresh and try again.';
    } elseif (empty($company) || empty($person) || empty($email) || empty($pillar) || empty($specs)) {
        $quoteError = 'Please complete all mandatory quotation fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $quoteError = 'Please provide a valid business email address.';
    } else {
        $pdo = getDBConnection();
        $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
        
        $stmt = $pdo->prepare("
            INSERT INTO quote_requests (user_id, company_name, contact_person, email, phone, pillar, estimated_volume, specifications, status)
            VALUES (:uid, :company, :person, :email, :phone, :pillar, :volume, :specs, 'pending')
        ");
        $success = $stmt->execute([
            ':uid'     => $userId,
            ':company' => $company,
            ':person'  => $person,
            ':email'   => $email,
            ':phone'   => $phone,
            ':pillar'  => $pillar,
            ':volume'  => $volume,
            ':specs'   => $specs
        ]);

        if ($success) {
            $quoteSuccess = 'Your commercial B2B quotation request has been recorded. Our procurement officers will prepare a formal schedule within 24 hours.';
        } else {
            $quoteError = 'Database failure while registering your quotation request.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="flex-grow-1">
    <!-- Hero Banner -->
    <section class="py-5 bg-navy border-bottom border-gold-subtle text-light text-center">
        <div class="container py-4">
            <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">B2B Solutions</span>
            <h1 class="display-5 fw-bold mb-3" style="font-family: var(--font-serif);">Commercial Services & Operations</h1>
            <p class="lead text-secondary mx-auto" style="max-width: 650px;">
                Specialized enterprise execution in green coffee export, IoT fleet monitoring, bonded transit logistics, and trauma healthcare distribution.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <?php if ($quoteSuccess): ?>
                <div class="alert alert-success alert-dismissible fade show p-4 mb-5 border-start border-4 border-success" role="alert">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill fs-2 text-success"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Quotation Docket Registered</h5>
                            <p class="mb-0 text-secondary"><?php echo htmlspecialchars($quoteSuccess); ?></p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($quoteError): ?>
                <div class="alert alert-danger alert-dismissible fade show p-4 mb-5 border-start border-4 border-danger" role="alert">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-exclamation-triangle-fill fs-2 text-danger"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Submission Review Needed</h5>
                            <p class="mb-0"><?php echo htmlspecialchars($quoteError); ?></p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- 4 Detailed Pillar Cards -->
            <div class="row g-5">
                <!-- Pillar 1: Coffee -->
                <div class="col-lg-6">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="position-relative rounded-3 overflow-hidden mb-3" style="height: 220px;">
                            <img src="assets/images/strategic-capital.jpg" alt="Specialty Coffee" class="w-100 h-100 object-fit-cover" onerror="this.src='assets/images/logo1.jpg';">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-gold text-dark">Agroforestry</span>
                        </div>
                        <h4 class="fw-bold mb-2 text-gold" style="font-family: var(--font-serif);">Vitorra Specialty Coffee & Agroforestry</h4>
                        <p class="text-secondary small flex-grow-1" style="line-height: 1.7;">
                            Direct-trade Grade 1 Arabica (Bugisu, Yirgacheffe, Nyeri Peaberry) and high-altitude Fine Robusta micro-lots partnered with 12,000+ smallholder farmers across Uganda, Ethiopia, Kenya, and Rwanda. Fully traceable lots with SCA cup scores ranging from 84.5 to 88.0.
                        </p>
                        <ul class="list-unstyled small text-secondary mb-4">
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>FOB Mombasa Containerized Direct-Shipment</li>
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Eco-friendly Wet & Dry Mill Processing</li>
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Organic & Rainforest Alliance Cooperative Certifications</li>
                        </ul>
                        <button class="btn btn-gold w-100" data-bs-toggle="modal" data-bs-target="#quoteModal" data-pillar="Specialty Coffee & Agroforestry">
                            <i class="bi bi-clipboard-plus me-1"></i> Request Coffee Export Allocation
                        </button>
                    </div>
                </div>

                <!-- Pillar 2: Fuel Eco Tech -->
                <div class="col-lg-6">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="position-relative rounded-3 overflow-hidden mb-3" style="height: 220px;">
                            <img src="assets/images/local-expertise.jpg" alt="Fleet Telematics" class="w-100 h-100 object-fit-cover" onerror="this.src='assets/images/logo1.jpg';">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-gold text-dark">IoT & Telematics</span>
                        </div>
                        <h4 class="fw-bold mb-2 text-gold" style="font-family: var(--font-serif);">Fuel Eco Tech Solutions</h4>
                        <p class="text-secondary small flex-grow-1" style="line-height: 1.7;">
                            Cutting-edge fleet telematics, GPS vehicle monitoring, ultrasonic digital fuel tank level sensors, and CAN-bus engine diagnostics. Designed to eliminate fuel siphoning and optimize transit routing across EAC cross-border corridors.
                        </p>
                        <ul class="list-unstyled small text-secondary mb-4">
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Real-Time Fuel Theft & Anti-Siphon Alerts</li>
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Sub-second Satellite GPS Tracking</li>
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>API Integrations for SAP, Oracle, and Fleet ERPs</li>
                        </ul>
                        <button class="btn btn-gold w-100" data-bs-toggle="modal" data-bs-target="#quoteModal" data-pillar="Fuel Eco Tech Solutions">
                            <i class="bi bi-truck me-1"></i> Request Fleet Telematics Quote
                        </button>
                    </div>
                </div>

                <!-- Pillar 3: Logistics -->
                <div class="col-lg-6">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="position-relative rounded-3 overflow-hidden mb-3" style="height: 220px;">
                            <img src="assets/images/hands-on-partnership.jpg" alt="Logistics Freight" class="w-100 h-100 object-fit-cover" onerror="this.src='assets/images/logo1.jpg';">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-gold text-dark">Supply Chain</span>
                        </div>
                        <h4 class="fw-bold mb-2 text-gold" style="font-family: var(--font-serif);">Regional Freight & Logistics</h4>
                        <p class="text-secondary small flex-grow-1" style="line-height: 1.7;">
                            Bonded transit warehousing in Kampala and Nairobi, customs clearing brokerage, container staging, and long-haul refrigerated cold-chain transit linking the Northern Corridor to the Port of Mombasa and Dar es Salaam.
                        </p>
                        <ul class="list-unstyled small text-secondary mb-4">
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Licensed Bonded Customs Warehousing</li>
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Cross-Border Transit Guarantees (RCTG)</li>
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Pharmaceutical & Agri Cold-Chain Trailers</li>
                        </ul>
                        <button class="btn btn-gold w-100" data-bs-toggle="modal" data-bs-target="#quoteModal" data-pillar="Regional Freight & Logistics">
                            <i class="bi bi-box-seam me-1"></i> Request Transit Quotation
                        </button>
                    </div>
                </div>

                <!-- Pillar 4: Healthcare -->
                <div class="col-lg-6">
                    <div class="dashboard-card h-100 d-flex flex-column">
                        <div class="position-relative rounded-3 overflow-hidden mb-3" style="height: 220px;">
                            <img src="assets/images/logo1.jpg" alt="SEAL Healthcare" class="w-100 h-100 object-fit-cover" onerror="this.src='assets/images/logo.jpg';">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-gold text-dark">Health Technologies</span>
                        </div>
                        <h4 class="fw-bold mb-2 text-gold" style="font-family: var(--font-serif);">SEAL Healthcare Solutions</h4>
                        <p class="text-secondary small flex-grow-1" style="line-height: 1.7;">
                            Regional distribution of tactical trauma wound sprays, rapid surgical wound closures, and emergency clinical supplies for medical centers, security services, and international humanitarian relief missions throughout East Africa.
                        </p>
                        <ul class="list-unstyled small text-secondary mb-4">
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Hemostatic Rapid Trauma Aerosol Sprays</li>
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Non-Invasive Micro-Staple Suture Devices</li>
                            <li><i class="bi bi-check2-circle text-gold me-2"></i>Institutional Ministry of Health Wholesale Supply</li>
                        </ul>
                        <button class="btn btn-gold w-100" data-bs-toggle="modal" data-bs-target="#quoteModal" data-pillar="SEAL Healthcare Solutions">
                            <i class="bi bi-heart-pulse me-1"></i> Request Medical Procurement
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- B2B Quotation Modal Form -->
    <div class="modal fade" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-navy text-light border border-gold-subtle">
                <div class="modal-header border-secondary-subtle">
                    <h5 class="modal-title fw-bold text-gold" id="quoteModalLabel">
                        <i class="bi bi-file-earmark-spreadsheet me-2"></i>Commercial Quotation Desk
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="services.php">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="action" value="request_quote">
                    <div class="modal-body small">
                        <p class="text-secondary mb-4">
                            Submit your operational requirements directly to our commercial pricing desk. Details are recorded into our enterprise database and dispatched to account officers.
                        </p>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="company_name" class="form-label fw-semibold">Company / Entity Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="company_name" name="company_name" placeholder="e.g. Atlas Cargo Ltd" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contact_person" class="form-label fw-semibold">Contact Representative <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="contact_person" name="contact_person" value="<?php echo htmlspecialchars($prefillName); ?>" placeholder="Full Name" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="quote_email" class="form-label fw-semibold">Business Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="quote_email" name="email" value="<?php echo htmlspecialchars($prefillEmail); ?>" placeholder="name@company.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="quote_phone" class="form-label fw-semibold">Phone Number / WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="quote_phone" name="phone" placeholder="+256 700 000 000" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="pillarSelect" class="form-label fw-semibold">Operational Pillar <span class="text-danger">*</span></label>
                                <select class="form-select" id="pillarSelect" name="pillar" required>
                                    <option value="Specialty Coffee & Agroforestry">Specialty Coffee & Agroforestry</option>
                                    <option value="Fuel Eco Tech Solutions">Fuel Eco Tech Solutions</option>
                                    <option value="Regional Freight & Logistics">Regional Freight & Logistics</option>
                                    <option value="SEAL Healthcare Solutions">SEAL Healthcare Solutions</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="volume" class="form-label fw-semibold">Estimated Volume / Scale</label>
                                <input type="text" class="form-control" id="volume" name="volume" placeholder="e.g. 20 Metric Tons / 40 Commercial Trucks">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="specifications" class="form-label fw-semibold">Detailed Technical Specifications <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="specifications" name="specifications" rows="4" placeholder="Detail specific origins, delivery ports, telematics protocols, or procurement schedules..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary-subtle">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gold fw-bold px-4">
                            <i class="bi bi-send-fill me-1"></i> Register Commercial Quote
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    // Autofill selected pillar when clicking request buttons
    document.addEventListener('DOMContentLoaded', function() {
        var quoteModal = document.getElementById('quoteModal');
        if (quoteModal) {
            quoteModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var pillar = button.getAttribute('data-pillar');
                if (pillar) {
                    var select = document.getElementById('pillarSelect');
                    if (select) {
                        select.value = pillar;
                    }
                }
            });
        }
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
