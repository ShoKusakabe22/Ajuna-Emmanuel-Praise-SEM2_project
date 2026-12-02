<?php
$base_url = '../';
require_once __DIR__ . '/../config/db.php';
requireAdmin();

$pdo = getDBConnection();
$page_title = 'Dynamic Gallery Management';

$uploadError = '';
$uploadSuccess = '';

// Handle Image Deletion
if (isset($_GET['delete'])) {
    $imgId = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image_path FROM gallery_images WHERE id = :id");
    $stmt->execute([':id' => $imgId]);
    $img = $stmt->fetch();
    
    if ($img) {
        $filePath = __DIR__ . '/../' . $img['image_path'];
        // Only unlink files created by admin uploads (preserve seeded gallery images)
        if (file_exists($filePath) && strpos($img['image_path'], 'uploads/gallery/vitora_') === 0) {
            @unlink($filePath);
        }
        $delStmt = $pdo->prepare("DELETE FROM gallery_images WHERE id = :id");
        $delStmt->execute([':id' => $imgId]);
        setFlash('success', 'Image successfully removed from database and disk.');
    }
    header('Location: gallery.php');
    exit;
}

// Handle Toggle Featured
if (isset($_GET['toggle_featured'])) {
    $imgId = (int)$_GET['toggle_featured'];
    $stmt = $pdo->prepare("UPDATE gallery_images SET is_featured = NOT is_featured WHERE id = :id");
    $stmt->execute([':id' => $imgId]);
    header('Location: gallery.php');
    exit;
}

// Handle Image Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_image') {
    $title       = sanitizeInput($_POST['title'] ?? '');
    $categoryId  = (int)($_POST['category_id'] ?? 0);
    $description = sanitizeInput($_POST['description'] ?? '');
    $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $uploadError = 'Security token expired. Please refresh and try again.';
    } elseif (empty($title) || $categoryId === 0) {
        $uploadError = 'Please provide an image title and select a category.';
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $uploadError = 'Please select a valid image file to upload.';
    } else {
        $file = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedTypes)) {
            $uploadError = 'Only JPG, PNG, and WebP images are permitted.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $uploadError = 'Image file size exceeds the 5MB maximum limit.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = 'vitora_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
            $destinationDir = __DIR__ . '/../uploads/gallery/';
            
            if (!is_dir($destinationDir)) {
                mkdir($destinationDir, 0777, true);
            }
            
            $targetPath = $destinationDir . $newFileName;
            $relativeDbPath = 'uploads/gallery/' . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $insert = $pdo->prepare("
                    INSERT INTO gallery_images (category_id, title, description, image_path, uploaded_by, is_featured)
                    VALUES (:cat_id, :title, :desc, :path, :uid, :featured)
                ");
                $insert->execute([
                    ':cat_id'   => $categoryId,
                    ':title'    => $title,
                    ':desc'     => $description,
                    ':path'     => $relativeDbPath,
                    ':uid'      => $_SESSION['user_id'],
                    ':featured' => $isFeatured
                ]);
                $uploadSuccess = 'New photograph successfully added to gallery!';
            } else {
                $uploadError = 'Failed to move uploaded file. Check directory permissions.';
            }
        }
    }
}

// Fetch categories
$categories = $pdo->query("SELECT id, name FROM gallery_categories ORDER BY name ASC")->fetchAll();

// Fetch all gallery images
$images = $pdo->query("
    SELECT g.id, g.title, g.description, g.image_path, g.is_featured, g.views_count, g.created_at, c.name AS category_name
    FROM gallery_images g
    LEFT JOIN gallery_categories c ON g.category_id = c.id
    ORDER BY g.created_at DESC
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
                        <li class="breadcrumb-item active text-secondary" aria-current="page">Gallery Management</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold mb-0">Dynamic Photo Gallery Manager</h1>
                <p class="text-secondary small mb-0">Upload, organize, and manage corporate visual assets.</p>
            </div>
            <div>
                <a href="<?php echo $base_url; ?>gallery.php" target="_blank" class="btn btn-outline-gold btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> View Live Gallery
                </a>
            </div>
        </div>

        <?php if ($uploadSuccess): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($uploadSuccess); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($uploadError): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($uploadError); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Upload Column -->
            <div class="col-lg-4" id="uploadForm">
                <div class="dashboard-card sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-3"><i class="bi bi-cloud-arrow-up-fill text-gold me-2"></i>Upload New Image</h5>
                    <form method="POST" action="gallery.php" enctype="multipart/form-data">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="action" value="upload_image">

                        <div class="mb-3">
                            <label for="title" class="form-label small fw-semibold">Photograph Title</label>
                            <input type="text" class="form-control form-control-sm" id="title" name="title" placeholder="e.g. Arabica Coffee Washing Station" required>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label small fw-semibold">Pillar / Category</label>
                            <select class="form-select form-select-sm" id="category_id" name="category_id" required>
                                <option value="">-- Choose Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label small fw-semibold">Select File (JPG, PNG, WebP)</label>
                            <input type="file" class="form-control form-control-sm" id="image" name="image" accept="image/jpeg,image/png,image/webp" required>
                            <div class="form-text" style="font-size: 11px;">Max file size: 5MB. Standard resolution recommended.</div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label small fw-semibold">Brief Caption / Description</label>
                            <textarea class="form-control form-control-sm" id="description" name="description" rows="3" placeholder="Context or operational description..."></textarea>
                        </div>

                        <div class="form-check mb-3 small">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1">
                            <label class="form-check-label text-secondary" for="is_featured">
                                Pin as Featured (Showcase in Homepage Highlights)
                            </label>
                        </div>

                        <button type="submit" class="btn btn-gold btn-sm w-100 fw-bold">
                            <i class="bi bi-upload me-1"></i> Save to Dynamic Gallery
                        </button>
                    </form>
                </div>
            </div>

            <!-- Existing Images List -->
            <div class="col-lg-8">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="bi bi-images text-gold me-2"></i>Gallery Assets (<?php echo count($images); ?>)</h5>
                    </div>

                    <?php if (empty($images)): ?>
                        <div class="text-center py-5 text-secondary">No photographs uploaded yet.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr class="small text-secondary">
                                        <th style="width: 70px;">Preview</th>
                                        <th>Title & Category</th>
                                        <th>Featured</th>
                                        <th>Uploaded</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($images as $img): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo $base_url . htmlspecialchars($img['image_path']); ?>" alt="thumbnail" class="rounded object-fit-cover" style="width: 55px; height: 45px;" onerror="this.src='../assets/images/logo1.jpg';">
                                            </td>
                                            <td>
                                                <div class="fw-semibold small"><?php echo htmlspecialchars($img['title']); ?></div>
                                                <span class="badge bg-navy text-gold border border-gold-subtle" style="font-size: 10px;">
                                                    <?php echo htmlspecialchars($img['category_name'] ?? 'General'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="gallery.php?toggle_featured=<?php echo $img['id']; ?>" class="btn btn-sm <?php echo $img['is_featured'] ? 'btn-gold text-dark' : 'btn-outline-secondary'; ?> py-0 px-2" style="font-size: 11px;">
                                                    <?php echo $img['is_featured'] ? '<i class="bi bi-star-fill"></i> Featured' : '<i class="bi bi-star"></i> Standard'; ?>
                                                </a>
                                            </td>
                                            <td class="small text-muted text-nowrap"><?php echo date('M d, Y', strtotime($img['created_at'])); ?></td>
                                            <td class="text-end">
                                                <a href="<?php echo $base_url . htmlspecialchars($img['image_path']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary p-1 px-2" title="Open full image"><i class="bi bi-eye"></i></a>
                                                <a href="gallery.php?delete=<?php echo $img['id']; ?>" class="btn btn-sm btn-outline-danger p-1 px-2" onclick="return confirm('Permanently delete this photo from the gallery?');" title="Delete photo"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
