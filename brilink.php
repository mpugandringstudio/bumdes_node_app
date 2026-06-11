<?php
include 'config.php';

// Handle Transaction Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_tx') {
    $type = $_POST['type'];
    $amount = floatval($_POST['amount']);
    $fee = floatval($_POST['admin_fee']);
    $total = $amount + $fee;

    $stmt = $pdo->prepare("INSERT INTO brilink_transactions (id, type, amount, admin_fee, total, status) VALUES (UUID(), ?, ?, ?, ?, 'Success')");
    $stmt->execute([$type, $amount, $fee, $total]);

    header("Location: brilink.php?status=success");
    exit;
}

include 'header.php';

// Fetch Data
$txs = $pdo->query("SELECT * FROM brilink_transactions ORDER BY timestamp DESC LIMIT 20")->fetchAll();
$summary = $pdo->query("SELECT * FROM brilink_summary LIMIT 1")->fetch();
?>

<div class="container-fluid p-0">
    <div class="d-flex align-items-center mb-5">
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3">
            <span class="bg-primary d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> 
            BRILink BUMDes
        </h2>
    </div>

    <!-- Balance Summary -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card card-bumdes p-5 border-0 shadow-lg position-relative overflow-hidden group">
                <div class="position-absolute top-0 end-0 p-5 text-indigo-subtle opacity-25">
                    <i data-lucide="wallet" style="width: 120px; height: 120px;"></i>
                </div>
                <div class="position-relative">
                    <p class="text-uppercase fw-black text-muted small tracking-widest mb-2" style="font-size: 10px;">Saldo Kas (Cash)</p>
                    <h3 class="display-4 fw-black text-dark tracking-tight mb-4">Rp <?php echo number_format($summary['cash_balance'] ?? 0, 0, ',', '.'); ?></h3>
                    <div class="d-flex gap-2">
                        <span class="badge bg-success-subtle text-success badge-bumdes border border-success">READY TO DISBURSE</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-bumdes p-5 border-0 bg-primary shadow-lg position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-5 text-white opacity-10">
                    <i data-lucide="building" style="width: 120px; height: 120px;"></i>
                </div>
                <div class="position-relative text-white">
                    <p class="text-uppercase fw-black opacity-75 small tracking-widest mb-2" style="font-size: 10px;">Saldo Bank (Digital)</p>
                    <h3 class="display-4 fw-black tracking-tight mb-4 text-white">Rp <?php echo number_format($summary['bank_balance'] ?? 0, 0, ',', '.'); ?></h3>
                    <div class="d-flex gap-2">
                        <button class="btn btn-light btn-sm fw-black px-4 py-2 rounded-3 text-primary text-uppercase small tracking-widest" style="font-size: 9px;">TARIK TUNAI</button>
                        <button class="btn btn-outline-light btn-sm fw-black px-4 py-2 rounded-3 text-uppercase small tracking-widest" style="font-size: 9px;">REKONSILIASI</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- New Transaction -->
        <div class="col-lg-4">
            <div class="card card-bumdes overflow-hidden">
                <div class="card-header bg-dark text-white p-4">
                    <h3 class="h6 fw-black d-flex align-items-center gap-2 text-uppercase mb-0 tracking-widest">
                        <i data-lucide="plus-circle" style="width: 18px; height: 18px;" class="text-primary"></i> Transaksi Baru
                    </h3>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="brilink.php" method="POST">
                        <input type="hidden" name="action" value="add_tx">
                        <div class="mb-4">
                            <label class="form-label fw-black text-muted text-uppercase small tracking-widest mb-2">Tipe Layanan</label>
                            <select name="type" class="form-select border-light bg-light rounded-3 py-2 fw-semibold">
                                <option value="Tarik Tunai">Tarik Tunai</option>
                                <option value="Transfer">Transfer</option>
                                <option value="Pembayaran Tagihan">Pembayaran Tagihan</option>
                                <option value="Token Listrik">Token Listrik</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-black text-muted text-uppercase small tracking-widest mb-2">Nominal</label>
                            <input type="number" name="amount" required placeholder="0" class="form-control border-light bg-light rounded-3 py-2 fw-black h4 text-indigo">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-black text-muted text-uppercase small tracking-widest mb-2">Admin Fee</label>
                            <input type="number" name="admin_fee" placeholder="0" class="form-control border-light bg-light rounded-3 py-2 fw-black text-primary">
                        </div>
                        <button type="submit" class="btn btn-indigo w-100 py-3 shadow">RECORD TRANSACTION</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- History -->
        <div class="col-lg-8">
            <div class="card card-bumdes overflow-hidden">
                <div class="card-header bg-light p-3 border-bottom d-flex align-items-center">
                    <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest gap-2 d-flex align-items-center">
                        <i data-lucide="history" style="width: 18px; height: 18px;"></i> Transaksi Terkini
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Waktu</th>
                                    <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Layanan</th>
                                    <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Nominal</th>
                                    <th class="text-end pe-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($txs as $rx): ?>
                                <tr class="border-top border-light">
                                    <td class="ps-4 py-3 text-muted fw-bold small"><?php echo date('H:i', strtotime($rx['timestamp'])); ?></td>
                                    <td class="py-3 fw-black text-dark text-sm"><?php echo $rx['type']; ?></td>
                                    <td class="py-3 fw-black tracking-tight text-dark">Rp <?php echo number_format($rx['amount'], 0, ',', '.'); ?></td>
                                    <td class="text-end pe-4 py-3">
                                        <span class="badge bg-primary-subtle text-primary border border-primary px-3 rounded-pill fw-black small">Rp <?php echo number_format($rx['admin_fee'], 0, ',', '.'); ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
