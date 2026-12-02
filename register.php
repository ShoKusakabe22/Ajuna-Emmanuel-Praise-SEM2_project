<?php
require_once __DIR__ . '/config/db.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php'));
    exit;
}

$page_title = 'Create an Account';
$errors = [];
$name = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitizeInput($_POST['full_name'] ?? '');
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone    = sanitizeInput($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Validation
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please refresh and try again.';
    }
    if (empty($name)) {
        $errors[] = 'Full name is required.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Password and confirmation password do not match.';
    }

    if (empty($errors)) {
        $pdo = getDBConnection();
        // Check for existing user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email address already exists. Please sign in instead.';
        } else {
            // Hash password securely with bcrypt
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("
                INSERT INTO users (full_name, email, phone, password, role)
                VALUES (:name, :email, :phone, :password, 'user')
            ");
            $success = $insert->execute([
                ':name'     => $name,
                ':email'    => $email,
                ':phone'    => $phone,
                ':password' => $hashedPassword
            ]);

            if ($success) {
                $newUserId = $pdo->lastInsertId();
                // Initialize session
                session_regenerate_id(true);
                $_SESSION['user_id']    = $newUserId;
                $_SESSION['user_name']  = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role']  = 'user';

                setFlash('success', 'Welcome to Vitora Holdings, ' . $name . '! Your account has been registered successfully.');
                header('Location: user/dashboard.php');
                exit;
            } else {
                $errors[] = 'An error occurred during account creation. Please try again.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5 flex-grow-1 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-11">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <span class="badge bg-gold text-dark px-3 py-1 text-uppercase fw-bold small mb-2">Member Portal</span>
                        <h2 class="fw-bold mb-1" style="font-family: var(--font-serif);">Create Account</h2>
                        <p class="text-secondary small">Join Vitora Holdings to manage your portfolio and inquiries.</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger shadow-sm small mb-4" role="alert">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="register.php" class="needs-validation" novalidate>
                        <?php echo csrfField(); ?>
                        <div class="mb-3">
                            <label for="full_name" class="form-label small fw-semibold">Full Legal / Corporate Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-navy-card text-gold border-secondary-subtle"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo htmlspecialchars($name); ?>" placeholder="e.g. Ajuna Emmanuel" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Corporate Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-navy-card text-gold border-secondary-subtle"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="name@company.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label small fw-semibold">Phone Number / WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text bg-navy-card text-gold border-secondary-subtle"><i class="bi bi-telephone"></i></span>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="+256 700 000 000">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-navy-card text-gold border-secondary-subtle"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Min. 6 characters" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label small fw-semibold">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-navy-card text-gold border-secondary-subtle"><i class="bi bi-check2-circle"></i></span>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Repeat password" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-4 small text-secondary">
                            <input class="form-check-input" type="checkbox" id="termsCheck" name="terms_agree" value="1" required checked>
                            <label class="form-check-label" for="termsCheck">
                                I agree to the <a href="#privacyModal" data-bs-toggle="modal" class="text-gold text-decoration-none">Privacy Policy</a> and Corporate Terms of Service.
                            </label>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 py-2.5 fw-bold shadow-sm">
                            <i class="bi bi-person-plus-fill me-2"></i> Register Account
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top border-secondary-subtle small text-secondary">
                        Already have an account? <a href="login.php" class="text-gold fw-semibold text-decoration-none">Sign in here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Privacy Policy Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-navy text-light border border-gold-subtle">
            <div class="modal-header border-secondary-subtle">
                <h6 class="modal-title fw-bold text-gold"><i class="bi bi-shield-lock me-2"></i>Privacy Policy &amp; Terms</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small text-secondary">
                Vitora Holdings stores your registration details securely using bcrypt password hashing solely for portal authentication, inquiry tracking, and B2B quotation communication. We do not sell or share client data with third parties.
            </div>
            <div class="modal-footer border-secondary-subtle">
                <button type="button" class="btn btn-gold btn-sm" data-bs-dismiss="modal">I Understand</button>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
