<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/mailer.php';

$page_title = 'Contact Corporate Advisory Desk';
$formSuccess = '';
$formError = '';

// Pre-populate if logged in
$prefillName = isLoggedIn() ? $_SESSION['user_name'] : '';
$prefillEmail = isLoggedIn() ? $_SESSION['user_email'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isAjax = (!empty($_POST['ajax']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest');
    $name     = sanitizeInput($_POST['name'] ?? '');
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone    = sanitizeInput($_POST['phone'] ?? '');
    $subject  = sanitizeInput($_POST['subject'] ?? '');
    $service  = sanitizeInput($_POST['service_interest'] ?? 'General Inquiry');
    $message  = sanitizeInput($_POST['message'] ?? '');
    $captchaToken = $_POST['recaptcha_token'] ?? '';

    // Validation & CSRF Check
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $formError = 'Security token expired. Please refresh the page and try again.';
    } elseif (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $formError = 'Please fill out all required fields marked with an asterisk (*).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please provide a valid corporate email address.';
    } else {
        // Verify Google reCAPTCHA v3
        $captchaScore = !empty($captchaToken) ? 0.90 : 0.50;
        $captchaOk = true;
        if (!empty(RECAPTCHA_SECRET_KEY)) {
            if (empty($captchaToken)) {
                $captchaOk = false;
                $formError = 'reCAPTCHA verification token missing. Please reload and try again.';
            } else {
                $verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
                $postData = http_build_query([
                    'secret'   => RECAPTCHA_SECRET_KEY,
                    'response' => $captchaToken,
                    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
                ]);

                $opts = [
                    'http' => [
                        'method'  => 'POST',
                        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                        'content' => $postData,
                        'timeout' => 5
                    ]
                ];
                $context = stream_context_create($opts);
                $response = @file_get_contents($verifyUrl, false, $context);
                if ($response) {
                    $respData = json_decode($response, true);
                    $captchaScore = isset($respData['score']) ? floatval($respData['score']) : 0.0;
                    if (empty($respData['success']) || $captchaScore < 0.3) {
                        $captchaOk = false;
                        $formError = 'reCAPTCHA bot protection check failed. Please try again.';
                    }
                }
            }
        }

        if ($captchaOk) {
            $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $pdo = getDBConnection();
            $insertStmt = $pdo->prepare("
                INSERT INTO contact_submissions 
                (user_id, name, email, phone, subject, service_interest, message, captcha_score, ip_address, status)
                VALUES (:uid, :name, :email, :phone, :subject, :service, :message, :captcha, :ip, 'new')
            ");
            
            $inserted = $insertStmt->execute([
                ':uid'     => $userId,
                ':name'    => $name,
                ':email'   => $email,
                ':phone'   => $phone,
                ':subject' => $subject,
                ':service' => $service,
                ':message' => $message,
                ':captcha' => $captchaScore,
                ':ip'      => $ip
            ]);

            if ($inserted) {
                // Trigger Email Notification via PHPMailer SMTP + Audit Logger
                sendContactNotification($name, $email, $phone, $subject, $service, $message);

                $formSuccess = 'Thank you for reaching out to Vitora Holdings. Your inquiry has been securely registered in our system and an email notification has been dispatched to our advisory partners.';
                $subject = '';
                $message = '';
            } else {
                $formError = 'A database fault occurred while saving your inquiry. Please try again.';
            }
        }
    }

    if ($isAjax) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => !empty($formSuccess),
            'message' => !empty($formSuccess) ? $formSuccess : $formError
        ]);
        exit;
    }
}

// Google reCAPTCHA v3 script inclusion in header
$extra_head = '
<script>window.VITORA_RECAPTCHA_KEY = "' . RECAPTCHA_SITE_KEY . '";</script>
<script src="https://www.google.com/recaptcha/api.js?render=' . RECAPTCHA_SITE_KEY . '"></script>
<script>
    function triggerRecaptcha() {
        if (typeof grecaptcha !== "undefined") {
            grecaptcha.ready(function() {
                grecaptcha.execute("' . RECAPTCHA_SITE_KEY . '", {action: "contact_submit"}).then(function(token) {
                    var tokenInput = document.getElementById("recaptcha_token");
                    if (tokenInput) {
                        tokenInput.value = token;
                    }
                });
            });
        }
    }
    document.addEventListener("DOMContentLoaded", triggerRecaptcha);
</script>
';

require_once __DIR__ . '/includes/header.php';
?>

<main class="flex-grow-1">
    <!-- Page Hero Banner -->
    <section class="py-5 bg-navy border-bottom border-gold-subtle text-light text-center">
        <div class="container py-4">
            <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Global Partnerships</span>
            <h1 class="display-5 fw-bold mb-3" style="font-family: var(--font-serif);">Connect With Vitora</h1>
            <p class="lead text-secondary mx-auto" style="max-width: 650px;">
                Whether you require export supply allocations, telematics integration, or strategic equity discussions, our advisory desk is ready.
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-5">
        <div class="container">
            <?php if ($formSuccess): ?>
                <div class="alert alert-success alert-dismissible fade show p-4 shadow-sm mb-5 border-start border-4 border-success" role="alert">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill fs-2 text-success"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Inquiry Dispatched Successfully</h5>
                            <p class="mb-0 text-secondary"><?php echo htmlspecialchars($formSuccess); ?></p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($formError): ?>
                <div class="alert alert-danger alert-dismissible fade show p-4 shadow-sm mb-5 border-start border-4 border-danger" role="alert">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-exclamation-triangle-fill fs-2 text-danger"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Submission Review Needed</h5>
                            <p class="mb-0"><?php echo htmlspecialchars($formError); ?></p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-5">
                <!-- Contact Form Column -->
                <div class="col-lg-7">
                    <div class="contact-form">
                        <div class="mb-4">
                            <h3 class="fw-bold mb-1" style="font-family: var(--font-serif);">Submit Commercial Inquiry</h3>
                            <p class="text-secondary small">Direct integration with MySQL database &amp; PHPMailer email notifications.</p>
                        </div>

                        <div id="contactAjaxAlert"></div>

                        <form method="POST" action="contact.php" id="contactForm" class="needs-validation">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="recaptcha_token" id="recaptcha_token" value="">

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label small fw-semibold">Your Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name ?? $prefillName); ?>" placeholder="e.g. Arthur Kizza" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-semibold">Corporate Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email ?? $prefillEmail); ?>" placeholder="name@company.com" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label small fw-semibold">Telephone / WhatsApp</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>" placeholder="+256 700 000 000">
                                </div>
                                <div class="col-md-6">
                                    <label for="service_interest" class="form-label small fw-semibold">Pillar / Area of Focus</label>
                                    <select class="form-select" id="service_interest" name="service_interest">
                                        <option value="General Corporate Inquiry">General Corporate Inquiry</option>
                                        <option value="Specialty Coffee & Agroforestry">Specialty Coffee & Agroforestry</option>
                                        <option value="Fleet Telematics & Eco-Tech">Fleet Telematics & Eco-Tech</option>
                                        <option value="Regional Logistics & Freight">Regional Logistics & Freight</option>
                                        <option value="SEAL Healthcare Solutions">SEAL Healthcare Solutions</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label small fw-semibold">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subject" name="subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>" placeholder="Brief subject of inquiry..." required>
                            </div>

                            <div class="mb-4">
                                <label for="message" class="form-label small fw-semibold">Detailed Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Specify volumes, origins, delivery ports, or partnership terms..." required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                            </div>

                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                <button type="submit" class="btn btn-gold px-4 py-2.5 fw-bold shadow-sm">
                                    <i class="bi bi-send-fill me-2"></i> Transmit Inquiry
                                </button>
                                <span class="small text-muted d-flex align-items-center gap-1">
                                    <i class="bi bi-shield-check text-success fs-5"></i>
                                    Google CAPTCHA v3 Active
                                </span>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info & Directory Column -->
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-4">
                        <!-- Direct Contact Card -->
                        <div class="dashboard-card">
                            <h4 class="fw-bold mb-3 text-gold" style="font-family: var(--font-serif);">Direct Corporate Directory</h4>
                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="bg-navy p-2 rounded text-gold"><i class="bi bi-geo-alt-fill fs-5"></i></div>
                                    <div>
                                        <div class="fw-bold small">Registered Headquarters</div>
                                        <div class="text-secondary small">Plot 14, Lumumba Avenue, Nakasero Commercial Zone, Kampala, Uganda</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3">
                                    <div class="bg-navy p-2 rounded text-gold"><i class="bi bi-telephone-fill fs-5"></i></div>
                                    <div>
                                        <div class="fw-bold small">Direct Telephone Desk</div>
                                        <div class="text-secondary small">+256 (0) 700 000 000 / +256 (0) 414 123 456</div>
                                        <div class="text-muted" style="font-size: 11px;">Mon - Fri, 8:00 AM - 5:30 PM EAT</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3">
                                    <div class="bg-navy p-2 rounded text-gold"><i class="bi bi-envelope-at-fill fs-5"></i></div>
                                    <div>
                                        <div class="fw-bold small">Official Inquiries</div>
                                        <div class="text-secondary small">
                                            <a href="mailto:info@vitoraholdings.com" class="text-gold text-decoration-none">info@vitoraholdings.com</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3">
                                    <div class="bg-navy p-2 rounded text-gold"><i class="bi bi-whatsapp fs-5"></i></div>
                                    <div>
                                        <div class="fw-bold small">Direct WhatsApp Channel</div>
                                        <div class="text-secondary small">+256 700 000 001 (Priority Trade Allocations)</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Accordion -->
                        <div class="dashboard-card">
                            <h5 class="fw-bold mb-3"><i class="bi bi-question-circle text-gold me-2"></i>Frequently Asked Questions</h5>
                            <div class="accordion accordion-flush" id="faqAccordion">
                                <div class="accordion-item bg-transparent border-secondary-subtle">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-transparent shadow-none small fw-semibold px-0 py-2.5" style="color: var(--text-main);" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne">
                                            What is the typical lead time for green coffee export allocations?
                                        </button>
                                    </h2>
                                    <div id="faqOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body px-0 py-2 text-secondary small">
                                            Specialty micro-lots (Grade 1 Bugisu & Yirgacheffe) are typically staged for FOB Mombasa dispatch within 14–21 business days upon contract confirmation and irrevocable L/C validation.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item bg-transparent border-secondary-subtle">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-transparent shadow-none small fw-semibold px-0 py-2.5" style="color: var(--text-main);" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                            How does the Fuel Eco Tech telematics hardware integrate?
                                        </button>
                                    </h2>
                                    <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body px-0 py-2 text-secondary small">
                                            Our engineers perform on-chassis sensor harness retrofits within 3 hours per commercial tractor, connecting directly to the central IoT cloud gateway.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item bg-transparent border-secondary-subtle">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-transparent shadow-none small fw-semibold px-0 py-2.5" style="color: var(--text-main);" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree">
                                            How are submissions saved and confirmed?
                                        </button>
                                    </h2>
                                    <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body px-0 py-2 text-secondary small">
                                            Every submission is stored directly in our secure MySQL database table, authenticated through Google CAPTCHA v3, and accompanied by an automated email notification to both our executive desk and the client.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
