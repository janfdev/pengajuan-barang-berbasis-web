<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-arrow-left-circle" onclick="history.back()" style="cursor: pointer;"></i> Detail Barang Keluar</h1>
</div>

<div class="card shadow-sm border-0">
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
                        <th class="text-secondary">Tanggal Keluar</th>
                        <td><?php echo date('d F Y', strtotime($data['tanggal_keluar'])); ?></td>
                    </tr>
                    <tr>
                        <th class="text-secondary">Diinput Oleh</th>
                        <td><?php echo htmlspecialchars($data['uploader_name']); ?></td>
                    </tr>
                    <tr>
                        <th class="text-secondary">Waktu Input</th>
                        <td><?php echo $data['created_at']; ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6 border-start">
                <h5 class="mb-3 text-secondary">Keterangan</h5>
                <p class="bg-light p-3 rounded text-muted">
                    <?php echo nl2br(htmlspecialchars($data['keterangan'] ?: 'Tidak ada keterangan.')); ?>
                </p>

                <h5 class="mb-3 mt-4 text-secondary">Bukti Dokumen</h5>
                <?php if(!empty($data['bukti_file'])): ?>
                    <div class="card p-2 border-dashed bg-light text-center">
                        <i class="bi bi-file-earmark-text display-4 text-primary"></i>
                        <p class="mt-2 mb-2 text-break"><?php echo htmlspecialchars($data['bukti_file']); ?></p>
                        <a href="<?php echo BASE_URL . 'uploads/' . $data['bukti_file']; ?>" target="_blank" class="btn btn-primary btn-sm">
                            <i class="bi bi-download"></i> Download / Lihat File
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary">
                        <i class="bi bi-info-circle"></i> Tidak ada bukti file yang diupload.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-top text-end">
        <a href="<?php echo BASE_URL; ?>barang-keluar" class="btn btn-secondary">Kembali</a>
    </div>
</div>
