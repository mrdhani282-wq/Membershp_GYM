<?php
$current_page = basename($_SERVER['PHP_SELF']);
$page_titles = [
    'index.php' => ['Member', 'Daftar Member'],
    'detail.php' => ['Member', 'Detail Member'],
    'tambah.php' => ['Member', 'Tambah Member'],
    'edit.php' => ['Member', 'Edit Member'],
    'presensi.php' => ['Presensi', 'Catat Kunjungan'],
    'trainer.php' => ['Trainer', 'Manajemen Trainer'],
];
$page_title = $page_titles[$current_page] ?? ['Dashboard', 'Dashboard'];
$bc_parent = $page_title[0];
$bc_current = $page_title[1];
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $bc_current ?> - Gym Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <div class="sidebar-overlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">G</div>
            <span class="logo-text">Gym Management</span>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item">
                <i class="fas fa-users nav-icon"></i>
                <span class="nav-label">Member</span>
            </a>
            <a href="trainer.php" class="nav-item">
                <i class="fas fa-dumbbell nav-icon"></i>
                <span class="nav-label">Trainer</span>
            </a>
            <a href="presensi.php" class="nav-item">
                <i class="fas fa-calendar-check nav-icon"></i>
                <span class="nav-label">Presensi</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <button class="theme-toggle">
                <i class="fas fa-moon nav-icon"></i>
                <span class="nav-label">Mode Gelap</span>
            </button>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="top-navbar">
            <button class="toggle-sidebar" title="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </button>

            <div class="breadcrumb-area">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php"><?= $bc_parent ?></a></li>
                        <li class="breadcrumb-item active"><?= $bc_current ?></li>
                    </ol>
                </nav>
            </div>

            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" placeholder="Cari member..." id="globalSearch" onkeyup="globalSearch(this.value)">
            </div>

            <div class="navbar-actions">
                <button class="action-btn position-relative" title="Notifikasi">
                    <i class="fas fa-bell"></i>
                    <span class="badge-dot"></span>
                </button>
                <button class="avatar-btn" title="Profil">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=2563EB&color=fff&size=80" alt="Avatar">
                </button>
            </div>
        </header>

        <div class="content-area">
            <?php if (isset($success) && $success): ?>
                <div data-flash data-flash-type="success" data-flash-title="Berhasil" style="display:none;"><?= $success ?></div>
            <?php endif; ?>
            <?php if (isset($error) && $error): ?>
                <div data-flash data-flash-type="error" data-flash-title="Gagal" style="display:none;"><?= $error ?></div>
            <?php endif; ?>

            <div class="skeleton-loader" style="display:none;">
                <div class="skeleton" style="height:40px;width:300px;margin-bottom:20px;"></div>
                <div class="skeleton" style="height:200px;width:100%;margin-bottom:16px;"></div>
                <div class="skeleton" style="height:200px;width:100%;"></div>
            </div>

<script>
function globalSearch(val) {
    if (window.location.pathname.includes('index.php') || window.location.pathname.endsWith('/gym/') || window.location.pathname.endsWith('/gym')) {
        if (val.length > 0) {
            window.location.href = 'index.php?search=' + encodeURIComponent(val);
        } else {
            window.location.href = 'index.php';
        }
    }
}
</script>
