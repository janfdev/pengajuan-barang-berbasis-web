<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-arrow-left-circle" onclick="history.back()" style="cursor: pointer;"></i> Edit Pengajuan Barang</h1>
</div>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(!empty($data['revision_note'])): ?>
    <div class="alert alert-warning">
        <h6><i class="bi bi-arrow-repeat"></i> Catatan Revisi</h6>
        <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['revision_note'])); ?></p>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Form Pengajuan Barang</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>pengajuan-barang/update/<?php echo $data['id']; ?>" method="POST" enctype="multipart/form-data" id="pengajuanForm">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required>
                                <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php 
                                    $kategoriStmt->execute();
                                    while ($kat = $kategoriStmt->fetch(PDO::FETCH_ASSOC)): 
                                    ?>
                                        <option value="<?php echo htmlspecialchars($kat['kategori']); ?>" <?php echo ($data['kategori'] == $kat['kategori']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($kat['kategori']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                    <option value="Lainnya" <?php echo ($data['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                                <label for="kategori">Kategori Barang <span class="text-danger">*</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Jumlah" value="<?php echo $data['jumlah']; ?>" required min="1">
                                <label for="jumlah">Jumlah <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="tanggal_kebutuhan" name="tanggal_kebutuhan" value="<?php echo $data['tanggal_kebutuhan']; ?>" required>
                                <label for="tanggal_kebutuhan">Tanggal Kebutuhan <span class="text-danger">*</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="spesifikasi" class="form-label">Spesifikasi Barang <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="spesifikasi" name="spesifikasi" rows="3" required><?php echo htmlspecialchars($data['spesifikasi']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="alasan_pengajuan" class="form-label">Alasan Pengajuan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="alasan_pengajuan" name="alasan_pengajuan" rows="3" required><?php echo htmlspecialchars($data['alasan_pengajuan']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="gambar_barang" class="form-label">Upload Gambar Barang Baru (Opsional)</label>
                        <?php if(!empty($data['gambar_barang'])): ?>
                            <div class="mb-2">
                                <p class="text-muted">Gambar saat ini:</p>
                                <img src="<?php echo BASE_URL . 'uploads/' . $data['gambar_barang']; ?>" alt="Current" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        <?php endif; ?>
                        <input class="form-control" type="file" id="gambar_barang" name="gambar_barang" accept="image/jpeg,image/jpg,image/png,image/webp">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar. Format: JPG, PNG, atau WEBP (Max 2MB)</small>
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 300px; max-height: 300px;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="dokumen_pendukung" class="form-label">Upload Dokumen Pendukung Baru (Opsional)</label>
                        <?php if(!empty($data['dokumen_pendukung'])): ?>
                            <div class="alert alert-info mb-2">
                                <i class="bi bi-info-circle"></i> Dokumen saat ini: <strong><?php echo htmlspecialchars($data['dokumen_pendukung']); ?></strong>
                            </div>
                        <?php endif; ?>
                        <input class="form-control" type="file" id="dokumen_pendukung" name="dokumen_pendukung" accept=".pdf,.doc,.docx">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah dokumen</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update Pengajuan
                        </button>
                        <a href="<?php echo BASE_URL; ?>pengajuan-barang/detail/<?php echo $data['id']; ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Image preview functionality
document.getElementById('gambar_barang').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak valid! Gunakan JPG, PNG, atau WEBP');
            e.target.value = '';
            return;
        }
        
        if (file.size > 2097152) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            e.target.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').style.display = 'none';
    }
});
</script>
