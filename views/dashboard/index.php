<h2 class="mt-4 mb-4">Dashboard Overview</h2>

<!-- Pengajuan Statistics Cards -->
<?php if($_SESSION['user_role'] == 'admin'): ?>
<div class="row mb-4">
    <!-- Pending Pengajuan - URGENT -->
    <div class="col-md-3">
        <div class="card text-white mb-4 shadow rounded-3 border-0" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-2">Pengajuan Pending</h6>
                        <h2 class="mb-0 fw-bold"><?php echo number_format($pengajuanPending ?? 0); ?></h2>
                        <small class="text-white-50">Perlu di-review!</small>
                    </div>
                    <i class="bi bi-clock-history fs-1 text-white-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top border-white-50 p-2">
                <a href="<?php echo BASE_URL; ?>pengajuan-barang?status=diajukan" class="text-white text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Approved -->
    <div class="col-md-3">
        <div class="card bg-success text-white mb-4 shadow rounded-3 border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-2">Disetujui</h6>
                        <h2 class="mb-0 fw-bold"><?php echo number_format($pengajuanDisetujui ?? 0); ?></h2>
                        <small class="text-white-50">Total disetujui</small>
                    </div>
                    <i class="bi bi-check-circle-fill fs-1 text-white-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top border-white-50 p-2">
                <a href="<?php echo BASE_URL; ?>pengajuan-barang?status=disetujui" class="text-white text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Rejected -->
    <div class="col-md-3">
        <div class="card bg-danger text-white mb-4 shadow rounded-3 border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-2">Ditolak</h6>
                        <h2 class="mb-0 fw-bold"><?php echo number_format($pengajuanDitolak ?? 0); ?></h2>
                        <small class="text-white-50">Total ditolak</small>
                    </div>
                    <i class="bi bi-x-circle-fill fs-1 text-white-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top border-white-50 p-2">
                <a href="<?php echo BASE_URL; ?>pengajuan-barang?status=ditolak" class="text-white text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Revisi -->
    <div class="col-md-3">
        <div class="card bg-warning text-dark mb-4 shadow rounded-3 border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-dark-50 text-uppercase mb-2">Revisi</h6>
                        <h2 class="mb-0 fw-bold"><?php echo number_format($pengajuanRevisi ?? 0); ?></h2>
                        <small class="text-dark-50">Perlu revisi</small>
                    </div>
                    <i class="bi bi-arrow-repeat fs-1 text-dark-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top border-dark-50 p-2">
                <a href="<?php echo BASE_URL; ?>pengajuan-barang?status=revisi" class="text-dark text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Role-based Statistics -->
<?php if($_SESSION['user_role'] == 'pemohon'): ?>
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white mb-4 shadow rounded-3 border-0">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase mb-2">Total Pengajuan Saya</h6>
                <h2 class="mb-0 fw-bold"><?php echo number_format($totalPengajuan ?? 0); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark mb-4 shadow rounded-3 border-0">
            <div class="card-body">
                <h6 class="text-dark-50 text-uppercase mb-2">Menunggu Persetujuan</h6>
                <h2 class="mb-0 fw-bold"><?php echo number_format($roleStats['diajukan'] ?? 0); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white mb-4 shadow rounded-3 border-0">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase mb-2">Disetujui</h6>
                <h2 class="mb-0 fw-bold"><?php echo number_format($roleStats['disetujui'] ?? 0); ?></h2>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if($_SESSION['user_role'] == 'approver'): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card bg-warning text-dark mb-4 shadow rounded-3 border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-dark-50 text-uppercase mb-2">Pengajuan Menunggu Persetujuan</h6>
                        <h2 class="mb-0 fw-bold"><?php echo number_format($pengajuanPending ?? 0); ?></h2>
                        <small class="text-dark-50">Perlu di-review segera!</small>
                    </div>
                    <a href="<?php echo BASE_URL; ?>pengajuan-barang?status=diajukan" class="btn btn-dark">
                        <i class="bi bi-eye"></i> Review Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Low Stock Warning (Admin Only) -->
<?php if($_SESSION['user_role'] == 'admin' && !empty($lowStock)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning border-0 shadow-sm">
            <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill"></i> Peringatan Stok Menipis</h5>
            <hr>
            <div class="row">
                <?php foreach($lowStock as $item): ?>
                <div class="col-md-3 mb-2">
                    <strong><?php echo htmlspecialchars($item['nama_barang']); ?></strong><br>
                    <small>Stok: <?php echo $item['stok']; ?> / Minimum: <?php echo $item['stok_minimum']; ?></small>
                </div>
                <?php endforeach; ?>
            </div>
            <hr>
            <a href="<?php echo BASE_URL; ?>stok-barang" class="btn btn-warning btn-sm">
                <i class="bi bi-boxes"></i> Kelola Stok
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Chart Section - Only for Admin -->
<?php if($_SESSION['user_role'] == 'admin'): ?>
<div class="row mt-4">
    <div class="col-xl-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-gradient text-white py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pie-chart-fill me-2"></i>Pengajuan per Kategori</h5>
            </div>
            <div class="card-body">
                <canvas id="kategoriChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-gradient text-white py-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <h5 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill me-2"></i>Trend Pengajuan 6 Bulan Terakhir</h5>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Informasi Sistem -->
<div class="row mt-4">
    <div class="col-xl-12">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Sistem</h5>
            </div>
            <div class="card-body">
                <p>Selamat datang di <strong>Sistem Pengajuan Barang</strong>.</p>
                <?php if($_SESSION['user_role'] == 'admin'): ?>
                    <p>Sebagai <strong>Admin</strong>, Anda dapat:</p>
                    <ul>
                        <li>Menyetujui atau menolak pengajuan barang</li>
                        <li>Mencatat barang masuk dari pengajuan yang disetujui</li>
                        <li>Mengelola stok barang dan user</li>
                        <li>Melihat statistik dan chart analytics</li>
                    </ul>
                    <?php if(($pengajuanPending ?? 0) > 0): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle-fill"></i> 
                            Anda memiliki <strong><?php echo $pengajuanPending; ?> pengajuan pending</strong> yang perlu di-review!
                        </div>
                    <?php endif; ?>
                <?php elseif($_SESSION['user_role'] == 'approver'): ?>
                    <p>Sebagai <strong>Approver</strong>, Anda dapat:</p>
                    <ul>
                        <li>Menyetujui atau menolak pengajuan barang</li>
                        <li>Meminta revisi pengajuan jika diperlukan</li>
                        <li>Melihat semua pengajuan yang masuk</li>
                    </ul>
                <?php else: ?>
                    <p>Sebagai <strong>Pemohon</strong>, Anda dapat:</p>
                    <ul>
                        <li>Mengajukan barang baru dengan form lengkap</li>
                        <li>Melihat status pengajuan Anda</li>
                        <li>Mengedit pengajuan yang masih diajukan atau revisi</li>
                        <li>Melihat timeline pengajuan</li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if($_SESSION['user_role'] == 'admin'): ?>
<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Kategori Chart
<?php if(!empty($chartData['kategori']['labels'])): ?>
const kategoriCtx = document.getElementById('kategoriChart').getContext('2d');
const kategoriChart = new Chart(kategoriCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($chartData['kategori']['labels']); ?>,
        datasets: [{
            data: <?php echo json_encode($chartData['kategori']['data']); ?>,
            backgroundColor: [
                'rgba(13, 110, 253, 0.8)',
                'rgba(25, 135, 84, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(220, 53, 69, 0.8)',
                'rgba(108, 117, 125, 0.8)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
<?php endif; ?>

// Monthly Chart
<?php if(!empty($chartData['monthly']['labels'])): ?>
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($chartData['monthly']['labels']); ?>,
        datasets: [{
            label: 'Pengajuan',
            data: <?php echo json_encode($chartData['monthly']['data']); ?>,
            backgroundColor: 'rgba(13, 110, 253, 0.7)',
            borderColor: 'rgba(13, 110, 253, 1)',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
<?php endif; ?>
</script>
<?php endif; ?>
