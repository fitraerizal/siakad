<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    // Get school config from database (fallback to config file)
    $schoolConfig = Config::getSchoolConfig();
    $appName = config('app.name', 'SIAKAD');
    $schoolName = $schoolConfig['nama_sekolah'] ?? '';
    $pageTitle = isset($title) ? htmlspecialchars($title) : $appName;
    if ($schoolName) {
        $pageTitle = $pageTitle . ' - ' . htmlspecialchars($schoolName);
    }
    
    // Get school name and logo for display
    $namaSekolah = $schoolConfig['nama_sekolah'] ?? 'SIAKAD';
    $logoSekolah = $schoolConfig['logo_sekolah'] ?? '';
    ?>
    <title><?= $pageTitle ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
    
    <script>
        // Base URL untuk JavaScript
        var baseUrl = '<?= base_url() ?>';
    </script>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar - Desktop -->
            <div class="col-md-2 col-lg-2 sidebar d-none d-md-block p-0">
                <div class="sidebar-header p-4 text-center text-white">
                    <div class="mb-3">
                        <div class="mb-2">
                            <?php if ($logoSekolah): ?>
                                <img src="<?= base_url($logoSekolah) ?>" alt="Logo Sekolah" class="school-logo-sidebar">
                            <?php else: ?>
                                <i class="bi bi-mortarboard-fill" style="font-size: 2.5rem;"></i>
                            <?php endif; ?>
                        </div>
                        <h5 class="mb-0">SIAKAD</h5>
                        <small class="opacity-75"><?= htmlspecialchars($namaSekolah) ?></small>
                    </div>
                </div>
                
                <?php include __DIR__ . '/menu.php'; ?>
            </div>
            
            <!-- Main Content -->
            <div class="col-12 col-md-10 col-lg-10 main-content">
                <!-- Mobile Navbar dengan Hamburger Menu -->
                <div class="d-md-none mb-3">
                    <nav class="navbar navbar-expand-md navbar-light mobile-navbar">
                        <div class="container-fluid px-3">
                            <div class="d-flex align-items-center w-100 justify-content-between">
                                <!-- Logo & Title -->
                                <div class="d-flex align-items-center">
                                    <?php if ($logoSekolah): ?>
                                        <img src="<?= base_url($logoSekolah) ?>" alt="Logo" class="me-2 mobile-logo">
                                    <?php else: ?>
                                        <i class="bi bi-mortarboard-fill text-primary me-2" style="font-size: 1.5rem;"></i>
                                    <?php endif; ?>
                                    <span class="fw-bold text-primary">SIAKAD</span>
                                </div>
                                
                                <div class="d-flex align-items-center gap-2">
                                    <!-- User Avatar -->
                                    <div class="user-avatar-mobile">
                                        <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?>
                                    </div>
                                    
                                    <!-- Hamburger Button -->
                                    <button class="navbar-toggler mobile-navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-expanded="false" aria-label="Toggle navigation">
                                        <span class="navbar-toggler-icon"></span>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Mobile Sidebar Collapse - Inside navbar -->
                            <div class="collapse navbar-collapse mt-3" id="mobileSidebar">
                                <div class="mobile-menu">
                                    <?php 
                                    // Include menu dengan context mobile
                                    $isMobileMenu = true;
                                    include __DIR__ . '/menu.php'; 
                                    ?>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
                
                <!-- Desktop Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light mb-4 d-none d-md-flex">
                    <div class="container-fluid">
                        <div class="d-flex align-items-center">
                            <h4 class="mb-0 me-3"><?= isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard' ?></h4>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <span class="text-muted">Selamat datang,</span>
                                <strong><?= htmlspecialchars($user['nama'] ?? 'User') ?></strong>
                            </div>
                            <div class="user-avatar">
                                <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?>
                            </div>
                        </div>
                    </div>
                </nav>
                
                <!-- Flash Messages -->
                <?php if ($error = flash('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success = flash('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Content -->
                <?= $content ?? '' ?>

