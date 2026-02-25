<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-arrow-left-circle" onclick="history.back()" style="cursor: pointer;"></i> Detail Pengajuan Barang</h1>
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

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Pengajuan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150" class="text-secondary">Nama Barang</th>
                                <td class="fw-bold fs-5"><?php echo htmlspecialchars($data['nama_barang']); ?></td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Kategori</th>
                                <td><span class="badge bg-warning text-dark"><?php echo htmlspecialchars($data['kategori']); ?></span></td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Jumlah</th>
                                <td><?php echo number_format($data['jumlah']); ?> Unit</td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Tanggal Kebutuhan</th>
                                <td><?php echo date('d F Y', strtotime($data['tanggal_kebutuhan'])); ?></td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Status</th>
                                <td>
                                    <?php
                                    $statusBadge = [
                                        'diajukan' => 'bg-warning text-dark',
                                        'disetujui' => 'bg-success',
                                        'ditolak' => 'bg-danger',
                                        'revisi' => 'bg-info text-dark'
                                    ];
                                    $statusText = [
                                        'diajukan' => 'Diajukan',
                                        'disetujui' => 'Disetujui',
                                        'ditolak' => 'Ditolak',
                                        'revisi' => 'Revisi'
                                    ];
                                    ?>
                                    <span class="badge <?php echo $statusBadge[$data['status']]; ?> fs-6">
                                        <?php echo $statusText[$data['status']]; ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6 border-start">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150" class="text-secondary">Pemohon</th>
                                <td><?php echo htmlspecialchars($data['pemohon_name']); ?></td>
                            </tr>
                            <?php if(!empty($data['divisi'])): ?>
                            <tr>
                                <th class="text-secondary">Divisi</th>
                                <td><?php echo htmlspecialchars($data['divisi']); ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <th class="text-secondary">Tanggal Pengajuan</th>
                                <td><?php echo date('d F Y H:i', strtotime($data['created_at'])); ?></td>
                            </tr>
                            <?php if(!empty($data['approver_name'])): ?>
                            <tr>
                                <th class="text-secondary">Disetujui Oleh</th>
                                <td><?php echo htmlspecialchars($data['approver_name']); ?></td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Tanggal Persetujuan</th>
                                <td><?php echo date('d F Y H:i', strtotime($data['approved_at'])); ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <h6 class="text-secondary">Spesifikasi Barang</h6>
                    <p class="bg-light p-3 rounded"><?php echo nl2br(htmlspecialchars($data['spesifikasi'])); ?></p>
                </div>

                <div class="mb-3">
                    <h6 class="text-secondary">Alasan Pengajuan</h6>
                    <p class="bg-light p-3 rounded"><?php echo nl2br(htmlspecialchars($data['alasan_pengajuan'])); ?></p>
                </div>

                <?php if(!empty($data['rejection_reason'])): ?>
                <div class="alert alert-danger">
                    <h6><i class="bi bi-x-circle"></i> Alasan Penolakan</h6>
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['rejection_reason'])); ?></p>
                </div>
                <?php endif; ?>

                <?php if(!empty($data['revision_note'])): ?>
                <div class="alert alert-warning">
                    <h6><i class="bi bi-arrow-repeat"></i> Catatan Revisi</h6>
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['revision_note'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Timeline -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Timeline Pengajuan</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php 
                    $history->execute();
                    $hasHistory = false;
                    while ($hist = $history->fetch(PDO::FETCH_ASSOC)): 
                        $hasHistory = true;
                        $statusIcon = [
                            'diajukan' => 'bi-plus-circle text-primary',
                            'disetujui' => 'bi-check-circle text-success',
                            'ditolak' => 'bi-x-circle text-danger',
                            'revisi' => 'bi-arrow-repeat text-warning'
                        ];
                    ?>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="bi <?php echo $statusIcon[$hist['status']] ?? 'bi-circle'; ?> fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1"><?php echo ucfirst($hist['status']); ?></h6>
                            <p class="mb-1 text-muted small"><?php echo htmlspecialchars($hist['notes']); ?></p>
                            <small class="text-muted">
                                <?php echo htmlspecialchars($hist['action_by_name'] ?? 'System'); ?> - 
                                <?php echo date('d F Y H:i', strtotime($hist['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    
                    <?php if(!$hasHistory): ?>
                    <p class="text-muted text-center">Belum ada riwayat</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Gambar Barang -->
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-image"></i> Gambar Barang</h6>
            </div>
            <div class="card-body text-center">
                <?php if(!empty($data['gambar_barang'])): ?>
                    <img src="<?php echo BASE_URL . 'uploads/' . $data['gambar_barang']; ?>" 
                         alt="Gambar Barang" 
                         class="img-fluid rounded mb-2" 
                         style="max-height: 300px;">
                    <br>
                    <a href="<?php echo BASE_URL . 'uploads/' . $data['gambar_barang']; ?>" 
                       target="_blank" 
                       class="btn btn-sm btn-primary">
                        <i class="bi bi-zoom-in"></i> Lihat Full Size
                    </a>
                <?php else: ?>
                    <p class="text-muted">Tidak ada gambar</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Dokumen Pendukung -->
        <?php if(!empty($data['dokumen_pendukung'])): ?>
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="bi bi-file-earmark"></i> Dokumen Pendukung</h6>
            </div>
            <div class="card-body text-center">
                <i class="bi bi-file-earmark-text display-4 text-primary"></i>
                <p class="mt-2 mb-2 text-break"><?php echo htmlspecialchars($data['dokumen_pendukung']); ?></p>
                <a href="<?php echo BASE_URL . 'uploads/' . $data['dokumen_pendukung']; ?>" 
                   target="_blank" 
                   class="btn btn-sm btn-primary">
                    <i class="bi bi-download"></i> Download
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <?php if(in_array($_SESSION['user_role'], ['approver', 'admin']) && $data['status'] == 'diajukan'): ?>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning">
                <h6 class="mb-0"><i class="bi bi-gear"></i> Tindakan</h6>
            </div>
            <div class="card-body">
                <form action="<?php echo BASE_URL . 'pengajuan-barang/approve/' . $data['id']; ?>" method="POST" class="mb-2">
                    <button type="submit" class="btn btn-success w-100" onclick="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
                        <i class="bi bi-check-lg"></i> Setujui
                    </button>
                </form>

                <button type="button" class="btn btn-danger w-100 mb-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="bi bi-x-lg"></i> Tolak
                </button>

                <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#revisionModal">
                    <i class="bi bi-arrow-repeat"></i> Minta Revisi
                </button>
            </div>
        </div>
        <?php endif; ?>

        <!-- Catat Barang Masuk Button (Admin Only) -->
        <?php 
        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        $hasBarangMasuk = $pengajuanBarang->hasBarangMasuk($data['id']);
        
        if($_SESSION['user_role'] == 'admin' && $data['status'] == 'disetujui' && !$hasBarangMasuk): 
        ?>
        <div class="card shadow-sm border-0 mt-3">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-box-arrow-in-down"></i> Catat Barang Masuk</h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">
                    <i class="bi bi-info-circle"></i> Setelah barang diterima, catat sebagai barang masuk ke gudang.
                </p>
                <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#barangMasukModal">
                    <i class="bi bi-plus-circle"></i> Catat Barang Masuk
                </button>
            </div>
        </div>

        <!-- Barang Masuk Modal -->
        <div class="modal fade" id="barangMasukModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Catat Barang Masuk</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo BASE_URL . 'pengajuan-barang/create-barang-masuk/' . $data['id']; ?>" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <p><strong>Nama Barang:</strong> <?php echo htmlspecialchars($data['nama_barang']); ?></p>
                            <p><strong>Jumlah:</strong> <?php echo number_format($data['jumlah']); ?> Unit</p>
                            <hr>
                            <div class="mb-3">
                                <label for="tanggal_masuk" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Keterangan tambahan...">Barang masuk dari pengajuan #<?php echo $data['id']; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="bukti_file" class="form-label">Bukti Penerimaan (Opsional)</label>
                                <input class="form-control" type="file" id="bukti_file" name="bukti_file" accept="image/*,.pdf">
                                <small class="text-muted">Format: JPG, PNG, atau PDF (Max 5MB)</small>
                            </div>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Stok barang akan otomatis diperbarui setelah dicatat.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Catat Barang Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Info Barang Masuk (Jika sudah dicatat) -->
        <?php if($hasBarangMasuk): 
            $barangMasukQuery = "SELECT * FROM barang_masuk WHERE pengajuan_id = :pengajuan_id LIMIT 1";
            $barangMasukStmt = $db->prepare($barangMasukQuery);
            $barangMasukStmt->bindParam(":pengajuan_id", $data['id']);
            $barangMasukStmt->execute();
            $barangMasuk = $barangMasukStmt->fetch(PDO::FETCH_ASSOC);
        ?>
        <div class="card shadow-sm border-0 mt-3 border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-check-circle"></i> Barang Sudah Masuk</h6>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Tanggal Masuk:</strong> <?php echo date('d F Y', strtotime($barangMasuk['tanggal_masuk'])); ?></p>
                <p class="mb-0"><strong>Status:</strong> <span class="badge bg-success">Sudah Dicatat</span></p>
                <a href="<?php echo BASE_URL . 'barang-masuk/detail/' . $barangMasuk['id']; ?>" class="btn btn-sm btn-outline-success mt-2">
                    <i class="bi bi-eye"></i> Lihat Detail Barang Masuk
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Tolak Pengajuan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo BASE_URL . 'pengajuan-barang/reject/' . $data['id']; ?>" method="POST">
                        <div class="modal-body">
                            <p><strong>Nama Barang:</strong> <?php echo htmlspecialchars($data['nama_barang']); ?></p>
                            <p><strong>Pemohon:</strong> <?php echo htmlspecialchars($data['pemohon_name']); ?></p>
                            <hr>
                            <div class="mb-3">
                                <label for="rejection_reason" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required placeholder="Masukkan alasan penolakan..."></textarea>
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

        <!-- Revision Modal -->
        <div class="modal fade" id="revisionModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">Minta Revisi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo BASE_URL . 'pengajuan-barang/request-revision/' . $data['id']; ?>" method="POST">
                        <div class="modal-body">
                            <p><strong>Nama Barang:</strong> <?php echo htmlspecialchars($data['nama_barang']); ?></p>
                            <p><strong>Pemohon:</strong> <?php echo htmlspecialchars($data['pemohon_name']); ?></p>
                            <hr>
                            <div class="mb-3">
                                <label for="revision_note" class="form-label">Catatan Revisi <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="revision_note" name="revision_note" rows="3" required placeholder="Masukkan catatan revisi yang diperlukan..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning">Kirim Permintaan Revisi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="<?php echo BASE_URL; ?>pengajuan-barang" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>
