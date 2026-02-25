<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-boxes"></i> Manajemen Stok Barang</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?php echo BASE_URL; ?>stok-barang/create" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Stok Barang
        </a>
    </div>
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

<!-- Search -->
<div class="card mb-3 shadow-sm border-0">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>stok-barang" class="row g-3">
            <div class="col-md-10">
                <input type="text" class="form-control" name="search" placeholder="Cari nama barang atau kategori..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive bg-white shadow-sm p-4 rounded">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Spesifikasi</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
                <th>Satuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $hasRows = false;
            $stokBarang = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $stokBarang[] = $row;
            }
            foreach ($stokBarang as $row): 
                $hasRows = true;
                $isLowStock = $row['stok'] <= $row['stok_minimum'];
            ?>
            <tr class="<?php echo $isLowStock ? 'table-warning' : ''; ?>">
                <td><?php echo $no++; ?></td>
                <td class="fw-bold"><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kategori']); ?></span></td>
                <td><?php echo htmlspecialchars($row['spesifikasi'] ?? '-'); ?></td>
                <td>
                    <span class="fw-bold <?php echo $isLowStock ? 'text-danger' : 'text-success'; ?>">
                        <?php echo number_format($row['stok']); ?>
                    </span>
                </td>
                <td><?php echo number_format($row['stok_minimum']); ?></td>
                <td><?php echo htmlspecialchars($row['satuan']); ?></td>
                <td>
                    <?php if($isLowStock): ?>
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-exclamation-triangle"></i> Stok Menipis
                        </span>
                    <?php else: ?>
                        <span class="badge bg-success">Aman</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="<?php echo BASE_URL . 'stok-barang/edit/' . $row['id']; ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="<?php echo BASE_URL . 'stok-barang/delete/' . $row['id']; ?>" 
                           class="btn btn-sm btn-danger" 
                           title="Hapus"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus stok barang ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if(!$hasRows): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox display-1"></i>
            <p class="mt-3">Belum ada data stok barang.</p>
            <a href="<?php echo BASE_URL; ?>stok-barang/create" class="btn btn-primary mt-2">
                <i class="bi bi-plus-circle"></i> Tambah Stok Barang Pertama
            </a>
        </div>
    <?php endif; ?>
</div>
