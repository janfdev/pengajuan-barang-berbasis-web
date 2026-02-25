<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-bell"></i> Notifikasi</h1>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php 
// Fetch all notifications
$notifications = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $notifications[] = $row;
}
?>

<?php if(count($notifications) > 0): ?>
<div class="mb-3">
    <form action="<?php echo BASE_URL; ?>notifikasi/mark-all-as-read" method="POST" class="d-inline">
        <button type="submit" class="btn btn-sm btn-primary">
            <i class="bi bi-check-all"></i> Tandai Semua Sudah Dibaca
        </button>
    </form>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <?php 
        $hasNotifications = false;
        foreach ($notifications as $row): 
            $hasNotifications = true;
            $typeClass = [
                'info' => 'border-primary',
                'success' => 'border-success',
                'warning' => 'border-warning',
                'danger' => 'border-danger'
            ];
            $typeIcon = [
                'info' => 'bi-info-circle',
                'success' => 'bi-check-circle',
                'warning' => 'bi-exclamation-triangle',
                'danger' => 'bi-x-circle'
            ];
        ?>
        <div class="card mb-3 shadow-sm border-start border-4 <?php echo $typeClass[$row['type']] ?? 'border-primary'; ?> <?php echo $row['is_read'] == 0 ? 'bg-light' : ''; ?>">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-2">
                            <i class="bi <?php echo $typeIcon[$row['type']] ?? 'bi-info-circle'; ?> text-<?php echo $row['type']; ?>"></i>
                            <?php echo htmlspecialchars($row['title']); ?>
                            <?php if($row['is_read'] == 0): ?>
                                <span class="badge bg-primary">Baru</span>
                            <?php endif; ?>
                        </h5>
                        <p class="card-text mb-2"><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> <?php echo date('d F Y H:i', strtotime($row['created_at'])); ?>
                        </small>
                        <?php if(!empty($row['pengajuan_id'])): ?>
                        <div class="mt-2">
                            <a href="<?php echo BASE_URL . 'pengajuan-barang/detail/' . $row['pengajuan_id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Lihat Pengajuan
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if($row['is_read'] == 0): ?>
                    <form action="<?php echo BASE_URL . 'notifikasi/mark-as-read/' . $row['id']; ?>" method="POST" class="ms-2">
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Tandai sudah dibaca">
                            <i class="bi bi-check"></i>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(!$hasNotifications): ?>
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-bell-slash display-1 text-muted"></i>
                <p class="mt-3 text-muted">Belum ada notifikasi</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
