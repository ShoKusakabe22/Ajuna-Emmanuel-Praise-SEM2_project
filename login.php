<?php
require_once __DIR__ . '/config/db.php';

// Redirect if already authenticated
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php'));
    exit;
}

$page_title = 'Sign In';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Security token expired. Please refresh the page and try again.';
    } elseif (empty($email) || empty($password)) {
        $error = 'Please enter both your email address and password.';
    } else {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT id, full_name, email, password, role FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session ID for security
            session_regenerate_id(true);

            // Extend cookie lifetime when "Remember this session" is checked
            if (!empty($_POST['remember_me'])) {
                $params = session_get_cookie_params();
                setcookie(session_name(), session_id(), [
                    'expires'  => time() + (7 * 86400),
                    'path'     => $params['path'],
                    'domain'   => $params['domain'],
                    'secure'   => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]);
            }

            // Populate session
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role']  = $user['role'];

            setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');

            // Role-based routing
            if ($user['role'] === 'admin') {
                header('Location: admin/dashboard.php');
            } else {
                header('Location: user/dashboard.php');
            }
            exit;
        } else {
            $error = 'Invalid email address or password. Please verify and try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="py-5 flex-grow-1 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-sm-10">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <span class="badge bg-gold text-dark px-3 py-1 text-uppercase fw-bold small mb-2">Secure Access</span>
                        <h2 class="fw-bold mb-1" style="font-family: var(--font-serif);">Sign In</h2>
                        <p class="text-secondary small">Access the Vitora Holdings enterprise dashboard.</p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger shadow-sm small mb-4" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="login.php">
                        <?php echo csrfField(); ?>
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Corporate Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-navy-card text-gold border-secondary-subtle"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="name@company.com" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <a href="#forgotPasswordModal" data-bs-toggle="modal" class="text-gold small text-decoration-none">Forgot password?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-navy-card text-gold border-secondary-subtle"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="form-check mb-4 small text-secondary">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="remember_me" value="1">
                            <label class="form-check-label" for="rememberMe">
                                Remember this session on this terminal
                            </label>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 py-2.5 fw-bold shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Log In to Dashboard
                        </button>
                    </form>

                    <!-- Academic / Demonstration Credentials Helper Card -->
                    <div class="mt-4 p-3 bg-navy-card rounded border border-secondary-subtle small">
                        <div class="fw-bold text-gold mb-1"><i class="bi bi-info-circle me-1"></i> Demo Credentials for Evaluation:</div>
                        <div class="d-flex justify-content-between text-secondary">
                            <span><strong>Admin:</strong> admin@vitoraholdings.com</span>
                            <span class="font-monospace">Password@2026</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary mt-1">
                            <span><strong>User:</strong> client@vitoraholdings.com</span>
                            <span class="font-monospace">Password@2026</span>
                        </div>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top border-secondary-subtle small text-secondary">
                        Don't have an enterprise account? <a href="register.php" class="text-gold fw-semibold text-decoration-none">Register here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Password Recovery Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-navy text-light border border-gold-subtle">
            <div class="modal-header border-secondary-subtle">
                <h6 class="modal-title fw-bold text-gold"><i class="bi bi-key me-2"></i>Account Password Recovery</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small text-secondary">
                For enterprise security, password resets are verified by our Kampala system administrator. Please contact <a href="mailto:admin@vitoraholdings.com" class="text-gold">admin@vitoraholdings.com</a> or submit a request via the <a href="contact.php" class="text-gold">Contact Desk</a>.
            </div>
            <div class="modal-footer border-secondary-subtle">
                <button type="button" class="btn btn-gold btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
