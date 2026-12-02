<?php
require_once __DIR__ . '/config/db.php';

$pdo = getDBConnection();
$page_title = 'Dynamic Visual Gallery';

// Fetch Categories
$categories = $pdo->query("SELECT id, name, slug, description FROM gallery_categories ORDER BY id ASC")->fetchAll();

// Fetch Images with Category Information
$imagesStmt = $pdo->query("
    SELECT g.id, g.title, g.description, g.image_path, g.is_featured, g.views_count, g.created_at,
           c.name AS category_name, c.slug AS category_slug
    FROM gallery_images g
    LEFT JOIN gallery_categories c ON g.category_id = c.id
    ORDER BY g.is_featured DESC, g.created_at DESC
");
$images = $imagesStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="flex-grow-1">
    <!-- Hero Banner -->
    <section class="py-5 bg-navy border-bottom border-gold-subtle text-light text-center">
        <div class="container py-4">
            <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Portfolio Visuals</span>
            <h1 class="display-5 fw-bold mb-3" style="font-family: var(--font-serif);">Dynamic Operations Gallery</h1>
            <p class="lead text-secondary mx-auto" style="max-width: 650px;">
                Visual documentation of Vitora Holdings' operations across specialty agroforestry, fleet telematics, regional logistics, and healthcare deployments.
            </p>
            <?php if (isAdmin()): ?>
                <div class="mt-3">
                    <a href="admin/gallery.php" class="btn btn-gold btn-sm"><i class="bi bi-cloud-arrow-up-fill me-1"></i> Admin Gallery Manager</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-5">
        <div class="container">
            <!-- Filter Bar & Search -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-5">
                <!-- Category Filter Buttons (jQuery Powered) -->
                <div class="d-flex flex-wrap gap-2 justify-content-center" id="galleryFilterNav">
                    <button class="gallery-filter-btn active" data-filter="all">All Sectors (<?php echo count($images); ?>)</button>
                    <?php foreach ($categories as $cat): ?>
                        <button class="gallery-filter-btn" data-filter="<?php echo htmlspecialchars($cat['slug']); ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Live Search Input (jQuery Powered) -->
                <div style="min-width: 250px;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-navy-card text-gold border-secondary-subtle"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="gallerySearchInput" placeholder="Filter by keyword...">
                    </div>
                </div>
            </div>

            <!-- Gallery Cards Grid -->
            <?php if (empty($images)): ?>
                <div class="text-center py-5 text-secondary">
                    <i class="bi bi-images fs-1 text-muted mb-2 d-block"></i>
                    <p>No photographs found in the gallery database table.</p>
                </div>
            <?php else: ?>
                <div class="row g-4" id="galleryGrid">
                    <?php foreach ($images as $img): ?>
                        <div class="col-lg-4 col-md-6 gallery-item" data-category="<?php echo htmlspecialchars($img['category_slug'] ?? 'all'); ?>">
                            <div class="gallery-card h-100 d-flex flex-column">
                                <div class="gallery-img-wrapper" data-bs-toggle="modal" data-bs-target="#imgModal<?php echo $img['id']; ?>">
                                    <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>" loading="lazy" onerror="this.src='assets/images/logo1.jpg';">
                                    <div class="gallery-overlay">
                                        <span class="btn btn-gold btn-sm rounded-circle p-2"><i class="bi bi-arrows-fullscreen"></i></span>
                                    </div>
                                    <?php if ($img['is_featured']): ?>
                                        <span class="position-absolute top-0 end-0 m-2 badge bg-gold text-dark shadow-sm">
                                            <i class="bi bi-star-fill me-1"></i> Featured
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-navy text-gold border border-gold-subtle small">
                                            <?php echo htmlspecialchars($img['category_name'] ?? 'General'); ?>
                                        </span>
                                        <span class="text-muted small" style="font-size: 11px;">
                                            <i class="bi bi-calendar3 me-1"></i><?php echo date('M Y', strtotime($img['created_at'])); ?>
                                        </span>
                                    </div>
                                    <h5 class="card-title fw-bold mb-2" style="font-family: var(--font-serif); font-size: 1.15rem;">
                                        <?php echo htmlspecialchars($img['title']); ?>
                                    </h5>
                                    <p class="card-text text-secondary small flex-grow-1">
                                        <?php echo htmlspecialchars($img['description']); ?>
                                    </p>
                                    <button class="btn btn-outline-gold btn-sm w-100 mt-3" data-bs-toggle="modal" data-bs-target="#imgModal<?php echo $img['id']; ?>">
                                        <i class="bi bi-zoom-in me-1"></i> View Full Resolution
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Image Lightbox Modal -->
                        <div class="modal fade" id="imgModal<?php echo $img['id']; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $img['id']; ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content bg-navy text-light border border-gold-subtle overflow-hidden">
                                    <div class="modal-header border-secondary-subtle">
                                        <h5 class="modal-title fw-bold text-gold" id="modalLabel<?php echo $img['id']; ?>">
                                            <?php echo htmlspecialchars($img['title']); ?>
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>" class="w-100 object-fit-contain" style="max-height: 520px; background: #000;" onerror="this.src='assets/images/logo1.jpg';">
                                        <div class="p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-gold text-dark"><?php echo htmlspecialchars($img['category_name'] ?? 'General'); ?></span>
                                                <span class="text-secondary small">Uploaded: <?php echo date('F d, Y', strtotime($img['created_at'])); ?></span>
                                            </div>
                                            <p class="text-secondary small mb-0" style="font-size: 14px; line-height: 1.6;">
                                                <?php echo htmlspecialchars($img['description']); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
