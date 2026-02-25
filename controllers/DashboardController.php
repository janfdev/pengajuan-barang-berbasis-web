<?php
class DashboardController {
    public function index() {
        $database = new Database();
        $db = $database->getConnection();

        $pengajuanBarang = new PengajuanBarang($db);
        $stokBarang = new StokBarang($db);
        $notifikasi = new Notifikasi($db);

        // Get pengajuan statistics
        $totalPengajuan = $pengajuanBarang->countByStatus('diajukan') + 
                         $pengajuanBarang->countByStatus('disetujui') + 
                         $pengajuanBarang->countByStatus('ditolak') + 
                         $pengajuanBarang->countByStatus('revisi');
        
        $pengajuanPending = $pengajuanBarang->countByStatus('diajukan');
        $pengajuanDisetujui = $pengajuanBarang->countByStatus('disetujui');
        $pengajuanDitolak = $pengajuanBarang->countByStatus('ditolak');
        $pengajuanRevisi = $pengajuanBarang->countByStatus('revisi');

        // Get stats by kategori
        $statsByKategori = $pengajuanBarang->getStatsByKategori();
        $kategoriLabels = [];
        $kategoriData = [];
        while ($row = $statsByKategori->fetch(PDO::FETCH_ASSOC)) {
            $kategoriLabels[] = $row['kategori'];
            $kategoriData[] = $row['total'];
        }

        // Get monthly stats
        $monthlyStats = $pengajuanBarang->getMonthlyStats(6);
        $monthLabels = [];
        $monthData = [];
        foreach ($monthlyStats as $stat) {
            $monthLabels[] = $stat['month'];
            $monthData[] = $stat['total'];
        }

        // Get low stock warnings (for admin)
        $lowStock = [];
        if ($_SESSION['user_role'] == 'admin') {
            $lowStockStmt = $stokBarang->getLowStock();
            while ($row = $lowStockStmt->fetch(PDO::FETCH_ASSOC)) {
                $lowStock[] = $row;
            }
        }

        // Get unread notifications count
        $unreadNotifications = $notifikasi->getUnreadCount($_SESSION['user_id']);

        // Role-based stats
        $roleStats = [];
        if ($_SESSION['user_role'] == 'pemohon') {
            // Get pemohon's own pengajuan stats
            $query = "SELECT status, COUNT(*) as total FROM pengajuan_barang WHERE user_id = :user_id GROUP BY status";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $_SESSION['user_id']);
            $stmt->execute();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $roleStats[$row['status']] = $row['total'];
            }
        } elseif ($_SESSION['user_role'] == 'approver') {
            // Get pending pengajuan for approver
            $roleStats['pending'] = $pengajuanPending;
        }

        // Prepare chart data
        $chartData = [
            'kategori' => [
                'labels' => $kategoriLabels,
                'data' => $kategoriData
            ],
            'monthly' => [
                'labels' => $monthLabels,
                'data' => $monthData
            ]
        ];

        // Pass all variables to view
        $viewData = [
            'totalPengajuan' => $totalPengajuan,
            'pengajuanPending' => $pengajuanPending,
            'pengajuanDisetujui' => $pengajuanDisetujui,
            'pengajuanDitolak' => $pengajuanDitolak,
            'pengajuanRevisi' => $pengajuanRevisi,
            'chartData' => $chartData,
            'lowStock' => $lowStock,
            'unreadNotifications' => $unreadNotifications,
            'roleStats' => $roleStats
        ];

        // Extract variables for view
        extract($viewData);

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/dashboard/index.php';
        require_once 'views/layouts/footer.php';
    }
}
?>
