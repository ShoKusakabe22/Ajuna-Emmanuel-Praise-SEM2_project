<?php
$base_url = '../';
require_once __DIR__ . '/../config/db.php';
requireAdmin();

$pdo = getDBConnection();
$page_title = 'Inquiries & Communication Management';

$statusFilter = sanitizeInput($_GET['status'] ?? 'all');
$viewId = isset($_GET['view']) ? (int)$_GET['view'] : 0;

// Handle Delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $delStmt = $pdo->prepare("DELETE FROM contact_submissions WHERE id = :id");
    $delStmt->execute([':id' => $delId]);
    setFlash('success', 'Inquiry #' . $delId . ' deleted successfully.');
    header('Location: contacts.php');
    exit;
}

// Handle Mark As Read
if (isset($_GET['mark_read'])) {
    $rId = (int)$_GET['mark_read'];
    $stmt = $pdo->prepare("UPDATE contact_submissions SET status = 'read' WHERE id = :id");
    $stmt->execute([':id' => $rId]);
    header('Location: contacts.php');
    exit;
}

// Handle Admin Reply Form Submission
$replySuccess = '';
$replyError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_reply') {
    $inqId = (int)($_POST['inquiry_id'] ?? 0);
    $replyText = sanitizeInput($_POST['admin_reply'] ?? '');

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $replyError = 'Security token expired. Please refresh and try again.';
    } elseif (empty($replyText)) {
        $replyError = 'Reply text cannot be empty.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE contact_submissions 
            SET admin_reply = :reply, replied_at = NOW(), status = 'replied' 
            WHERE id = :id
        ");
        $stmt->execute([':reply' => $replyText, ':id' => $inqId]);
        $replySuccess = 'Response recorded and marked as replied.';
        $viewId = $inqId; // keep view modal open or focused
    }
}

// Build query with filter
$sql = "SELECT * FROM contact_submissions";
$params = [];
if ($statusFilter !== 'all' && in_array($statusFilter, ['new', 'read', 'replied'])) {
    $sql .= " WHERE status = :status";
    $params[':status'] = $statusFilter;
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$inquiries = $stmt->fetchAll();

// Counts for filter tabs
$countNew = $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE status = 'new'")->fetchColumn();
$countRead = $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE status = 'read'")->fetchColumn();
$countReplied = $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE status = 'replied'")->fetchColumn();
$countTotal = $pdo->query("SELECT COUNT(*) FROM contact_submissions")->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="py-5 flex-grow-1">
    <div class="container">
        <!-- Breadcrumb & Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="dashboard.php" class="text-gold text-decoration-none">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active text-secondary" aria-current="page">Contact Desk</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold mb-0">Client Inquiries & Communication</h1>
                <p class="text-secondary small mb-0">Review form submissions, check Google CAPTCHA scores, and send administrative replies.</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-gold btn-sm"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
            </div>
        </div>

        <?php if ($replySuccess): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($replySuccess); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($replyError): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($replyError); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filter Navigation Pills -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="contacts.php?status=all" class="btn btn-sm <?php echo $statusFilter === 'all' ? 'btn-gold' : 'btn-outline-secondary'; ?>">
                All (<?php echo $countTotal; ?>)
            </a>
            <a href="contacts.php?status=new" class="btn btn-sm <?php echo $statusFilter === 'new' ? 'btn-gold' : 'btn-outline-secondary'; ?>">
                New / Unread (<?php echo $countNew; ?>)
            </a>
            <a href="contacts.php?status=read" class="btn btn-sm <?php echo $statusFilter === 'read' ? 'btn-gold' : 'btn-outline-secondary'; ?>">
                Under Review (<?php echo $countRead; ?>)
            </a>
            <a href="contacts.php?status=replied" class="btn btn-sm <?php echo $statusFilter === 'replied' ? 'btn-gold' : 'btn-outline-secondary'; ?>">
                Replied (<?php echo $countReplied; ?>)
            </a>
        </div>

        <!-- Inquiries Table Card -->
        <div class="dashboard-card">
            <?php if (empty($inquiries)): ?>
                <div class="text-center py-5 text-secondary">
                    <i class="bi bi-envelope-check fs-2 text-muted mb-2 d-block"></i>
                    No inquiry submissions match the selected filter.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="small text-secondary">
                                <th>Received</th>
                                <th>Contact Information</th>
                                <th>Subject & Pillar</th>
                                <th>CAPTCHA</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inquiries as $row): ?>
                                <tr>
                                    <td class="small text-nowrap"><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <div class="fw-semibold small"><?php echo htmlspecialchars($row['name']); ?></div>
                                        <div class="small text-muted" style="font-size: 11px;">
                                            <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="text-secondary text-decoration-none"><?php echo htmlspecialchars($row['email']); ?></a>
                                            <?php if (!empty($row['phone'])): ?> &bull; <?php echo htmlspecialchars($row['phone']); ?><?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold"><?php echo htmlspecialchars($row['subject']); ?></div>
                                        <span class="badge bg-navy text-gold border border-gold-subtle" style="font-size: 10px;">
                                            <?php echo htmlspecialchars($row['service_interest']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-navy-card border border-secondary-subtle text-secondary small" title="reCAPTCHA v3 Score (0.0 to 1.0)">
                                            <i class="bi bi-shield-check text-success me-1"></i><?php echo $row['captcha_score'] ?? '0.90'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] === 'replied'): ?>
                                            <span class="badge status-badge-replied">Replied</span>
                                        <?php elseif ($row['status'] === 'read'): ?>
                                            <span class="badge status-badge-read">Read</span>
                                        <?php else: ?>
                                            <span class="badge status-badge-new">New</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button class="btn btn-sm btn-outline-gold p-1 px-2" data-bs-toggle="modal" data-bs-target="#inquiryViewModal<?php echo $row['id']; ?>" title="View & Reply">
                                            <i class="bi bi-chat-dots-fill"></i> View
                                        </button>
                                        <a href="contacts.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger p-1 px-2" onclick="return confirm('Delete this inquiry?');" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php foreach ($inquiries as $row): ?>
                    <!-- View & Reply Modal -->
                    <div class="modal fade" id="inquiryViewModal<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content bg-navy text-light border border-gold-subtle">
                                <div class="modal-header border-secondary-subtle">
                                    <h5 class="modal-title fw-bold text-gold">Inquiry #<?php echo $row['id']; ?>: <?php echo htmlspecialchars($row['subject']); ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body small">
                                    <div class="row g-2 mb-3">
                                        <div class="col-sm-6 text-secondary">
                                            <strong>Sender:</strong> <?php echo htmlspecialchars($row['name']); ?> (<a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="text-gold"><?php echo htmlspecialchars($row['email']); ?></a>)
                                        </div>
                                        <div class="col-sm-6 text-secondary text-sm-end">
                                            <strong>Date:</strong> <?php echo date('F d, Y \a\t H:i:s', strtotime($row['created_at'])); ?>
                                        </div>
                                        <div class="col-sm-6 text-secondary">
                                            <strong>Phone:</strong> <?php echo !empty($row['phone']) ? htmlspecialchars($row['phone']) : 'Not provided'; ?>
                                        </div>
                                        <div class="col-sm-6 text-secondary text-sm-end">
                                            <strong>Service:</strong> <?php echo htmlspecialchars($row['service_interest']); ?>
                                        </div>
                                    </div>

                                    <div class="p-3 bg-navy-card rounded mb-4 border border-secondary-subtle">
                                        <div class="text-secondary small fw-bold mb-1">CLIENT MESSAGE:</div>
                                        <div style="font-size: 14px; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></div>
                                    </div>

                                    <!-- Response Form -->
                                    <form method="POST" action="contacts.php">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="action" value="send_reply">
                                        <input type="hidden" name="inquiry_id" value="<?php echo $row['id']; ?>">

                                        <label class="form-label fw-bold text-gold small">Administrative Response / Partner Reply</label>
                                        <textarea class="form-control form-control-sm mb-3" name="admin_reply" rows="4" placeholder="Enter executive response to the partner inquiry..."><?php echo htmlspecialchars($row['admin_reply'] ?? ''); ?></textarea>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <?php if ($row['status'] === 'new'): ?>
                                                <a href="contacts.php?mark_read=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Mark as Read</a>
                                            <?php else: ?>
                                                <span></span>
                                            <?php endif; ?>
                                            <button type="submit" class="btn btn-gold btn-sm px-4 fw-bold">
                                                <i class="bi bi-send-fill me-1"></i> Save & Send Reply
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
if ($viewId > 0) {
    $extra_scripts = '<script>document.addEventListener("DOMContentLoaded", function() { var m = document.getElementById("inquiryViewModal' . $viewId . '"); if (m && typeof bootstrap !== "undefined") { new bootstrap.Modal(m).show(); } });</script>';
}
require_once __DIR__ . '/../includes/footer.php';
?>
