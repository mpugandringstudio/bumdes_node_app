<?php
include 'config.php';

// Tentukan tipe rental: AD atau WSB
$type = (isset($_GET['type']) && strtoupper($_GET['type']) === 'WSB') ? 'WSB' : 'AD';
$theme_color = ($type === 'AD') ? 'warning' : 'indigo';
$page_title = "Fee Unit Rental Kecil " . $type;

// AJAX Handler: Ambil data pekerja
if (isset($_GET['get_info']) && $_GET['get_info'] === 'pekerja') {
    $nama = $_GET['nama'] ?? '';
    $stmt = $pdo->prepare("SELECT status_unit, status_spk FROM master_pekerja WHERE nama_pekerja = ?");
    $stmt->execute([$nama]);
    echo json_encode($stmt->fetch() ?: ['status_unit' => '', 'status_spk' => '']);
    exit;
}

// Handle Simpan Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $rental_type    = $_POST['rental_type'];
    $nama_pekerja   = $_POST['nama_pekerja'];
    $status_unit    = $_POST['status_unit'];
    $status_spk     = $_POST['status_spk'];
    $bulan          = intval($_POST['bulan']);
    $tahun          = intval($_POST['tahun']);
    $dibayarkan     = $_POST['dibayarkan'];
    $nomor_ba       = $_POST['nomor_ba'];
    $harga_per_kg   = floatval($_POST['harga_per_kg']);
    $volume         = floatval($_POST['volume']);
    $fee_spk        = floatval($_POST['fee_spk']);
    $keterangan     = $_POST['keterangan'];
    $user_created   = $_SESSION['username'];

    try {
        $stmt = $pdo->prepare("INSERT INTO pemasukan_fee_rental (id, rental_type, nama_pekerja, status_unit, status_spk, bulan, tahun, dibayarkan, nomor_ba, harga_per_kg, volume, fee_spk, keterangan, user_created) VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$rental_type, $nama_pekerja, $status_unit, $status_spk, $bulan, $tahun, $dibayarkan, $nomor_ba, $harga_per_kg, $volume, $fee_spk, $keterangan, $user_created]);

        // Sinkronisasi ke Master Pekerja
        $stmtMaster = $pdo->prepare("INSERT INTO master_pekerja (id, nama_pekerja, status_unit, status_spk) VALUES (UUID(), ?, ?, ?) ON DUPLICATE KEY UPDATE status_unit = VALUES(status_unit), status_spk = VALUES(status_spk)");
        $stmtMaster->execute([$nama_pekerja, $status_unit, $status_spk]);

        header("Location: pemasukan_fee_rental.php?type=$rental_type&status=success");
        exit;
    } catch (PDOException $e) { $error_msg = "Gagal: " . $e->getMessage(); }
}

// Handle Soft Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = $_POST['id'];
    $rental_type = $_POST['rental_type'];
    $user_deleted = $_SESSION['username'];
    $date_deleted = date('Y-m-d H:i:s');
    $pdo->prepare("UPDATE pemasukan_fee_rental SET user_deleted = ?, date_deleted = ? WHERE id = ?")->execute([$user_deleted, $date_deleted, $id]);
    header("Location: pemasukan_fee_rental.php?type=$rental_type&status=success"); exit;
}

include 'header.php';

$months = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
$f_bulan = isset($_GET['f_bulan']) ? (int)$_GET['f_bulan'] : (int)date('n');
$f_tahun = isset($_GET['f_tahun']) ? (int)$_GET['f_tahun'] : (int)date('Y');

$items = $pdo->prepare("SELECT * FROM pemasukan_fee_rental WHERE date_deleted IS NULL AND rental_type = ? AND bulan = ? AND tahun = ? ORDER BY created_at DESC");
$items->execute([$type, $f_bulan, $f_tahun]);
$rows = $items->fetchAll();

$pekerja_list = $pdo->query("SELECT nama_pekerja FROM master_pekerja ORDER BY nama_pekerja ASC")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="container-fluid p-0">
    <div class="mb-5">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="pemasukan.php">Pemasukan</a></li><li class="breadcrumb-item active"><?= $page_title ?></li></ol></nav>
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3">
            <span class="bg-<?= $theme_color ?> d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> <?= $page_title ?>
        </h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-bumdes border-0 shadow-sm">
                <div class="card-header bg-dark text-white p-4"><h3 class="h6 fw-black mb-0 text-uppercase tracking-widest"><i data-lucide="plus-circle" class="text-<?= $theme_color ?>"></i> Input Transaksi <?= $type ?></h3></div>
                <div class="card-body p-4">
                    <form action="" method="POST" id="formRental">
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="rental_type" value="<?= $type ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Nama Pekerja</label>
                            <input type="text" name="nama_pekerja" id="pekerja_name" list="pekerja_datalist" class="form-control border-light bg-light" required autocomplete="off">
                            <datalist id="pekerja_datalist"><?php foreach($pekerja_list as $p): ?><option value="<?= htmlspecialchars($p) ?>"><?php endforeach; ?></datalist>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><label class="form-label fw-bold text-muted small text-uppercase">Status Unit</label><input type="text" name="status_unit" id="status_unit" class="form-control border-light bg-light"></div>
                            <div class="col-6"><label class="form-label fw-bold text-muted small text-uppercase">Status SPK</label><input type="text" name="status_spk" id="status_spk" class="form-control border-light bg-light"></div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-7"><label class="form-label fw-bold text-muted small text-uppercase">Bulan</label><select name="bulan" class="form-select border-light bg-light"><?php foreach($months as $k => $v): ?><option value="<?= $k ?>" <?= date('n')==$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
                            <div class="col-5"><label class="form-label fw-bold text-muted small text-uppercase">Tahun</label><input type="number" name="tahun" value="<?= date('Y') ?>" class="form-control border-light bg-light"></div>
                        </div>
                        <div class="mb-3"><label class="form-label fw-bold text-muted small text-uppercase">Dibayarkan</label><input type="text" name="dibayarkan" class="form-control border-light bg-light" placeholder="Nama Penerima"></div>
                        <div class="mb-3"><label class="form-label fw-bold text-muted small text-uppercase">Nomor BA</label><input type="text" name="nomor_ba" class="form-control border-light bg-light" required></div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><label class="form-label fw-bold text-muted small text-uppercase">Harga / Kg</label><input type="number" step="0.01" name="harga_per_kg" id="harga" class="form-control border-light bg-light" value="0"></div>
                            <div class="col-6"><label class="form-label fw-bold text-muted small text-uppercase">Volume</label><input type="number" step="0.01" name="volume" id="volume" class="form-control border-light bg-light" value="0"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Fee SPK Unit Rental</label>
                            <input type="number" step="0.01" name="fee_spk" id="fee_spk" class="form-control border-light bg-light fw-black h4 text-<?= $theme_color ?>" readonly>
                        </div>
                        <div class="mb-4"><label class="form-label fw-bold text-muted small text-uppercase">Keterangan</label><select name="keterangan" class="form-select border-light bg-light"><option value="Lunas">Lunas</option><option value="Belum Lunas">Belum Lunas</option></select></div>
                        <button type="submit" class="btn btn-<?= $theme_color ?> w-100 py-3 fw-black text-white shadow">SIMPAN DATA <?= $type ?></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-bumdes border-0 shadow-sm">
                <div class="card-header bg-light p-3 d-flex justify-content-between align-items-center">
                    <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest">Riwayat Transaksi <?= $type ?></h3>
                    <form class="d-flex gap-2">
                        <input type="hidden" name="type" value="<?= $type ?>">
                        <select name="f_bulan" class="form-select form-select-sm border-light shadow-sm"><?php foreach($months as $k => $v): ?><option value="<?= $k ?>" <?= $f_bulan==$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select>
                        <input type="number" name="f_tahun" value="<?= $f_tahun ?>" class="form-control form-control-sm border-light shadow-sm" style="width: 80px;">
                        <button type="submit" class="btn btn-sm btn-dark px-3"><i data-lucide="search" style="width: 14px;"></i></button>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-uppercase small fw-black text-muted">Pekerja / BA</th>
                                    <th class="py-3 text-uppercase small fw-black text-muted">Volume</th>
                                    <th class="py-3 text-uppercase small fw-black text-muted text-end">Fee SPK</th>
                                    <th class="pe-4 py-3 text-uppercase small fw-black text-muted text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($rows)): ?><tr><td colspan="4" class="text-center py-5 text-muted">Belum ada data <?= $type ?>.</td></tr><?php endif; ?>
                                <?php foreach($rows as $row): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_pekerja']) ?></div>
                                        <div class="small text-muted">BA: <?= htmlspecialchars($row['nomor_ba']) ?> | <?= $row['keterangan'] ?></div>
                                    </td>
                                    <td class="py-3"><?= number_format($row['volume'], 0, ',', '.') ?> Kg</td>
                                    <td class="py-3 text-end fw-black text-<?= $theme_color ?>">Rp <?= number_format($row['fee_spk'], 0, ',', '.') ?></td>
                                    <td class="pe-4 py-3 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary border-0 btn-detail" data-item='<?= json_encode($row) ?>'><i data-lucide="eye" style="width: 18px;"></i></button>
                                        <form action="" method="POST" class="d-inline delete-form">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="rental_type" value="<?= $type ?>">
                                            <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-delete"><i data-lucide="trash-2" style="width: 18px;"></i></button>
                                        </form>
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

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white border-0 py-3"><h5 class="modal-title fw-black tracking-tight">RINCIAN RENTAL <?= $type ?></h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body p-4" id="detailContent"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const months = <?= json_encode($months) ?>;
    const type = "<?= $type ?>";
    const themeColor = "<?= ($type === 'AD') ? '#f59e0b' : '#4f46e5' ?>";
    const formatIDR = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);

    // Autofill
    document.getElementById('pekerja_name').addEventListener('change', function() {
        fetch(`pemasukan_fee_rental.php?get_info=pekerja&nama=${encodeURIComponent(this.value)}`)
            .then(res => res.json()).then(data => {
                document.getElementById('status_unit').value = data.status_unit || '';
                document.getElementById('status_spk').value = data.status_spk || '';
            });
    });

    // Kalkulasi
    const inputHarga = document.getElementById('harga');
    const inputVol = document.getElementById('volume');
    const inputFee = document.getElementById('fee_spk');
    const updateFee = () => { inputFee.value = (parseFloat(inputHarga.value) || 0) * (parseFloat(inputVol.value) || 0); };
    inputHarga.addEventListener('input', updateFee);
    inputVol.addEventListener('input', updateFee);

    // Detail
    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function() {
            const d = JSON.parse(this.getAttribute('data-item'));
            document.getElementById('detailContent').innerHTML = `
                <div class="space-y-3">
                    <div class="text-center mb-4"><div class="small fw-bold text-muted text-uppercase">PEKERJA RENTAL ${type}</div><div class="h4 fw-black text-dark">${d.nama_pekerja}</div></div>
                    <div class="d-flex justify-content-between"><span>Periode</span><span class="fw-bold">${months[d.bulan]} ${d.tahun}</span></div>
                    <div class="d-flex justify-content-between"><span>Nomor BA</span><span class="fw-bold">${d.nomor_ba}</span></div>
                    <div class="d-flex justify-content-between"><span>Dibayarkan</span><span class="fw-bold">${d.dibayarkan}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between"><span>Harga / Kg</span><span>${formatIDR(d.harga_per_kg)}</span></div>
                    <div class="d-flex justify-content-between"><span>Volume</span><span>${d.volume} Kg</span></div>
                    <div class="d-flex justify-content-between h5 text-<?= $theme_color ?> fw-black mt-3"><span>TOTAL FEE SPK</span><span>${formatIDR(d.fee_spk)}</span></div>
                </div>`;
            new bootstrap.Modal(document.getElementById('modalDetail')).show();
        });
    });

    // Confirmations
    document.getElementById('formRental').addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({ title: 'Simpan Data?', icon: 'question', showCancelButton: true, confirmButtonColor: themeColor }).then(res => { if(res.isConfirmed) this.submit(); });
    });
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            Swal.fire({ title: 'Hapus Data?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444' }).then(res => { if(res.isConfirmed) this.closest('form').submit(); });
        });
    });
});
</script>
<?php include 'footer.php'; ?>