<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-people"></i> Manajemen User</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?php echo BASE_URL; ?>users/create" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah User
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
        <form method="GET" action="<?php echo BASE_URL; ?>users" class="row g-3">
            <div class="col-md-10">
                <input type="text" class="form-control" name="search" placeholder="Cari nama, username, atau email..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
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
                <th>Username</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Divisi</th>
                <th>Role</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $hasRows = false;
            $users = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $users[] = $row;
            }
            foreach ($users as $row): 
                $hasRows = true;
                $roleBadge = [
                    'admin' => 'bg-danger',
                    'approver' => 'bg-warning text-dark',
                    'pemohon' => 'bg-primary'
                ];
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td class="fw-bold"><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($row['divisi'] ?? '-'); ?></td>
                <td>
                    <span class="badge <?php echo $roleBadge[$row['role']] ?? 'bg-secondary'; ?>">
                        <?php echo ucfirst($row['role']); ?>
                    </span>
                </td>
                <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="<?php echo BASE_URL . 'users/edit/' . $row['id']; ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <?php if($row['id'] != $_SESSION['user_id']): ?>
                        <a href="<?php echo BASE_URL . 'users/delete/' . $row['id']; ?>" 
                           class="btn btn-sm btn-danger" 
                           title="Hapus"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if(!$hasRows): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox display-1"></i>
            <p class="mt-3">Belum ada data user.</p>
            <a href="<?php echo BASE_URL; ?>users/create" class="btn btn-primary mt-2">
                <i class="bi bi-plus-circle"></i> Tambah User Pertama
            </a>
        </div>
    <?php endif; ?>
</div>
