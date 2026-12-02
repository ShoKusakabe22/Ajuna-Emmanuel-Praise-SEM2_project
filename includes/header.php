<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config/db.php';
}

$base_url = isset($base_url) ? $base_url : '';
$current_page = basename($_SERVER['PHP_SELF']);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " | " . SITE_NAME : SITE_NAME . " — " . SITE_TAGLINE; ?></title>
    <meta name="description" content="Vitora Holdings is a premier diversified corporate and investment group in East Africa.">
    
    <!-- Theme Initializer script to prevent flashing -->
    <script>
        (function() {
            var savedTheme = localStorage.getItem('vitora-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    
    <!-- Google Fonts: Inter & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 UI Framework -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom Design System Stylesheet -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/styles.css">
    
    <!-- jQuery 3.7.1 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <?php if (isset($extra_head)) echo $extra_head; ?>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navigation Header -->
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-dark bg-navy shadow-sm py-3" id="mainNav">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="<?php echo $base_url; ?>index.php">
                    <span class="brand-text">VITORA <span class="brand-accent">HOLDINGS</span></span>
                </a>
                
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active text-gold' : ''; ?>" href="<?php echo $base_url; ?>index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active text-gold' : ''; ?>" href="<?php echo $base_url; ?>about.php">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'services.php') ? 'active text-gold' : ''; ?>" href="<?php echo $base_url; ?>services.php">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'gallery.php') ? 'active text-gold' : ''; ?>" href="<?php echo $base_url; ?>gallery.php">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active text-gold' : ''; ?>" href="<?php echo $base_url; ?>contact.php">Contact</a>
                        </li>
                    </ul>
                    
                    <div class="d-flex align-items-center gap-2">
                        <!-- Theme Toggle -->
                        <button class="btn btn-outline-gold rounded-circle p-2 lh-1" id="themeToggleBtn" title="Toggle Theme" aria-label="Toggle Dark/Light Mode">
                            <i class="bi bi-moon-stars" id="themeIcon"></i>
                        </button>
                        
                        <?php if (isLoggedIn()): ?>
                            <!-- Authenticated Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-navy-card dropdown-toggle text-light d-flex align-items-center gap-2 border border-gold-subtle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle text-gold"></i>
                                    <span class="small d-none d-sm-inline"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                                    <?php if (isAdmin()): ?>
                                        <span class="badge bg-gold text-dark small px-1.5 py-0.5">Admin</span>
                                    <?php endif; ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                    <?php if (isAdmin()): ?>
                                        <li><a class="dropdown-item py-2" href="<?php echo $base_url; ?>admin/dashboard.php"><i class="bi bi-speedometer2 me-2 text-gold"></i>Admin Dashboard</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo $base_url; ?>admin/gallery.php"><i class="bi bi-images me-2 text-gold"></i>Gallery Manager</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo $base_url; ?>admin/contacts.php"><i class="bi bi-envelope me-2 text-gold"></i>Inquiries Inbox</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo $base_url; ?>admin/quotes.php"><i class="bi bi-file-earmark-spreadsheet me-2 text-gold"></i>B2B Quotations</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo $base_url; ?>admin/users.php"><i class="bi bi-people me-2 text-gold"></i>User Directory</a></li>
                                    <?php else: ?>
                                        <li><a class="dropdown-item py-2" href="<?php echo $base_url; ?>user/dashboard.php"><i class="bi bi-speedometer me-2 text-gold"></i>My Dashboard</a></li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item py-2 text-danger" href="<?php echo $base_url; ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <!-- Guest State -->
                            <a href="<?php echo $base_url; ?>login.php" class="btn btn-link text-light text-decoration-none px-3 small">Sign In</a>
                            <a href="<?php echo $base_url; ?>register.php" class="btn btn-gold btn-sm px-3 py-1.5 fw-semibold">Sign Up</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Global Flash Alerts Container -->
    <?php if ($flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?> alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center gap-2">
                <?php if ($flash['type'] === 'success'): ?>
                    <i class="bi bi-check-circle-fill fs-5"></i>
                <?php elseif ($flash['type'] === 'danger'): ?>
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <?php else: ?>
                    <i class="bi bi-info-circle-fill fs-5"></i>
                <?php endif; ?>
                <div><?php echo htmlspecialchars($flash['message']); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>
