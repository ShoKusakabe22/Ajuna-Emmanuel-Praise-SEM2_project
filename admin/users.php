<?php
$base_url = '../';
require_once __DIR__ . '/../config/db.php';
requireAdmin();

$pdo = getDBConnection();
$page_title = 'User Directory & Role Administration';

// Handle Role Toggle
if (isset($_GET['toggle_role'])) {
    $targetId = (int)$_GET['toggle_role'];
    if ($targetId === (int)$_SESSION['user_id']) {
        setFlash('danger', 'You cannot alter your own administrative role.');
    } else {
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = :id");
        $stmt->execute([':id' => $targetId]);
        $targetUser = $stmt->fetch();
        if ($targetUser) {
            $newRole = ($targetUser['role'] === 'admin') ? 'user' : 'admin';
            $up = $pdo->prepare("UPDATE users SET role = :role WHERE id = :id");
            $up->execute([':role' => $newRole, ':id' => $targetId]);
            setFlash('success', 'User role updated to ' . strtoupper($newRole));
        }
    }
    header('Location: users.php');
    exit;
}

// Handle User Delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId === (int)$_SESSION['user_id']) {
        setFlash('danger', 'Self-deletion is prohibited for the active session.');
    } else {
        $del = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $del->execute([':id' => $delId]);
        setFlash('success', 'User account successfully deleted.');
    }
    header('Location: users.php');
    exit;
}

// Fetch all users
$users = $pdo->query("
    SELECT id, full_name, email, phone, role, created_at,
           (SELECT COUNT(*) FROM contact_submissions WHERE user_id = users.id) AS inq_count
    FROM users 
    ORDER BY created_at DESC
")->fetchAll();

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
                        <li class="breadcrumb-item active text-secondary" aria-current="page">Users Management</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold mb-0">Registered User Accounts</h1>
                <p class="text-secondary small mb-0">Manage system roles, examine account access, and monitor user states.</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-gold btn-sm"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="small text-secondary">
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email Address</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Inquiries</th>
                            <th>Registered</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="small text-secondary">#<?php echo $u['id']; ?></td>
                                <td class="fw-semibold small">
                                    <i class="bi bi-person-circle text-gold me-1"></i>
                                    <?php echo htmlspecialchars($u['full_name']); ?>
                                    <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                        <span class="badge bg-secondary ms-1" style="font-size: 10px;">You</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small"><a href="mailto:<?php echo htmlspecialchars($u['email']); ?>" class="text-secondary text-decoration-none"><?php echo htmlspecialchars($u['email']); ?></a></td>
                                <td class="small text-secondary"><?php echo !empty($u['phone']) ? htmlspecialchars($u['phone']) : '—'; ?></td>
                                <td>
                                    <span class="badge <?php echo $u['role'] === 'admin' ? 'bg-gold text-dark' : 'bg-secondary'; ?>">
                                        <?php echo ucfirst($u['role']); ?>
                                    </span>
                                </td>
                                <td class="small"><span class="badge bg-navy-card border border-secondary-subtle text-light"><?php echo $u['inq_count']; ?></span></td>
                                <td class="small text-muted text-nowrap"><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                <td class="text-end text-nowrap">
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="users.php?toggle_role=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-gold p-1 px-2" title="Toggle User/Admin Role">
                                            <i class="bi bi-arrow-left-right"></i> <?php echo $u['role'] === 'admin' ? 'Demote' : 'Promote'; ?>
                                        </a>
                                        <a href="users.php?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-danger p-1 px-2" onclick="return confirm(<?php echo htmlspecialchars(json_encode('Permanently delete account for ' . $u['full_name'] . '?'), ENT_QUOTES, 'UTF-8'); ?>);" title="Delete Account">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small fst-italic">Current Session</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
