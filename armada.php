<?php
include 'config.php';

// Handle SJ Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_sj') {
    $id = "SJ-" . date('ymd') . "-" . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    $armada_id = $_POST['armada_id'];
    $driver = $_POST['driver_name'];
    $load_type = $_POST['load_type'];
    $bruto = floatval($_POST['weight_bruto']);
    $tara = floatval($_POST['weight_tara']);
    $netto = $bruto - $tara;
    $destination = $_POST['destination'];

    $stmt = $pdo->prepare("INSERT INTO surat_jalan (id, armada_id, driver_name, load_type, weight_bruto, weight_tara, weight_netto, destination, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'In Transit')");
    $stmt->execute([$id, $armada_id, $driver, $load_type, $bruto, $tara, $netto, $destination]);

    // Update Armada status to 'On Road'
    $pdo->prepare("UPDATE armada SET status = 'On Road' WHERE id = ?")->execute([$armada_id]);

    header("Location: armada.php?tab=logistik&status=created");
    exit;
}

// Handle Booking Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_booking') {
    $vehicle_id = $_POST['vehicle_id'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $purpose = $_POST['purpose'];
    $user_name = $_SESSION['username'];

    // Cek bentrok jadwal (Overlap detection)
    // Formula: (StartA < EndB) AND (EndA > StartB)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM booking WHERE vehicle_id = ? AND start_date < ? AND end_date > ?");
    $stmt->execute([$vehicle_id, $end, $start]);
    $conflict = $stmt->fetchColumn();

    if ($conflict > 0) {
        header("Location: armada.php?tab=booking&status=error&msg=conflict");
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO booking (id, vehicle_id, user_name, start_date, end_date, purpose) VALUES (UUID(), ?, ?, ?, ?, ?)");
    $stmt->execute([$vehicle_id, $user_name, $start, $end, $purpose]);

    header("Location: armada.php?tab=booking&status=success");
    exit;
}

// Handle SJ Status Update (Selesaikan Pengiriman)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'complete_sj') {
    $sj_id = $_POST['sj_id'];
    
    // Ambil data armada dari Surat Jalan ini
    $stmt = $pdo->prepare("SELECT armada_id FROM surat_jalan WHERE id = ?");
    $stmt->execute([$sj_id]);
    $sj_record = $stmt->fetch();
    
    if ($sj_record) {
        // Update status SJ menjadi Completed
        $pdo->prepare("UPDATE surat_jalan SET status = 'Completed' WHERE id = ?")->execute([$sj_id]);
        // Update status Armada kembali menjadi Available
        $pdo->prepare("UPDATE armada SET status = 'Available' WHERE id = ?")->execute([$sj_record['armada_id']]);
        
        header("Location: armada.php?tab=logistik&status=completed");
        exit;
    }
}

// Handle Add Armada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_armada') {
    $plate = $_POST['plate_number'];
    $type = $_POST['type'];
    $capacity = floatval($_POST['max_capacity']);
    $tax = $_POST['tax_date'];

    $stmt = $pdo->prepare("INSERT INTO armada (id, plate_number, type, max_capacity, tax_date, status) VALUES (UUID(), ?, ?, ?, ?, 'Available')");
    $stmt->execute([$plate, $type, $capacity, $tax]);

    header("Location: armada.php?tab=armada&status=success");
    exit;
}

// Fetch Data
$armadas = $pdo->query("SELECT * FROM armada")->fetchAll();
$sjs = $pdo->query("SELECT sj.*, a.plate_number FROM surat_jalan sj JOIN armada a ON sj.armada_id = a.id ORDER BY delivery_date DESC")->fetchAll();
$bookings = $pdo->query("SELECT b.*, a.plate_number, a.type FROM booking b JOIN armada a ON b.vehicle_id = a.id ORDER BY b.start_date DESC")->fetchAll();

$currentTab = $_GET['tab'] ?? 'armada';

include 'header.php';
?>

<div class="container-fluid p-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-4 mb-5">
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3">
            <span class="bg-primary d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> 
            Manajemen Armada
        </h2>
        <div>
            <button class="btn btn-indigo shadow px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalArmada">
                <i data-lucide="plus" style="width: 18px; height: 18px;"></i> TAMBAH UNIT
            </button>
        </div>
    </div>

    <!-- Tabs List -->
    <div class="nav nav-pills p-1 border shadow-sm rounded-4 mb-5 d-inline-flex bg-white">
        <a class="nav-link px-4 py-2 fw-black rounded-3 <?php echo $currentTab == 'armada' ? 'active' : 'text-secondary'; ?>" href="?tab=armada">
            <i data-lucide="truck" style="width: 16px; height: 16px;"></i> Master Armada
        </a>
        <a class="nav-link px-4 py-2 fw-black rounded-3 <?php echo $currentTab == 'logistik' ? 'active' : 'text-secondary'; ?>" href="?tab=logistik">
            <i data-lucide="file-text" style="width: 16px; height: 16px;"></i> Surat Jalan
        </a>
        <a class="nav-link px-4 py-2 fw-black rounded-3 <?php echo $currentTab == 'booking' ? 'active' : 'text-secondary'; ?>" href="?tab=booking">
            <i data-lucide="calendar" style="width: 16px; height: 16px;"></i> Booking
        </a>
    </div>

    <?php if ($currentTab == 'armada'): ?>
        <div class="card card-bumdes overflow-hidden shadow-sm">
            <div class="card-header bg-light border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest">Database Unit</h3>
                    <p class="mb-0 text-muted small fw-bold">TOTAL <?php echo count($armadas); ?> ARMADA TERDAFTAR</p>
                </div>
                <div class="w-25 d-none d-md-block">
                    <div class="position-relative">
                        <i data-lucide="search" class="position-absolute text-muted" style="left: 12px; top: 12px; width: 14px; height: 14px;"></i>
                        <input type="text" class="form-control border-white shadow-sm rounded-3 ps-5 bg-white" placeholder="Cari Plat...">
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Kendaraan</th>
                                <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Tipe</th>
                                <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Muatan Max</th>
                                <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Pajak</th>
                                <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Status</th>
                                <th class="text-end pe-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Kelola</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($armadas as $armada): ?>
                            <tr class="border-top border-light">
                                <td class="ps-4 py-3 fw-black text-dark"><?php echo $armada['plate_number']; ?></td>
                                <td class="py-3 text-uppercase fw-bold text-muted small"><?php echo $armada['type']; ?></td>
                                <td class="py-3 fw-bold italic"><?php echo number_format($armada['max_capacity'], 0, ',', '.'); ?> Kg</td>
                                <td class="py-3 text-muted small"><?php echo $armada['tax_date']; ?></td>
                                <td class="py-3">
                                    <span class="badge rounded-pill badge-bumdes <?php 
                                        echo $armada['status'] == 'Available' ? 'bg-success-subtle text-success border border-success' : ($armada['status'] == 'On Road' ? 'bg-primary text-white' : 'bg-danger-subtle text-danger border border-danger'); ?>">
                                        <?php echo $armada['status'] == 'Available' ? 'Tersedia' : ($armada['status'] == 'On Road' ? 'Dalam Perjalanan' : 'Service'); ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <button class="btn btn-link text-muted p-0"><i data-lucide="settings" style="width: 18px; height: 18px;"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php elseif ($currentTab == 'logistik'): ?>
        <div class="row g-4">
            <div class="col-lg-9">
                <div class="card card-bumdes overflow-hidden shadow-sm">
                    <div class="card-header bg-light border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                        <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest">Log Pengiriman</h3>
                        <button class="btn btn-primary btn-sm fw-black px-4" data-bs-toggle="modal" data-bs-target="#modalSJ">
                            <i data-lucide="plus" style="width: 16px; height: 16px;" class="me-1"></i> BUAT BARU
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">No SJ</th>
                                        <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Unit</th>
                                        <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Muatan & Tujuan</th>
                                        <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Netto</th>
                                        <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Status</th>
                                        <th class="text-end pe-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($sjs as $sj): ?>
                                    <tr class="border-top border-light">
                                        <td class="ps-4 py-3 text-primary fw-bold font-monospace small">#<?php echo $sj['id']; ?></td>
                                        <td class="py-3 fw-black text-dark text-sm"><?php echo $sj['plate_number']; ?></td>
                                        <td class="py-3">
                                            <span class="badge border bg-light text-muted fw-black text-uppercase tracking-widest mb-1" style="font-size: 8px;"><?php echo $sj['load_type']; ?></span>
                                            <p class="mb-0 small fw-bold text-dark"><i data-lucide="map-pin" style="width: 10px; height: 10px;"></i> <?php echo $sj['destination']; ?></p>
                                        </td>
                                        <td class="py-3 fw-bold italic"><?php echo number_format($sj['weight_netto'], 0, ',', '.'); ?> Kg</td>
                                        <td class="py-3">
                                            <span class="badge badge-bumdes border <?php echo $sj['status'] == 'Completed' ? 'bg-success-subtle text-success border-success' : 'bg-warning-subtle text-warning border-warning'; ?>">
                                                <?php echo $sj['status'] == 'Completed' ? 'Selesai' : 'Dalam Perjalanan'; ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4 py-3">
                                            <?php if ($sj['status'] === 'In Transit'): ?>
                                                <form action="armada.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="action" value="complete_sj">
                                                    <input type="hidden" name="sj_id" value="<?php echo $sj['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-indigo px-3 rounded-pill fw-black" style="font-size: 10px;" onclick="return confirm('Konfirmasi pengiriman selesai?')">FINISH</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3">
                <div class="card card-bumdes">
                    <div class="card-header bg-light border-0 py-3 px-4">
                        <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest">Stats Tonase</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted fw-black text-uppercase small tracking-widest" style="font-size: 10px;">CPO</span>
                                <span class="fw-black text-dark">128 Ton</span>
                            </div>
                            <div class="progress text-bg-light" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: 70%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal SJ -->
        <div class="modal fade" id="modalSJ" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg">
                    <div class="modal-header bg-dark text-white border-0 py-4 px-5">
                        <h5 class="modal-title fw-black h4 tracking-tight">FORM SURAT JALAN</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="armada.php" method="POST">
                        <div class="modal-body p-5 bg-white">
                            <input type="hidden" name="action" value="create_sj">
                            <input type="hidden" name="tab" value="logistik">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Unit Ready</label>
                                    <select name="armada_id" class="form-select border-light bg-light py-2 rounded-3" required>
                                        <option value="">Pilih Unit</option>
                                        <?php foreach($armadas as $a): if($a['status'] == 'Available'): ?>
                                            <option value="<?php echo $a['id']; ?>"><?php echo $a['plate_number']; ?> (<?php echo $a['type']; ?>)</option>
                                        <?php endif; endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Supir</label>
                                    <input type="text" name="driver_name" required class="form-control border-light bg-light py-2 rounded-3">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Komoditas</label>
                                    <select name="load_type" class="form-select border-light bg-light py-2 rounded-3" required>
                                        <option value="CPO">CPO</option>
                                        <option value="Limbah Pabrik">Limbah Pabrik</option>
                                        <option value="Jangkos">Jangkos</option>
                                        <option value="Bungkil">Bungkil</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Tujuan</label>
                                    <input type="text" name="destination" required class="form-control border-light bg-light py-2 rounded-3">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Bruto (Kg)</label>
                                    <input type="number" id="bruto" name="weight_bruto" required oninput="calcNetto()" class="form-control border-light bg-light py-2 rounded-3 h4 fw-black">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Tara (Kg)</label>
                                    <input type="number" id="tara" name="weight_tara" required oninput="calcNetto()" class="form-control border-light bg-light py-2 rounded-3 h4 fw-black">
                                </div>
                            </div>
                            
                            <div class="mt-5 p-4 bg-primary rounded-4 text-white d-flex justify-content-between align-items-center shadow">
                                <div>
                                    <p class="mb-0 fw-bold opacity-75 text-uppercase small tracking-widest">Est Netto</p>
                                    <p class="h1 fw-black mb-0"><span id="netto-display">0</span> <span class="h5 mb-0 opacity-50">Kg</span></p>
                                </div>
                                <button type="submit" class="btn btn-light fw-black px-5 py-3 rounded-3 shadow">TERBITKAN</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php elseif ($currentTab == 'booking'): ?>
        <div class="row g-4">
            <!-- Form Booking -->
            <div class="col-lg-4">
                <?php if (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                        <div class="d-flex align-items-center gap-2">
                            <i data-lucide="alert-circle" style="width: 20px; height: 20px;"></i>
                            <span class="fw-bold">Jadwal Bentrok!</span>
                        </div>
                        <p class="small mb-0 mt-1">Unit sudah dipesan pada rentang waktu tersebut.</p>
                    </div>
                <?php endif; ?>

                <div class="card card-bumdes overflow-hidden shadow-sm">
                    <div class="card-header bg-dark text-white p-4">
                        <h3 class="h6 fw-black d-flex align-items-center gap-2 text-uppercase mb-0 tracking-widest">
                            <i data-lucide="calendar-plus" style="width: 18px; height: 18px;" class="text-primary"></i> Reservasi Unit
                        </h3>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <form action="armada.php" method="POST">
                            <input type="hidden" name="action" value="add_booking">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Pilih Unit</label>
                                <select name="vehicle_id" class="form-select border-light bg-light py-2 rounded-3" required>
                                    <?php foreach($armadas as $a): ?>
                                        <option value="<?php echo $a['id']; ?>"><?php echo $a['plate_number']; ?> - <?php echo $a['type']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Waktu Mulai</label>
                                <input type="datetime-local" name="start_date" required class="form-control border-light bg-light py-2 rounded-3">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Waktu Selesai</label>
                                <input type="datetime-local" name="end_date" required class="form-control border-light bg-light py-2 rounded-3">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Keperluan / Divisi</label>
                                <textarea name="purpose" required class="form-control border-light bg-light py-2 rounded-3" rows="3" placeholder="Contoh: Dinas Luar Divisi Sawit"></textarea>
                            </div>
                            <button type="submit" class="btn btn-indigo w-100 py-3 shadow fw-black">SUBMIT BOOKING</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Daftar Booking -->
            <div class="col-lg-8">
                <div class="card card-bumdes overflow-hidden shadow-sm">
                    <div class="card-header bg-light border-0 py-3 px-4">
                        <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest">Jadwal Penggunaan Unit</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Unit</th>
                                        <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Waktu</th>
                                        <th class="fw-black text-uppercase text-muted border-0 small tracking-widest py-3">Pemesan & Tujuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($bookings as $b): ?>
                                    <tr class="border-top border-light">
                                        <td class="ps-4 py-3">
                                            <p class="mb-0 fw-black text-dark"><?php echo $b['plate_number']; ?></p>
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 9px;"><?php echo $b['type']; ?></small>
                                        </td>
                                        <td class="py-3 small">
                                            <div class="fw-bold text-indigo"><?php echo date('d/m/Y H:i', strtotime($b['start_date'])); ?></div>
                                            <div class="text-muted">s/d <?php echo date('d/m/Y H:i', strtotime($b['end_date'])); ?></div>
                                        </td>
                                        <td class="py-3 pe-4">
                                            <p class="mb-0 fw-bold text-dark"><?php echo $b['purpose']; ?></p>
                                            <small class="text-muted">Oleh: <?php echo $b['user_name']; ?></small>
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
    <?php endif; ?>

    <!-- Modal Add Armada -->
    <div class="modal fade" id="modalArmada" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header bg-dark text-white border-0 py-4 px-5">
                    <h5 class="modal-title fw-black h4 tracking-tight">TAMBAH UNIT ARMADA</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="armada.php" method="POST">
                    <div class="modal-body p-5 bg-white">
                        <input type="hidden" name="action" value="add_armada">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Nomor Plat</label>
                            <input type="text" name="plate_number" required class="form-control border-light bg-light py-2 rounded-3" placeholder="Contoh: BA 1234 XY">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Tipe Kendaraan</label>
                            <select name="type" class="form-select border-light bg-light py-2 rounded-3" required>
                                <option value="Dump Truck">Dump Truck</option>
                                <option value="Double Cabin 1">Double Cabin 1</option>
                                <option value="Double Cabin 2">Double Cabin 2</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Kapasitas Maksimal (Kg)</label>
                            <input type="number" name="max_capacity" required class="form-control border-light bg-light py-2 rounded-3">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase tracking-widest">Tanggal Pajak</label>
                            <input type="date" name="tax_date" required class="form-control border-light bg-light py-2 rounded-3">
                        </div>
                        <button type="submit" class="btn btn-indigo w-100 py-3 shadow fw-black">SIMPAN UNIT</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function calcNetto() {
    const bruto = parseFloat(document.getElementById('bruto').value) || 0;
    const tara = parseFloat(document.getElementById('tara').value) || 0;
    document.getElementById('netto-display').innerText = (bruto - tara).toLocaleString('id-ID');
}
</script>

<?php include 'footer.php'; ?>
