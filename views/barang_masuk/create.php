<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-arrow-left-circle" onclick="history.back()" style="cursor: pointer;"></i> Input Barang Masuk</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>barang-masuk/store" method="POST" enctype="multipart/form-data">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="stok_id" name="stok_id" required onchange="updateItemDetails()">
                                    <option value="" selected disabled>Pilih Barang...</option>
                                    <?php foreach ($stokItems as $item): ?>
                                        <option value="<?php echo $item['id']; ?>" 
                                                data-nama="<?php echo htmlspecialchars($item['nama_barang']); ?>"
                                                data-kategori="<?php echo htmlspecialchars($item['kategori']); ?>">
                                            <?php echo htmlspecialchars($item['nama_barang']); ?> (Stok: <?php echo $item['stok']; ?> <?php echo $item['satuan']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="new">+ Tambah Barang Baru</option>
                                </select>
                                <label for="stok_id">Pilih Barang <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" readonly required>
                                <label for="nama_barang">Nama Barang</label>
                                <small class="text-muted" id="new_item_hint" style="display:none;">Masukkan nama barang baru</small>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="kategori" name="kategori" required disabled>
                                    <option value="" selected disabled>Pilih Kategori</option>
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="Furniture">Furniture</option>
                                    <option value="ATK">ATK</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                <label for="kategori">Kategori</label>
                                <input type="hidden" name="kategori_hidden" id="kategori_hidden">
                            </div>
                        </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Jumlah" required min="1">
                                <label for="jumlah">Jumlah</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" required>
                                <label for="tanggal_masuk">Tanggal Masuk</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bukti_file" class="form-label">Upload Bukti / Foto <span class="text-danger">*Wajib</span></label>
                        <input class="form-control" type="file" id="bukti_file" name="bukti_file" required>
                        <small class="text-muted">Format: JPG, PNG, atau PDF (Max 5MB)</small>
                    </div>

                    <div class="form-floating mb-3">
                        <textarea class="form-control" placeholder="Keterangan..." id="keterangan" name="keterangan" style="height: 100px"></textarea>
                        <label for="keterangan">Keterangan (Opsional)</label>
                    </div>

                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Data</button>
                    <a href="<?php echo BASE_URL; ?>barang-masuk" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateItemDetails() {
    const select = document.getElementById('stok_id');
    const option = select.options[select.selectedIndex];
    const namaInput = document.getElementById('nama_barang');
    const kategoriSelect = document.getElementById('kategori');
    const kategoriHidden = document.getElementById('kategori_hidden');
    
    if (option.value === 'new') {
        // Mode Barang Baru
        namaInput.readOnly = false;
        namaInput.value = '';
        namaInput.focus();
        
        kategoriSelect.disabled = false;
        kategoriSelect.value = '';
        kategoriHidden.value = ''; // Clear hidden if manual select is active (we'll rely on select name attribute if enabled?)
        // Actually, if disabled, value isn't sent. So we need to handle this.
        
        document.getElementById('new_item_hint').style.display = 'block';
    } else if (option.value) {
        // Mode Barang Existing
        namaInput.readOnly = true;
        namaInput.value = option.getAttribute('data-nama');
        
        kategoriSelect.value = option.getAttribute('data-kategori');
        kategoriSelect.disabled = true;
        
        kategoriHidden.value = option.getAttribute('data-kategori'); // Set hidden value
        
        document.getElementById('new_item_hint').style.display = 'none';
    }
}

// Ensure form sends correct values
document.querySelector('form').addEventListener('submit', function(e) {
    const stokId = document.getElementById('stok_id').value;
    if (stokId !== 'new') {
        // Enable disabled fields just before submit to ensure they are sent (or rely on hidden fields)
        // Better: use hidden input for disabled select.
        // We added hidden input 'kategori_hidden'
        
        // Remove 'disabled' attribute from select isn't enough if we want 'kategori' name to be sent from SELECT or HIDDEN?
        // Let's rely on hidden input creation logic:
        // If existing item: select is disabled. params: stok_id, nama_barang (readonly), kategori_hidden (as kategori?) -> backend needs 'kategori'
        // If new item: select is enabled. params: stok_id='new', nama_barang, kategori.
        
        // To simplify: Backend expects 'kategori'. 
        // If new item, 'kategori' select is used.
        // If existing item, 'kategori' select is disabled, so we need a hidden input with name='kategori' IF we remove name from select?
        // Easier: Just enable the select before submit.
        document.getElementById('kategori').disabled = false;
    }
});
</script>
