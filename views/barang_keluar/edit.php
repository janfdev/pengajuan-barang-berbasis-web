<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-arrow-left-circle" onclick="history.back()" style="cursor: pointer;"></i> Edit Barang Keluar</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>barang-keluar/update/<?php echo $data['id']; ?>" method="POST" enctype="multipart/form-data">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required>
                                <label for="nama_barang">Nama Barang</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="" disabled>Pilih Kategori</option>
                                    <option value="Elektronik" <?php echo $data['kategori'] == 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
                                    <option value="Furniture" <?php echo $data['kategori'] == 'Furniture' ? 'selected' : ''; ?>>Furniture</option>
                                    <option value="ATK" <?php echo $data['kategori'] == 'ATK' ? 'selected' : ''; ?>>ATK</option>
                                    <option value="Lainnya" <?php echo $data['kategori'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                                <label for="kategori">Kategori</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Jumlah" value="<?php echo $data['jumlah']; ?>" required min="1">
                                <label for="jumlah">Jumlah</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar" value="<?php echo $data['tanggal_keluar']; ?>" required>
                                <label for="tanggal_keluar">Tanggal Keluar</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bukti_file" class="form-label">Upload Bukti / Foto Baru (PDF/JPG/PNG) - Opsional</label>
                        <?php if(!empty($data['bukti_file'])): ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> File saat ini: <strong><?php echo htmlspecialchars($data['bukti_file']); ?></strong>
                            </div>
                        <?php endif; ?>
                        <input class="form-control" type="file" id="bukti_file" name="bukti_file">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah file</small>
                    </div>

                    <div class="form-floating mb-3">
                        <textarea class="form-control" placeholder="Keterangan..." id="keterangan" name="keterangan" style="height: 100px"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>
                        <label for="keterangan">Keterangan (Opsional)</label>
                    </div>

                    <button type="submit" class="btn btn-danger"><i class="bi bi-save"></i> Update Data</button>
                    <a href="<?php echo BASE_URL; ?>barang-keluar" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
