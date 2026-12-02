<?php
$base_url = '../';
require_once __DIR__ . '/../config/db.php';
requireAdmin();

$pdo = getDBConnection();
$page_title = 'B2B Quotation Requests';

$statusFilter = sanitizeInput($_GET['status'] ?? 'all');

// Handle Status Update (POST with CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Security token expired. Please try again.');
    } else {
        $quoteId = (int)($_POST['quote_id'] ?? 0);
        $newStatus = $_POST['status'] ?? 'pending';
        if (in_array($newStatus, ['pending', 'reviewing', 'approved', 'declined'], true)) {
            $stmt = $pdo->prepare("UPDATE quote_requests SET status = :status WHERE id = :id");
            $stmt->execute([':status' => $newStatus, ':id' => $quoteId]);
            setFlash('success', 'Quotation #' . $quoteId . ' updated to ' . strtoupper($newStatus) . '.');
        }
    }
    header('Location: quotes.php' . ($statusFilter !== 'all' ? '?status=' . urlencode($statusFilter) : ''));
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $delStmt = $pdo->prepare("DELETE FROM quote_requests WHERE id = :id");
    $delStmt->execute([':id' => $delId]);
    setFlash('success', 'Quotation #' . $delId . ' removed.');
    header('Location: quotes.php');
    exit;
}

// Fetch filtered quotes
$sql = "SELECT * FROM quote_requests";
$params = [];
if ($statusFilter !== 'all' && in_array($statusFilter, ['pending', 'reviewing', 'approved', 'declined'], true)) {
    $sql .= " WHERE status = :status";
    $params[':status'] = $statusFilter;
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$quotes = $stmt->fetchAll();

// Counts
$countTotal = $pdo->query("SELECT COUNT(*) FROM quote_requests")->fetchColumn();
$countPending = $pdo->query("SELECT COUNT(*) FROM quote_requests WHERE status = 'pending'")->fetchColumn();
$countReviewing = $pdo->query("SELECT COUNT(*) FROM quote_requests WHERE status = 'reviewing'")->fetchColumn();
$countApproved = $pdo->query("SELECT COUNT(*) FROM quote_requests WHERE status = 'approved'")->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="py-5 flex-grow-1">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="dashboard.php" class="text-gold text-decoration-none">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active text-secondary" aria-current="page">B2B Quotations</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold mb-0">Commercial Quotation Pipeline</h1>
                <p class="text-secondary small mb-0">Review and update status for B2B service and export allocation requests.</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-gold btn-sm"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="quotes.php?status=all" class="btn btn-sm <?php echo $statusFilter === 'all' ? 'btn-gold' : 'btn-outline-secondary'; ?>">All (<?php echo $countTotal; ?>)</a>
            <a href="quotes.php?status=pending" class="btn btn-sm <?php echo $statusFilter === 'pending' ? 'btn-gold' : 'btn-outline-secondary'; ?>">Pending (<?php echo $countPending; ?>)</a>
            <a href="quotes.php?status=reviewing" class="btn btn-sm <?php echo $statusFilter === 'reviewing' ? 'btn-gold' : 'btn-outline-secondary'; ?>">Reviewing (<?php echo $countReviewing; ?>)</a>
            <a href="quotes.php?status=approved" class="btn btn-sm <?php echo $statusFilter === 'approved' ? 'btn-gold' : 'btn-outline-secondary'; ?>">Approved (<?php echo $countApproved; ?>)</a>
        </div>

        <div class="dashboard-card">
            <?php if (empty($quotes)): ?>
                <div class="text-center py-5 text-secondary">
                    <i class="bi bi-file-earmark-spreadsheet fs-2 text-muted mb-2 d-block"></i>
                    No quotation requests match this filter.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="small text-secondary">
                                <th>Date</th>
                                <th>Company &amp; Contact</th>
                                <th>Pillar &amp; Volume</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($quotes as $q): ?>
                                <tr>
                                    <td class="small text-nowrap"><?php echo date('M d, Y', strtotime($q['created_at'])); ?></td>
                                    <td>
                                        <div class="fw-semibold small"><?php echo htmlspecialchars($q['company_name']); ?></div>
                                        <div class="small text-muted" style="font-size: 11px;">
                                            <?php echo htmlspecialchars($q['contact_person']); ?> &bull; <?php echo htmlspecialchars($q['email']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-navy text-gold border border-gold-subtle" style="font-size: 10px;">
                                            <?php echo htmlspecialchars($q['pillar']); ?>
                                        </span>
                                        <div class="small text-secondary mt-1"><?php echo htmlspecialchars($q['estimated_volume'] ?: 'Standard volume'); ?></div>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $q['status'] === 'approved' ? 'bg-success' : ($q['status'] === 'declined' ? 'bg-danger' : 'bg-gold text-dark'); ?>">
                                            <?php echo ucfirst(htmlspecialchars($q['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button class="btn btn-sm btn-outline-gold p-1 px-2" data-bs-toggle="modal" data-bs-target="#quoteViewModal<?php echo $q['id']; ?>">
                                            <i class="bi bi-eye"></i> Manage
                                        </button>
                                        <a href="quotes.php?delete=<?php echo $q['id']; ?>" class="btn btn-sm btn-outline-danger p-1 px-2" onclick="return confirm('Delete this quotation request?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php foreach ($quotes as $q): ?>
                    <div class="modal fade" id="quoteViewModal<?php echo $q['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content bg-navy text-light border border-gold-subtle">
                                <div class="modal-header border-secondary-subtle">
                                    <h6 class="modal-title fw-bold text-gold">Quote #<?php echo $q['id']; ?>: <?php echo htmlspecialchars($q['company_name']); ?></h6>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body small">
                                    <div class="mb-2 text-secondary"><strong>Representative:</strong> <?php echo htmlspecialchars($q['contact_person']); ?> (<?php echo htmlspecialchars($q['phone']); ?>)</div>
                                    <div class="mb-2 text-secondary"><strong>Email:</strong> <?php echo htmlspecialchars($q['email']); ?></div>
                                    <div class="mb-2 text-secondary"><strong>Pillar:</strong> <?php echo htmlspecialchars($q['pillar']); ?></div>
                                    <div class="mb-3 text-secondary"><strong>Volume:</strong> <?php echo htmlspecialchars($q['estimated_volume'] ?: 'Not specified'); ?></div>
                                    <div class="p-3 bg-navy-card rounded mb-3 border border-secondary-subtle">
                                        <strong>Specifications:</strong><br>
                                        <?php echo nl2br(htmlspecialchars($q['specifications'])); ?>
                                    </div>
                                    <form method="POST" action="quotes.php">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="quote_id" value="<?php echo $q['id']; ?>">
                                        <label class="form-label fw-bold text-gold small">Update Pipeline Status</label>
                                        <div class="d-flex gap-2">
                                            <select name="status" class="form-select form-select-sm">
                                                <option value="pending" <?php echo $q['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="reviewing" <?php echo $q['status'] === 'reviewing' ? 'selected' : ''; ?>>Reviewing</option>
                                                <option value="approved" <?php echo $q['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                                <option value="declined" <?php echo $q['status'] === 'declined' ? 'selected' : ''; ?>>Declined</option>
                                            </select>
                                            <button type="submit" class="btn btn-gold btn-sm fw-bold px-3">Save</button>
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
