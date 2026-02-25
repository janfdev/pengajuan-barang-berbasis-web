<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-arrow-left-circle" onclick="history.back()" style="cursor: pointer;"></i> Form Pengajuan Barang</h1>
</div>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-file-earmark-plus"></i> Form Pengajuan Barang Baru</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>pengajuan-barang/store" method="POST" enctype="multipart/form-data" id="pengajuanForm">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="stok_id" name="stok_id" required onchange="updateItemDetails()">
                                    <option value="" selected disabled>Pilih Barang...</option>
                                    <?php foreach ($stokItems as $item): ?>
                                        <option value="<?php echo $item['id']; ?>" 
                                                data-nama="<?php echo htmlspecialchars($item['nama_barang']); ?>"
                                                data-kategori="<?php echo htmlspecialchars($item['kategori']); ?>"
                                                data-spec="<?php echo htmlspecialchars($item['spesifikasi']); ?>"
                                                data-stok="<?php echo $item['stok']; ?>"
                                                data-satuan="<?php echo $item['satuan']; ?>">
                                            <?php echo htmlspecialchars($item['nama_barang']); ?> (Stok: <?php echo $item['stok']; ?> <?php echo $item['satuan']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="stok_id">Pilih Barang <span class="text-danger">*</span></label>
                                <input type="hidden" name="nama_barang" id="nama_barang">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="kategori" name="kategori" placeholder="Kategori" readonly required>
                                <label for="kategori">Kategori Barang</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Jumlah" required min="1">
                                <label for="jumlah">Jumlah <span class="text-danger">*</span></label>
                            </div>
                            <small class="text-muted fw-bold" id="stokInfo"></small>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="tanggal_kebutuhan" name="tanggal_kebutuhan" required>
                                <label for="tanggal_kebutuhan">Tanggal Kebutuhan <span class="text-danger">*</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="spesifikasi" class="form-label">Spesifikasi Barang</label>
                        <textarea class="form-control" id="spesifikasi" name="spesifikasi" rows="3" readonly placeholder="Spesifikasi akan otomatis terisi..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="alasan_pengajuan" class="form-label">Alasan Pengajuan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="alasan_pengajuan" name="alasan_pengajuan" rows="3" required placeholder="Jelaskan alasan mengapa barang ini diperlukan"></textarea>
                        <small class="text-muted">Jelaskan alasan dan tujuan pengajuan barang ini</small>
                    </div>

                    <div class="mb-3">
                        <label for="gambar_barang" class="form-label">Upload Gambar Barang <span class="text-danger">*Wajib</span></label>
                        <input class="form-control" type="file" id="gambar_barang" name="gambar_barang" accept="image/jpeg,image/jpg,image/png,image/webp" required>
                        <small class="text-muted">Format: JPG, PNG, atau WEBP (Max 2MB)</small>
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 300px; max-height: 300px;">
                            <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearImagePreview()">
                                <i class="bi bi-x-circle"></i> Hapus Preview
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="dokumen_pendukung" class="form-label">Upload Dokumen Pendukung <span class="text-muted">(Opsional)</span></label>
                        <input class="form-control" type="file" id="dokumen_pendukung" name="dokumen_pendukung" accept=".pdf,.doc,.docx">
                        <small class="text-muted">Format: PDF, DOC, atau DOCX (Max 5MB)</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bi bi-save"></i> Ajukan Pengajuan
                        </button>
                        <a href="<?php echo BASE_URL; ?>pengajuan-barang" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateItemDetails() {
    const select = document.getElementById('stok_id');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        document.getElementById('nama_barang').value = option.getAttribute('data-nama');
        document.getElementById('kategori').value = option.getAttribute('data-kategori');
        document.getElementById('spesifikasi').value = option.getAttribute('data-spec');
        
        // Show stock info
        const stok = option.getAttribute('data-stok');
        const satuan = option.getAttribute('data-satuan');
        const stokInfo = document.getElementById('stokInfo');
        
        if (stok) {
            stokInfo.innerHTML = '<i class="bi bi-info-circle"></i> Stok Tersedia: <span class="text-primary">' + stok + ' ' + satuan + '</span>';
            // Optional: Limit max input to stock?
            // document.getElementById('jumlah').max = stok; 
        } else {
            stokInfo.innerHTML = '';
        }
    }
}

// Image preview functionality
document.getElementById('gambar_barang').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak valid! Gunakan JPG, PNG, atau WEBP');
            e.target.value = '';
            return;
        }
        
        // Validate file size (2MB)
        if (file.size > 2097152) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            e.target.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
            document.getElementById('submitBtn').disabled = false;
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('submitBtn').disabled = true;
    }
});

function clearImagePreview() {
    document.getElementById('gambar_barang').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('submitBtn').disabled = true;
}

// Disable submit button initially if no image
document.getElementById('submitBtn').disabled = true;

// Form validation
document.getElementById('pengajuanForm').addEventListener('submit', function(e) {
    const gambarBarang = document.getElementById('gambar_barang').files[0];
    if (!gambarBarang) {
        e.preventDefault();
        alert('Gambar barang wajib diupload!');
        return false;
    }
});
</script>
