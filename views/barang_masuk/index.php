<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Barang Masuk</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?php echo BASE_URL; ?>barang-masuk/create" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Input Barang Masuk
        </a>
    </div>
</div>

<!-- Filter Status -->
<div class="card mb-3 shadow-sm border-0">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-3">
                <label class="form-label fw-bold">Filter Status:</label>
            </div>
            <div class="col-md-9">
                <div class="btn-group" role="group">
                    <a href="<?php echo BASE_URL; ?>barang-masuk" class="btn btn-sm <?php echo !isset($_GET['status']) ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        <i class="bi bi-list-ul"></i> Semua
                    </a>
                    <a href="<?php echo BASE_URL; ?>barang-masuk?status=pending" class="btn btn-sm <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'btn-warning' : 'btn-outline-warning'; ?>">
                        <i class="bi bi-clock-history"></i> Pending
                    </a>
                    <a href="<?php echo BASE_URL; ?>barang-masuk?status=approved" class="btn btn-sm <?php echo (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'btn-success' : 'btn-outline-success'; ?>">
                        <i class="bi bi-check-circle"></i> Approved
                    </a>
                    <a href="<?php echo BASE_URL; ?>barang-masuk?status=rejected" class="btn btn-sm <?php echo (isset($_GET['status']) && $_GET['status'] == 'rejected') ? 'btn-danger' : 'btn-outline-danger'; ?>">
                        <i class="bi bi-x-circle"></i> Rejected
                    </a>
                </div>
            </div>
        </div>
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
                <th>Pengaju</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                // Status badge colors
                $statusBadge = [
                    'pending' => 'bg-warning text-dark',
                    'approved' => 'bg-success',
                    'rejected' => 'bg-danger'
                ];
                $statusIcon = [
                    'pending' => 'bi-clock-history',
                    'approved' => 'bi-check-circle-fill',
                    'rejected' => 'bi-x-circle-fill'
                ];
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['tanggal_masuk'])); ?></td>
                <td class="fw-bold"><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kategori']); ?></span></td>
                <td><?php echo number_format($row['jumlah']); ?></td>
                <td><?php echo htmlspecialchars($row['uploader_name']); ?></td>
                <td>
                    <span class="badge <?php echo $statusBadge[$row['status']]; ?>">
                        <i class="bi <?php echo $statusIcon[$row['status']]; ?>"></i>
                        <?php echo ucfirst($row['status']); ?>
                    </span>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="<?php echo BASE_URL . 'barang-masuk/detail/' . $row['id']; ?>" class="btn btn-sm btn-info text-white" title="Lihat Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        
                        <?php 
                        // Edit: Admin can edit all, Staff can only edit their own PENDING
                        $canEdit = false;
                        if ($_SESSION['user_role'] == 'admin') {
                            $canEdit = true;
                        } elseif ($row['user_id'] == $_SESSION['user_id'] && $row['status'] == 'pending') {
                            $canEdit = true;
                        }
                        
                        if ($canEdit): 
                        ?>
                        <a href="<?php echo BASE_URL . 'barang-masuk/edit/' . $row['id']; ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php 
                        // Delete: Only admin can delete
                        if ($_SESSION['user_role'] == 'admin'): 
                        ?>
                        <a href="<?php echo BASE_URL . 'barang-masuk/delete/' . $row['id']; ?>" 
                           class="btn btn-sm btn-danger" 
                           title="Hapus"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if(!empty($row['bukti_file'])): ?>
                            <a href="<?php echo BASE_URL . 'uploads/' . $row['bukti_file']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat Bukti">
                                <i class="bi bi-file-earmark"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php 
                        // Approve/Reject buttons - Only for admin and only for pending status
                        if ($_SESSION['user_role'] == 'admin' && $row['status'] == 'pending'): 
                        ?>
                            <a href="<?php echo BASE_URL . 'barang-masuk/approve/' . $row['id']; ?>" 
                               class="btn btn-sm btn-success" 
                               title="Setujui"
                               onclick="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
                                <i class="bi bi-check-lg"></i>
                            </a>
                            <button type="button" 
                                    class="btn btn-sm btn-danger" 
                                    title="Tolak"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#rejectModal<?php echo $row['id']; ?>">
                                <i class="bi bi-x-lg"></i>
                            </button>
                            
                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Tolak Pengajuan</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="<?php echo BASE_URL . 'barang-masuk/reject/' . $row['id']; ?>" method="POST">
                                            <div class="modal-body">
                                                <p><strong>Nama Barang:</strong> <?php echo htmlspecialchars($row['nama_barang']); ?></p>
                                                <p><strong>Pengaju:</strong> <?php echo htmlspecialchars($row['uploader_name']); ?></p>
                                                <hr>
                                                <div class="mb-3">
                                                    <label for="rejection_reason<?php echo $row['id']; ?>" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="rejection_reason<?php echo $row['id']; ?>" name="rejection_reason" rows="3" required placeholder="Masukkan alasan penolakan..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Pengajuan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <?php if($stmt->rowCount() == 0): ?>
        <p class="text-center text-muted mt-3">Belum ada data barang masuk.</p>
    <?php endif; ?>
</div>
