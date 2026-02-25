<!-- Sidebar -->
<div class="bg-white border-end" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-white fw-bold text-primary p-3">
        <i class="bi bi-box-seam me-2"></i> Pengajuan Barang
    </div>
    <div class="list-group list-group-flush">
        <a href="<?php echo BASE_URL; ?>dashboard" class="list-group-item list-group-item-action list-group-item-light p-3 <?php echo (!isset($_GET['url']) || $_GET['url'] == 'dashboard') ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        
        <a href="<?php echo BASE_URL; ?>pengajuan-barang" class="list-group-item list-group-item-action list-group-item-light p-3 <?php echo (strpos($_GET['url'] ?? '', 'pengajuan-barang') === 0) ? 'active' : ''; ?>">
            <i class="bi bi-clipboard-check me-2"></i> Pengajuan Barang
        </a>

        <?php if(in_array($_SESSION['user_role'], ['approver', 'admin'])): ?>
        <a href="<?php echo BASE_URL; ?>pengajuan-barang?status=diajukan" class="list-group-item list-group-item-action list-group-item-light p-3 <?php echo (isset($_GET['status']) && $_GET['status'] == 'diajukan') ? 'active' : ''; ?>">
            <i class="bi bi-clock-history me-2"></i> Menunggu Persetujuan
        </a>
        <?php endif; ?>

        <a href="<?php echo BASE_URL; ?>notifikasi" class="list-group-item list-group-item-action list-group-item-light p-3 <?php echo (strpos($_GET['url'] ?? '', 'notifikasi') === 0) ? 'active' : ''; ?>">
            <i class="bi bi-bell me-2"></i> Notifikasi
            <?php
            $database = new Database();
            $db = $database->getConnection();
            $notifikasi = new Notifikasi($db);
            $unreadCount = $notifikasi->getUnreadCount($_SESSION['user_id']);
            if($unreadCount > 0):
            ?>
            <span class="badge bg-danger rounded-pill float-end"><?php echo $unreadCount; ?></span>
            <?php endif; ?>
        </a>

        <?php if($_SESSION['user_role'] == 'admin'): ?>
        <hr class="my-2">
        <div class="px-3 py-2 text-muted small fw-bold">MANAJEMEN</div>
        <a href="<?php echo BASE_URL; ?>stok-barang" class="list-group-item list-group-item-action list-group-item-light p-3 <?php echo (strpos($_GET['url'] ?? '', 'stok-barang') === 0) ? 'active' : ''; ?>">
            <i class="bi bi-boxes me-2"></i> Stok Barang
        </a>
        <a href="<?php echo BASE_URL; ?>users" class="list-group-item list-group-item-action list-group-item-light p-3 <?php echo (strpos($_GET['url'] ?? '', 'users') === 0) ? 'active' : ''; ?>">
            <i class="bi bi-people me-2"></i> Manajemen User
        </a>
        <?php endif; ?>

        <hr class="my-2">
        <?php if($_SESSION['user_role'] == 'admin'): ?>
        <a href="<?php echo BASE_URL; ?>barang-masuk" class="list-group-item list-group-item-action list-group-item-light p-3 <?php echo (strpos($_GET['url'] ?? '', 'barang-masuk') === 0) ? 'active' : ''; ?>">
            <i class="bi bi-arrow-down-circle me-2"></i> Barang Masuk
        </a>
        
        <a href="<?php echo BASE_URL; ?>barang-keluar" class="list-group-item list-group-item-action list-group-item-light p-3 <?php echo (strpos($_GET['url'] ?? '', 'barang-keluar') === 0) ? 'active' : ''; ?>">
            <i class="bi bi-arrow-up-circle me-2"></i> Barang Keluar
        </a>
        <?php endif; ?>

        <a href="<?php echo BASE_URL; ?>auth/logout" class="list-group-item list-group-item-action list-group-item-light p-3 text-danger mt-auto">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>
</div>

<!-- Page Content wrapper -->
<div id="page-content-wrapper" class="w-100">
    <!-- Top navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container-fluid">
            <button class="btn btn-primary" id="sidebarToggle"><i class="bi bi-list"></i></button>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?php echo BASE_URL; ?>notifikasi">
                            <i class="bi bi-bell fs-5"></i>
                            <?php
                            $database = new Database();
                            $db = $database->getConnection();
                            $notifikasi = new Notifikasi($db);
                            $unreadCount = $notifikasi->getUnreadCount($_SESSION['user_id']);
                            if($unreadCount > 0):
                            ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo $unreadCount; ?>
                            </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-secondary">
                            Halo, <strong><?php echo $_SESSION['user_name']; ?></strong> 
                            <span class="badge bg-primary"><?php echo ucfirst($_SESSION['user_role']); ?></span>
                            <?php if(!empty($_SESSION['user_divisi'])): ?>
                            <small class="text-muted">(<?php echo htmlspecialchars($_SESSION['user_divisi']); ?>)</small>
                            <?php endif; ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid p-4">
