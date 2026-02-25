<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-clipboard-check"></i> Data Pengajuan Barang</h1>
    <?php if($_SESSION['user_role'] == 'pemohon'): ?>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?php echo BASE_URL; ?>pengajuan-barang/create" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Buat Pengajuan Baru
        </a>
    </div>
    <?php endif; ?>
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

<!-- Search and Filters -->
<div class="card mb-3 shadow-sm border-0">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>pengajuan-barang" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Cari:</label>
                <input type="text" class="form-control" name="search" placeholder="Nama barang atau pemohon..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Status:</label>
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="diajukan" <?php echo (isset($_GET['status']) && $_GET['status'] == 'diajukan') ? 'selected' : ''; ?>>Diajukan</option>
                    <option value="disetujui" <?php echo (isset($_GET['status']) && $_GET['status'] == 'disetujui') ? 'selected' : ''; ?>>Disetujui</option>
                    <option value="ditolak" <?php echo (isset($_GET['status']) && $_GET['status'] == 'ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                    <option value="revisi" <?php echo (isset($_GET['status']) && $_GET['status'] == 'revisi') ? 'selected' : ''; ?>>Revisi</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Kategori:</label>
                <select class="form-select" name="kategori">
                    <option value="">Semua Kategori</option>
                    <?php 
                    $kategoriStmt->execute();
                    while ($kat = $kategoriStmt->fetch(PDO::FETCH_ASSOC)): 
                    ?>
                        <option value="<?php echo htmlspecialchars($kat['kategori']); ?>" <?php echo (isset($_GET['kategori']) && $_GET['kategori'] == $kat['kategori']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($kat['kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <?php if($_SESSION['user_role'] == 'admin'): ?>
            <div class="col-md-2">
                <label class="form-label fw-bold">Divisi:</label>
                <select class="form-select" name="divisi">
                    <option value="">Semua Divisi</option>
                    <?php 
                    $divisiStmt->execute();
                    while ($div = $divisiStmt->fetch(PDO::FETCH_ASSOC)): 
                    ?>
                        <option value="<?php echo htmlspecialchars($div['divisi']); ?>" <?php echo (isset($_GET['divisi']) && $_GET['divisi'] == $div['divisi']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($div['divisi']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="<?php echo BASE_URL; ?>pengajuan-barang" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive bg-white shadow-sm p-4 rounded">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Pemohon</th>
                <?php if($_SESSION['user_role'] == 'admin'): ?>
                <th>Divisi</th>
                <?php endif; ?>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $hasRows = false;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                $hasRows = true; 
                $statusBadge = [
                    'diajukan' => 'bg-warning text-dark',
                    'disetujui' => 'bg-success',
                    'ditolak' => 'bg-danger',
                    'revisi' => 'bg-info text-dark'
                ];
                $statusIcon = [
                    'diajukan' => 'bi-clock-history',
                    'disetujui' => 'bi-check-circle-fill',
                    'ditolak' => 'bi-x-circle-fill',
                    'revisi' => 'bi-arrow-repeat'
                ];
                $statusText = [
                    'diajukan' => 'Diajukan',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak',
                    'revisi' => 'Revisi'
                ];
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                <td class="fw-bold"><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kategori']); ?></span></td>
                <td><?php echo number_format($row['jumlah']); ?> Unit</td>
                <td><?php echo htmlspecialchars($row['pemohon_name']); ?></td>
                <?php if($_SESSION['user_role'] == 'admin'): ?>
                <td><?php echo htmlspecialchars($row['divisi'] ?? '-'); ?></td>
                <?php endif; ?>
                <td>
                    <span class="badge <?php echo $statusBadge[$row['status']]; ?>">
                        <i class="bi <?php echo $statusIcon[$row['status']]; ?>"></i>
                        <?php echo $statusText[$row['status']]; ?>
                    </span>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="<?php echo BASE_URL . 'pengajuan-barang/detail/' . $row['id']; ?>" class="btn btn-sm btn-info text-white" title="Lihat Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        
                        <?php 
                        // Edit: Pemohon can only edit their own diajukan/revisi pengajuan
                        $canEdit = false;
                        if ($_SESSION['user_role'] == 'pemohon' && $row['user_id'] == $_SESSION['user_id'] && in_array($row['status'], ['diajukan', 'revisi'])) {
                            $canEdit = true;
                        } elseif ($_SESSION['user_role'] == 'admin') {
                            $canEdit = true;
                        }
                        
                        if ($canEdit): 
                        ?>
                        <a href="<?php echo BASE_URL . 'pengajuan-barang/edit/' . $row['id']; ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php 
                        // Delete: Only admin or pemohon can delete their own pending pengajuan
                        $canDelete = false;
                        if ($_SESSION['user_role'] == 'admin') {
                            $canDelete = true;
                        } elseif ($_SESSION['user_role'] == 'pemohon' && $row['user_id'] == $_SESSION['user_id'] && $row['status'] == 'diajukan') {
                            $canDelete = true;
                        }
                        
                        if ($canDelete): 
                        ?>
                        <a href="<?php echo BASE_URL . 'pengajuan-barang/delete/' . $row['id']; ?>" 
                           class="btn btn-sm btn-danger" 
                           title="Hapus"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus pengajuan ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <?php 
    if(!$hasRows): 
    ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox display-1"></i>
            <p class="mt-3">Belum ada data pengajuan barang.</p>
            <?php if($_SESSION['user_role'] == 'pemohon'): ?>
            <a href="<?php echo BASE_URL; ?>pengajuan-barang/create" class="btn btn-primary mt-2">
                <i class="bi bi-plus-circle"></i> Buat Pengajuan Baru
            </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
