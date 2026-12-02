<?php
$base_url = '../';
require_once __DIR__ . '/../config/db.php';
requireLogin();

$pdo = getDBConnection();
$userId = $_SESSION['user_id'];
$page_title = 'Client Dashboard';

// Handle Profile Updates
$profileSuccess = '';
$profileError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $profileError = 'Security token expired. Please refresh and try again.';
    } else {
        $newName  = sanitizeInput($_POST['full_name'] ?? '');
        $newPhone = sanitizeInput($_POST['phone'] ?? '');
        $newPass  = $_POST['new_password'] ?? '';
        
        if (empty($newName)) {
            $profileError = 'Full name cannot be empty.';
        } else {
            if (!empty($newPass)) {
                if (strlen($newPass) < 6) {
                    $profileError = 'New password must be at least 6 characters.';
                } else {
                    $hash = password_hash($newPass, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET full_name = :name, phone = :phone, password = :pass WHERE id = :id");
                    $stmt->execute([':name' => $newName, ':phone' => $newPhone, ':pass' => $hash, ':id' => $userId]);
                    $_SESSION['user_name'] = $newName;
                    $profileSuccess = 'Profile and password updated successfully!';
                }
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name = :name, phone = :phone WHERE id = :id");
                $stmt->execute([':name' => $newName, ':phone' => $newPhone, ':id' => $userId]);
                $_SESSION['user_name'] = $newName;
                $profileSuccess = 'Profile details updated successfully!';
            }
        }
    }
}

// Fetch current user details
$userStmt = $pdo->prepare("SELECT full_name, email, phone, role, created_at FROM users WHERE id = :id");
$userStmt->execute([':id' => $userId]);
$currentUser = $userStmt->fetch();

// Fetch Inquiries submitted by this user
$inquiryStmt = $pdo->prepare("
    SELECT id, subject, service_interest, message, status, admin_reply, replied_at, created_at 
    FROM contact_submissions 
    WHERE user_id = :uid OR email = :email 
    ORDER BY created_at DESC
");
$inquiryStmt->execute([':uid' => $userId, ':email' => $currentUser['email']]);
$userInquiries = $inquiryStmt->fetchAll();

// Fetch Quote Requests submitted by this user
$quoteStmt = $pdo->prepare("
    SELECT id, company_name, pillar, estimated_volume, specifications, status, created_at
    FROM quote_requests
    WHERE user_id = :uid OR email = :email
    ORDER BY created_at DESC
");
$quoteStmt->execute([':uid' => $userId, ':email' => $currentUser['email']]);
$userQuotes = $quoteStmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="py-5 flex-grow-1">
    <div class="container">
        <!-- Dashboard Header Banner -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle gap-3">
            <div>
                <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-1">User Workspace</span>
                <h1 class="h3 fw-bold mb-0">Welcome, <?php echo htmlspecialchars($currentUser['full_name']); ?></h1>
                <p class="text-secondary small mb-0">Member since <?php echo date('M d, Y', strtotime($currentUser['created_at'])); ?> &bull; <?php echo htmlspecialchars($currentUser['email']); ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo $base_url; ?>contact.php" class="btn btn-outline-gold btn-sm"><i class="bi bi-chat-left-dots me-1"></i> Submit New Inquiry</a>
                <a href="<?php echo $base_url; ?>gallery.php" class="btn btn-gold btn-sm"><i class="bi bi-images me-1"></i> Browse Gallery</a>
            </div>
        </div>

        <?php if ($profileSuccess): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($profileSuccess); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($profileError): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($profileError); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Key Metrics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="dashboard-card d-flex align-items-center gap-3">
                    <div class="bg-navy p-3 rounded-circle border border-gold-subtle text-gold fs-3">
                        <i class="bi bi-envelope-paper"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Total Inquiries</div>
                        <div class="metric-value"><?php echo count($userInquiries); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card d-flex align-items-center gap-3">
                    <div class="bg-navy p-3 rounded-circle border border-gold-subtle text-gold fs-3">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Active Quotations</div>
                        <div class="metric-value"><?php echo count($userQuotes); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card d-flex align-items-center gap-3">
                    <div class="bg-navy p-3 rounded-circle border border-gold-subtle text-gold fs-3">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Account Tier</div>
                        <div class="metric-value fs-4 mt-1" style="color: var(--text-main);">Verified Partner</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Inquiries & Active B2B Quotes -->
            <div class="col-lg-8">
                <!-- Inquiries Section -->
                <div class="dashboard-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="bi bi-chat-square-text text-gold me-2"></i>My Contact Inquiries</h5>
                        <span class="badge bg-secondary"><?php echo count($userInquiries); ?> Submissions</span>
                    </div>

                    <?php if (empty($userInquiries)): ?>
                        <div class="text-center py-4 text-secondary">
                            <i class="bi bi-inbox fs-2 text-muted mb-2 d-block"></i>
                            <p class="small mb-2">You have not submitted any inquiries yet.</p>
                            <a href="<?php echo $base_url; ?>contact.php" class="btn btn-outline-gold btn-sm">Contact Our Advisory Desk</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr class="small text-secondary">
                                        <th>Date</th>
                                        <th>Subject</th>
                                        <th>Service Focus</th>
                                        <th>Status</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($userInquiries as $inq): ?>
                                        <tr>
                                            <td class="small text-nowrap"><?php echo date('M d, Y', strtotime($inq['created_at'])); ?></td>
                                            <td class="fw-semibold small"><?php echo htmlspecialchars($inq['subject']); ?></td>
                                            <td class="small text-secondary"><?php echo htmlspecialchars($inq['service_interest']); ?></td>
                                            <td>
                                                <?php if ($inq['status'] === 'replied'): ?>
                                                    <span class="badge status-badge-replied">Replied</span>
                                                <?php elseif ($inq['status'] === 'read'): ?>
                                                    <span class="badge status-badge-read">Reviewing</span>
                                                <?php else: ?>
                                                    <span class="badge status-badge-new">New</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#inqModal<?php echo $inq['id']; ?>">
                                                    <i class="bi bi-eye"></i> View
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php foreach ($userInquiries as $inq): ?>
                            <!-- Inquiry Modal -->
                            <div class="modal fade" id="inqModal<?php echo $inq['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content bg-navy text-light border border-gold-subtle">
                                        <div class="modal-header border-secondary-subtle">
                                            <h6 class="modal-title fw-bold text-gold"><?php echo htmlspecialchars($inq['subject']); ?></h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body small">
                                            <div class="mb-2 text-secondary"><strong>Submitted on:</strong> <?php echo date('F d, Y \a\t H:i', strtotime($inq['created_at'])); ?></div>
                                            <div class="mb-3 text-secondary"><strong>Service:</strong> <?php echo htmlspecialchars($inq['service_interest']); ?></div>
                                            <div class="p-3 bg-navy-card rounded mb-3 border border-secondary-subtle">
                                                <strong>Your Message:</strong><br>
                                                <?php echo nl2br(htmlspecialchars($inq['message'])); ?>
                                            </div>

                                            <?php if (!empty($inq['admin_reply'])): ?>
                                                <div class="p-3 bg-navy-2 rounded border border-gold-subtle">
                                                    <strong class="text-gold"><i class="bi bi-reply-fill"></i> Executive Response:</strong>
                                                    <div class="mt-1"><?php echo nl2br(htmlspecialchars($inq['admin_reply'])); ?></div>
                                                    <div class="text-muted mt-2" style="font-size: 11px;">Replied at: <?php echo date('M d, Y H:i', strtotime($inq['replied_at'])); ?></div>
                                                </div>
                                            <?php else: ?>
                                                <div class="alert alert-info py-2 small mb-0">Our partners desk is currently reviewing your communication.</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Commercial B2B Quotations Section -->
                <div class="dashboard-card">
                    <h5 class="fw-bold mb-3"><i class="bi bi-file-earmark-spreadsheet text-gold me-2"></i>B2B Quotation Requests</h5>
                    <?php if (empty($userQuotes)): ?>
                        <div class="text-center py-3 text-secondary small">
                            No custom quotation requests logged. Visit our <a href="<?php echo $base_url; ?>services.php" class="text-gold">Services Desk</a> to generate B2B specifications.
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($userQuotes as $q): ?>
                                <div class="list-group-item bg-transparent border-secondary-subtle px-0 py-2 d-flex justify-content-between align-items-center" style="color: var(--text-main);">
                                    <div>
                                        <div class="fw-semibold small"><?php echo htmlspecialchars($q['pillar']); ?> &bull; <span class="text-secondary"><?php echo htmlspecialchars($q['company_name']); ?></span></div>
                                        <div class="small text-muted"><?php echo htmlspecialchars($q['specifications']); ?></div>
                                    </div>
                                    <span class="badge bg-gold text-dark"><?php echo ucfirst(htmlspecialchars($q['status'])); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Profile & Security -->
            <div class="col-lg-4">
                <div class="dashboard-card">
                    <h5 class="fw-bold mb-3"><i class="bi bi-person-gear text-gold me-2"></i>Profile Settings</h5>
                    <form method="POST" action="dashboard.php">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="action" value="update_profile">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Corporate Email (Read Only)</label>
                            <input type="email" class="form-control form-control-sm bg-navy-card text-secondary border-secondary-subtle" value="<?php echo htmlspecialchars($currentUser['email']); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="full_name" class="form-label small fw-semibold">Full Legal / Contact Name</label>
                            <input type="text" class="form-control form-control-sm" id="full_name" name="full_name" value="<?php echo htmlspecialchars($currentUser['full_name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                            <input type="tel" class="form-control form-control-sm" id="phone" name="phone" value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>" placeholder="+256 700 000 000">
                        </div>

                        <hr class="border-secondary-subtle my-3">
                        <h6 class="small fw-bold text-gold mb-2">Change Password</h6>

                        <div class="mb-3">
                            <label for="new_password" class="form-label small text-secondary">New Password (Leave blank to keep current)</label>
                            <input type="password" class="form-control form-control-sm" id="new_password" name="new_password" placeholder="••••••••">
                        </div>

                        <button type="submit" class="btn btn-gold btn-sm w-100 fw-bold">
                            <i class="bi bi-save me-1"></i> Save Profile Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
