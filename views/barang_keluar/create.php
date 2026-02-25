<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-arrow-left-circle" onclick="history.back()" style="cursor: pointer;"></i> Input Barang Keluar</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>barang-keluar/store" method="POST" enctype="multipart/form-data">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="stok_selector" name="stok_selector" required onchange="updateKategori(this)">
                                    <option value="" selected disabled>Pilih Barang</option>
                                    <?php while ($barang = $stokList->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $barang['id']; ?>" 
                                                data-nama="<?php echo htmlspecialchars($barang['nama_barang']); ?>"
                                                data-kategori="<?php echo htmlspecialchars($barang['kategori']); ?>"
                                                data-stok="<?php echo $barang['stok']; ?>">
                                            <?php echo htmlspecialchars($barang['nama_barang']); ?> (Stok: <?php echo number_format($barang['stok']); ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <label for="stok_selector">Nama Barang <span class="text-danger">*</span></label>
                            </div>
                            <input type="hidden" name="stok_barang_id" id="stok_barang_id">
                            <input type="hidden" name="nama_barang" id="nama_barang_hidden">
                            <small class="text-muted">Pilih dari stok yang tersedia</small>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="kategori" name="kategori" placeholder="Kategori" readonly required>
                                <label for="kategori">Kategori</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Jumlah" required min="1">
                                <label for="jumlah">Jumlah</label>
                            </div>
                            <small class="text-muted" id="stokInfo"></small>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar" required>
                                <label for="tanggal_keluar">Tanggal Keluar</label>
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

                    <button type="submit" class="btn btn-danger"><i class="bi bi-save"></i> Simpan Pengajuan</button>
                    <a href="<?php echo BASE_URL; ?>barang-keluar" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateKategori(select) {
    const selectedOption = select.options[select.selectedIndex];
    const id = selectedOption.value;
    const nama = selectedOption.getAttribute('data-nama');
    const kategori = selectedOption.getAttribute('data-kategori');
    const stok = selectedOption.getAttribute('data-stok');
    
    document.getElementById('stok_barang_id').value = id;
    document.getElementById('nama_barang_hidden').value = nama;
    document.getElementById('kategori').value = kategori || '';
    
    const jumlahInput = document.getElementById('jumlah');
    if (stok) {
        jumlahInput.max = stok;
        document.getElementById('stokInfo').innerHTML = '<i class="bi bi-info-circle"></i> Stok tersedia: <strong>' + stok + '</strong>';
    }
}
</script>
