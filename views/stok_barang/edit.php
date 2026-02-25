<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-arrow-left-circle" onclick="history.back()" style="cursor: pointer;"></i> Edit Stok Barang</h1>
</div>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Form Edit Stok Barang</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>stok-barang/update/<?php echo $data['id']; ?>" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required>
                                <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="Elektronik" <?php echo ($data['kategori'] == 'Elektronik') ? 'selected' : ''; ?>>Elektronik</option>
                                    <option value="Furniture" <?php echo ($data['kategori'] == 'Furniture') ? 'selected' : ''; ?>>Furniture</option>
                                    <option value="ATK" <?php echo ($data['kategori'] == 'ATK') ? 'selected' : ''; ?>>ATK</option>
                                    <option value="Lainnya" <?php echo ($data['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                                <label for="kategori">Kategori <span class="text-danger">*</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="spesifikasi" class="form-label">Spesifikasi</label>
                        <textarea class="form-control" id="spesifikasi" name="spesifikasi" rows="3"><?php echo htmlspecialchars($data['spesifikasi'] ?? ''); ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="stok" name="stok" value="<?php echo $data['stok']; ?>" required min="0">
                                <label for="stok">Stok Saat Ini <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="stok_minimum" name="stok_minimum" value="<?php echo $data['stok_minimum']; ?>" required min="0">
                                <label for="stok_minimum">Stok Minimum <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="satuan" name="satuan" value="<?php echo htmlspecialchars($data['satuan']); ?>" required>
                                <label for="satuan">Satuan <span class="text-danger">*</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update Stok Barang
                        </button>
                        <a href="<?php echo BASE_URL; ?>stok-barang" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
