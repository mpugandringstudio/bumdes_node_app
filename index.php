<?php
include 'config.php';
include 'header.php';

// Fetch quick stats (simple placeholders or counts)
$armadaCount = $pdo->query("SELECT COUNT(*) FROM armada")->fetchColumn();
$lowStockCount = $pdo->query("SELECT COUNT(*) FROM warehouse_stock WHERE current_stock < min_stock")->fetchColumn();
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-black text-dark tracking-tight h3">Executive Dashboard</h2>
            <p class="text-secondary fw-semibold">Monitoring operasional unit usaha BUMDes secara real-time.</p>
        </div>
        <div class="text-end">
            <p class="text-uppercase fw-black text-muted mb-0" style="font-size: 10px; letter-spacing: 0.1em;">Hari Ini</p>
            <p class="h5 fw-black text-dark tracking-tight"><?php echo date('d M Y'); ?></p>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card card-bumdes p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="p-2 bg-light text-primary rounded-3">
                        <i data-lucide="truck" style="width: 24px; height: 24px;"></i>
                    </div>
                    <span class="badge bg-success badge-bumdes">+12%</span>
                </div>
                <p class="h3 fw-black text-dark mb-1"><?php echo $armadaCount; ?> Unit</p>
                <p class="text-uppercase fw-bold text-muted small mb-0" style="letter-spacing: 0.1em;">Total Armada</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-bumdes p-4 h-100 border-danger border-opacity-25">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="p-2 bg-danger-subtle text-danger rounded-3">
                        <i data-lucide="alert-triangle" style="width: 24px; height: 24px;"></i>
                    </div>
                    <span class="badge bg-danger badge-bumdes">Urgent</span>
                </div>
                <p class="h3 fw-black text-dark mb-1"><?php echo $lowStockCount; ?> Item</p>
                <p class="text-uppercase fw-bold text-muted small mb-0" style="letter-spacing: 0.1em;">Stok Menipis</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-bumdes p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="p-2 bg-success-subtle text-success rounded-3">
                        <i data-lucide="banknote" style="width: 24px; height: 24px;"></i>
                    </div>
                    <span class="badge bg-primary badge-bumdes">Live</span>
                </div>
                <p class="h3 fw-black text-dark mb-1">Rp 12,8M</p>
                <p class="text-uppercase fw-bold text-muted small mb-0" style="letter-spacing: 0.1em;">Omzet BRILink</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-bumdes p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="p-2 bg-warning-subtle text-warning rounded-3">
                        <i data-lucide="package" style="width: 24px; height: 24px;"></i>
                    </div>
                    <span class="badge bg-light text-muted badge-bumdes">May</span>
                </div>
                <p class="h3 fw-black text-dark mb-1">450 Ton</p>
                <p class="text-uppercase fw-bold text-muted small mb-0" style="letter-spacing: 0.1em;">Volume Sawit</p>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-bumdes overflow-hidden">
                <div class="card-header bg-light border-bottom-0 py-3 d-flex justify-content-between align-items-center">
                    <h3 class="h6 fw-black text-uppercase text-muted mb-0" style="letter-spacing: 0.1em;">Aktivitas Terbaru</h3>
                    <a href="#" class="text-decoration-none fw-black text-primary small">LIHAT SEMUA</a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex gap-3 py-3 border-0">
                            <div class="bg-light rounded-circle p-2 d-flex align-items-center justify-content-center text-secondary" style="width: 40px; height: 40px;">
                                <i data-lucide="file-text" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-black text-dark small">Surat Jalan Terbit #1029</p>
                                <p class="mb-0 text-muted small">10 menit yang lalu · Driver: Ahmad</p>
                            </div>
                        </li>
                        <li class="list-group-item d-flex gap-3 py-3 border-0 border-top border-light">
                            <div class="bg-light rounded-circle p-2 d-flex align-items-center justify-content-center text-secondary" style="width: 40px; height: 40px;">
                                <i data-lucide="shopping-cart" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-black text-dark small">Penjualan Beras 50Kg</p>
                                <p class="mb-0 text-muted small">1 jam yang lalu · Kasir: Siti</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
