<?php
include 'config.php';

// Handle Record Mutation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_log') {
    $product_type = $_POST['product_type'];
    $type = $_POST['type']; // IN or OUT
    $quantity = floatval($_POST['quantity']);

    // Insert Log
    $stmt = $pdo->prepare("INSERT INTO inventory_logs (id, product_type, type, quantity) VALUES (UUID(), ?, ?, ?)");
    $stmt->execute([$product_type, $type, $quantity]);

    // Update current stock
    $modifier = ($type === 'IN') ? $quantity : -$quantity;
    $stmtUpdate = $pdo->prepare("UPDATE warehouse_stock SET current_stock = current_stock + ? WHERE product_type = ?");
    $stmtUpdate->execute([$modifier, $product_type]);

    header("Location: warehouse.php?status=success");
    exit;
}

include 'header.php';

// Fetch Stocks
$stocks = $pdo->query("SELECT * FROM warehouse_stock")->fetchAll();

// Fetch Recent Logs
$logs = $pdo->query("SELECT * FROM inventory_logs ORDER BY timestamp DESC LIMIT 10")->fetchAll();

?>

<div class="container-fluid p-0">
    <div class="d-flex align-items-center mb-5">
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3">
            <span class="bg-primary d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> 
            Inventaris Gudang
        </h2>
    </div>

    <!-- Stock Cards -->
    <div class="row g-4 mb-5">
        <?php foreach ($stocks as $stock): ?>
            <div class="col-md-6">
                <div class="card card-bumdes h-100 overflow-hidden <?php echo $stock['current_stock'] < $stock['min_stock'] ? 'border-danger border-2' : ''; ?>">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center <?php echo $stock['current_stock'] < $stock['min_stock'] ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary'; ?> py-3 px-4">
                        <div>
                            <h3 class="h6 fw-black text-uppercase mb-1 tracking-tight"><?php echo $stock['product_type']; ?></h3>
                            <p class="mb-0 text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.1em;">
                                LIMIT AMAN: <?php echo $stock['min_stock']; ?> <?php echo $stock['product_type'] === 'Beras' ? 'Kg' : 'Ton'; ?>
                            </p>
                        </div>
                        <div class="p-2 bg-white rounded-3 shadow-sm">
                            <i data-lucide="package" style="width: 24px; height: 24px;" class="<?php echo $stock['current_stock'] < $stock['min_stock'] ? 'text-danger' : 'text-primary'; ?>"></i>
                        </div>
                    </div>
                    <div class="card-body p-5 bg-white">
                        <div class="d-flex align-items-baseline gap-2">
                            <span class="display-3 fw-black tracking-tighter <?php echo $stock['current_stock'] < $stock['min_stock'] ? 'text-danger' : 'text-dark'; ?>">
                                <?php echo number_format($stock['current_stock'], 1, ',', '.'); ?>
                            </span>
                            <span class="text-muted fw-black text-uppercase small tracking-widest"><?php echo $stock['product_type'] === 'Beras' ? 'Kg' : 'Ton'; ?></span>
                        </div>
                        <?php if ($stock['current_stock'] < $stock['min_stock']): ?>
                            <div class="mt-4 p-3 bg-danger rounded-4 text-white d-flex justify-content-between align-items-center shadow">
                                <div class="d-flex align-items-center gap-2">
                                    <i data-lucide="alert-circle" style="width: 20px; height: 20px;"></i>
                                    <span class="fw-black text-uppercase small tracking-widest">STOCK CRITICAL!</span>
                                </div>
                                <button class="btn btn-sm btn-light fw-black text-uppercase py-1" style="font-size: 10px;">RESTOCK</button>
                            </div>
                        <?php else: ?>
                            <div class="mt-4 d-inline-block px-3 py-1 bg-success-subtle text-success border border-success-subtle rounded-3 fw-black text-uppercase small tracking-widest">
                                STATUS: OPTIMAL
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Forms and Logs -->
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-bumdes overflow-hidden">
                <div class="card-header bg-dark text-white p-4">
                    <h3 class="h6 fw-black d-flex align-items-center gap-2 text-uppercase mb-0 tracking-widest">
                        <i data-lucide="arrow-up-right" style="width: 18px; height: 18px;" class="text-primary"></i> Log Mutasi
                    </h3>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="warehouse.php" method="POST">
                        <input type="hidden" name="action" value="add_log">
                        <div class="mb-4">
                            <label class="form-label fw-black text-muted text-uppercase small tracking-widest mb-2">Komoditas</label>
                            <select name="product_type" class="form-select border-light bg-light rounded-3 py-2 fw-semibold">
                                <?php foreach($stocks as $s): ?>
                                    <option value="<?php echo $s['product_type']; ?>"><?php echo $s['product_type']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-black text-muted text-uppercase small tracking-widest mb-2">Pergerakan</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <button type="button" id="btn-in" onclick="setType('IN')" class="btn btn-primary w-100 fw-black rounded-3 py-2 shadow-sm">MASUK (+)</button>
                                </div>
                                <div class="col-6">
                                    <button type="button" id="btn-out" onclick="setType('OUT')" class="btn btn-outline-secondary w-100 fw-black rounded-3 py-2">KELUAR (-)</button>
                                </div>
                                <input type="hidden" name="type" id="mutation-type" value="IN">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-black text-muted text-uppercase small tracking-widest mb-2">Tonase / Jumlah</label>
                            <input type="number" step="0.01" name="quantity" required placeholder="0.0" class="form-control border-light bg-light rounded-3 py-2 fw-black h4 text-indigo">
                        </div>
                        <button type="submit" class="btn btn-indigo w-100 py-3 shadow">REKAM MUTASI STOK</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-bumdes overflow-hidden">
                <div class="card-header bg-light p-3 border-bottom d-flex align-items-center">
                    <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest gap-2 d-flex align-items-center">
                        <i data-lucide="history" style="width: 18px; height: 18px;"></i> Riwayat Mutasi
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Waktu</th>
                                    <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Barang</th>
                                    <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Tipe</th>
                                    <th class="text-end pe-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Perubahan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($logs as $log): ?>
                                <tr class="border-top border-light">
                                    <td class="ps-4 py-3 text-muted fw-bold small"><?php echo date('H:i', strtotime($log['timestamp'])); ?></td>
                                    <td class="py-3 fw-black text-dark text-sm"><?php echo $log['product_type']; ?></td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="p-1 rounded-2 <?php echo $log['type'] === 'IN' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary'; ?>">
                                                <i data-lucide="<?php echo $log['type'] === 'IN' ? 'arrow-down-left' : 'arrow-up-right'; ?>" style="width: 14px; height: 14px;"></i>
                                            </div>
                                            <span class="fw-black text-uppercase small <?php echo $log['type'] === 'IN' ? 'text-success' : 'text-primary'; ?>" style="font-size: 10px;">
                                                <?php echo $log['type'] === 'IN' ? 'Masuk' : 'Keluar'; ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 py-3 fw-black <?php echo $log['type'] === 'IN' ? 'text-success' : 'text-primary'; ?>">
                                        <?php echo $log['type'] === 'IN' ? '+' : '-'; ?> <?php echo $log['quantity']; ?>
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

<script>
function setType(type) {
    document.getElementById('mutation-type').value = type;
    const btnIn = document.getElementById('btn-in');
    const btnOut = document.getElementById('btn-out');
    
    if (type === 'IN') {
        btnIn.className = 'btn btn-primary w-100 fw-black rounded-3 py-2 shadow-sm';
        btnOut.className = 'btn btn-outline-secondary w-100 fw-black rounded-3 py-2';
    } else {
        btnIn.className = 'btn btn-outline-secondary w-100 fw-black rounded-3 py-2';
        btnOut.className = 'btn btn-dark w-100 fw-black rounded-3 py-2 shadow-sm';
    }
}
</script>

<?php include 'footer.php'; ?>
