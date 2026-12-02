<?php
$base_url = '../';
require_once __DIR__ . '/../config/db.php';
requireAdmin();

$pdo = getDBConnection();
$page_title = 'Executive Admin Dashboard';

// Quick Action: Delete inquiry
if (isset($_GET['delete_inquiry'])) {
    $inqId = (int)$_GET['delete_inquiry'];
    $del = $pdo->prepare("DELETE FROM contact_submissions WHERE id = :id");
    $del->execute([':id' => $inqId]);
    setFlash('success', 'Inquiry record #' . $inqId . ' removed.');
    header('Location: dashboard.php');
    exit;
}

// Quick Action: Mark as read
if (isset($_GET['mark_read'])) {
    $inqId = (int)$_GET['mark_read'];
    $stmt = $pdo->prepare("UPDATE contact_submissions SET status = 'read' WHERE id = :id AND status = 'new'");
    $stmt->execute([':id' => $inqId]);
    header('Location: dashboard.php');
    exit;
}

// Fetch System Metrics
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalInquiries = $pdo->query("SELECT COUNT(*) FROM contact_submissions")->fetchColumn();
$newInquiries = $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE status = 'new'")->fetchColumn();
$totalImages = $pdo->query("SELECT COUNT(*) FROM gallery_images")->fetchColumn();
$totalQuotes = $pdo->query("SELECT COUNT(*) FROM quote_requests")->fetchColumn();

// Fetch Recent Inquiries
$recentInquiries = $pdo->query("
    SELECT id, name, email, subject, service_interest, status, created_at 
    FROM contact_submissions 
    ORDER BY created_at DESC 
    LIMIT 6
")->fetchAll();

// Fetch Recent Users
$recentUsers = $pdo->query("
    SELECT id, full_name, email, role, created_at 
    FROM users 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="py-5 flex-grow-1">
    <div class="container">
        <!-- Dashboard Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle gap-3">
            <div>
                <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-1">Administrative Terminal</span>
                <h1 class="h3 fw-bold mb-0">Executive Management Console</h1>
                <p class="text-secondary small mb-0">System Control &bull; Semester II Dynamic Application</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="gallery.php" class="btn btn-outline-gold btn-sm"><i class="bi bi-images me-1"></i> Manage Gallery</a>
                <a href="contacts.php" class="btn btn-outline-gold btn-sm"><i class="bi bi-inbox me-1"></i> View All Inquiries (<?php echo $newInquiries; ?> new)</a>
                <a href="users.php" class="btn btn-gold btn-sm"><i class="bi bi-people me-1"></i> User Directory</a>
            </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-card d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Total Users</div>
                        <div class="metric-value"><?php echo number_format($totalUsers); ?></div>
                        <span class="text-success small"><i class="bi bi-arrow-up-right"></i> Active Accounts</span>
                    </div>
                    <div class="bg-navy p-3 rounded-circle border border-gold-subtle text-gold fs-3">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-card d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Contact Inquiries</div>
                        <div class="metric-value"><?php echo number_format($totalInquiries); ?></div>
                        <span class="badge bg-danger small"><?php echo $newInquiries; ?> Action Required</span>
                    </div>
                    <div class="bg-navy p-3 rounded-circle border border-gold-subtle text-gold fs-3">
                        <i class="bi bi-envelope-open-fill"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-card d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">Gallery Photos</div>
                        <div class="metric-value"><?php echo number_format($totalImages); ?></div>
                        <span class="text-gold small"><i class="bi bi-camera"></i> Dynamic Assets</span>
                    </div>
                    <div class="bg-navy p-3 rounded-circle border border-gold-subtle text-gold fs-3">
                        <i class="bi bi-card-image"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-card d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase">B2B Quotations</div>
                        <div class="metric-value"><?php echo number_format($totalQuotes); ?></div>
                        <span class="text-secondary small">Pipeline Requests</span>
                    </div>
                    <div class="bg-navy p-3 rounded-circle border border-gold-subtle text-gold fs-3">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left: Latest Inquiries -->
            <div class="col-lg-8">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="bi bi-inboxes-fill text-gold me-2"></i>Recent Contact Submissions</h5>
                        <a href="contacts.php" class="btn btn-link text-gold text-decoration-none small p-0">View All &rarr;</a>
                    </div>

                    <?php if (empty($recentInquiries)): ?>
                        <div class="text-center py-4 text-secondary small">No inquiries found in database.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr class="small text-secondary">
                                        <th>Date</th>
                                        <th>Sender</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentInquiries as $item): ?>
                                        <tr>
                                            <td class="small text-nowrap"><?php echo date('M d, H:i', strtotime($item['created_at'])); ?></td>
                                            <td>
                                                <div class="fw-semibold small"><?php echo htmlspecialchars($item['name']); ?></div>
                                                <div class="small text-muted" style="font-size: 11px;"><?php echo htmlspecialchars($item['email']); ?></div>
                                            </td>
                                            <td class="small"><?php echo htmlspecialchars($item['subject']); ?></td>
                                            <td>
                                                <?php if ($item['status'] === 'replied'): ?>
                                                    <span class="badge status-badge-replied">Replied</span>
                                                <?php elseif ($item['status'] === 'read'): ?>
                                                    <span class="badge status-badge-read">Read</span>
                                                <?php else: ?>
                                                    <span class="badge status-badge-new">New</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="contacts.php?view=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-gold p-1 px-2" title="View details"><i class="bi bi-eye"></i></a>
                                                <a href="dashboard.php?delete_inquiry=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger p-1 px-2" onclick="return confirm('Delete this record?');" title="Delete"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: Quick Links & Recent Users -->
            <div class="col-lg-4">
                <div class="dashboard-card mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge text-gold me-2"></i>Quick Tasks</h5>
                    <div class="d-grid gap-2">
                        <a href="gallery.php#uploadForm" class="btn btn-outline-gold text-start py-2">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Upload New Gallery Photo
                        </a>
                        <a href="contacts.php?status=new" class="btn btn-outline-gold text-start py-2">
                            <i class="bi bi-envelope-exclamation-fill me-2"></i> Process New Inquiries
                        </a>
                        <a href="quotes.php" class="btn btn-outline-gold text-start py-2">
                            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Manage B2B Quotations
                        </a>
                        <a href="<?php echo $base_url; ?>index.php" target="_blank" class="btn btn-navy-card text-start text-light py-2 border border-secondary-subtle">
                            <i class="bi bi-box-arrow-up-right me-2 text-gold"></i> View Public Website
                        </a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="bi bi-person-lines-fill text-gold me-2"></i>Recent Sign-ups</h5>
                        <a href="users.php" class="btn btn-link text-gold text-decoration-none small p-0">Directory</a>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recentUsers as $u): ?>
                            <li class="list-group-item bg-transparent border-secondary-subtle px-0 py-2 d-flex justify-content-between align-items-center" style="color: var(--text-main);">
                                <div>
                                    <div class="small fw-semibold"><?php echo htmlspecialchars($u['full_name']); ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?php echo htmlspecialchars($u['email']); ?></div>
                                </div>
                                <span class="badge <?php echo $u['role'] === 'admin' ? 'bg-gold text-dark' : 'bg-secondary'; ?> small">
                                    <?php echo ucfirst($u['role']); ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
