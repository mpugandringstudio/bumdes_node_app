<?php
include 'config.php';

// Identifikasi Tipe Unit
$type = strtoupper($_GET['type'] ?? 'LIMBAH');
$config = [
    'LIMBAH' => ['title' => 'Fee DT Limbah WSB', 'color' => 'danger', 'icon' => 'trash-2', 'label1' => 'Hari Kerja', 'has_lembur' => true, 'rpu' => 'rpu_dtlimbah', 'kontrak' => 'kontrak_dtlimbah'],
    'JANGKOS' => ['title' => 'Fee DT Jangkos HRN', 'color' => 'info', 'icon' => 'package', 'label1' => 'Hari Kerja', 'has_lembur' => true, 'rpu' => 'rpu_dtjangkos', 'kontrak' => 'kontrak_dtjangkos'],
    'KERNEL' => ['title' => 'Fee DT Kernel BCK', 'color' => 'secondary', 'icon' => 'box', 'label1' => 'Tonase', 'has_lembur' => false, 'rpu' => 'rpu_dtkernel', 'kontrak' => 'kontrak_dtkernel'],
][$type] ?? exit('Invalid Type');

// AJAX Handler
if (isset($_GET['get_info']) && $_GET['get_info'] === 'pekerja') {
    $stmt = $pdo->prepare("SELECT status_unit, status_spk FROM master_pekerja WHERE nama_pekerja = ?");
    $stmt->execute([$_GET['nama'] ?? '']);
    echo json_encode($stmt->fetch() ?: ['status_unit' => '', 'status_spk' => '']); exit;
}

// Handle Simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $total_tonase = floatval($_POST['hari_kerja']) + floatval($_POST['hari_lembur'] ?? 0);
    $stmt = $pdo->prepare("INSERT INTO pemasukan_fee_unit (id, unit_type, dibayarkan, status_unit, status_spk, bulan, tahun, hari_kerja, hari_lembur, total_tonase, pph, nilai, nilai_kontrak_bumdes, keterangan, user_created) VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$type, $_POST['dibayarkan'], $_POST['status_unit'], $_POST['status_spk'], $_POST['bulan'], $_POST['tahun'], $_POST['hari_kerja'], $_POST['hari_lembur'] ?? 0, $total_tonase, $_POST['pph'], $_POST['nilai'], $_POST['nilai_kontrak_bumdes'], $_POST['keterangan'], $_SESSION['username']]);
    
    $pdo->prepare("INSERT INTO master_pekerja (id, nama_pekerja, status_unit, status_spk) VALUES (UUID(), ?, ?, ?) ON DUPLICATE KEY UPDATE status_unit = VALUES(status_unit), status_spk = VALUES(status_spk)")
        ->execute([$_POST['dibayarkan'], $_POST['status_unit'], $_POST['status_spk']]);

    header("Location: pemasukan_fee_unit.php?type=$type&status=success"); exit;
}

// Handle Aksi (Lunas/Hapus)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') $pdo->prepare("UPDATE pemasukan_fee_unit SET keterangan = 'Lunas' WHERE id = ?")->execute([$_POST['id']]);
    if ($_POST['action'] === 'delete') $pdo->prepare("UPDATE pemasukan_fee_unit SET user_deleted = ?, date_deleted = NOW() WHERE id = ?")->execute([$_SESSION['username'], $_POST['id']]);
    header("Location: pemasukan_fee_unit.php?type=$type&status=success"); exit;
}

include 'header.php';
$months = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
$f_bulan = $_GET['f_bulan'] ?? date('n'); $f_tahun = $_GET['f_tahun'] ?? date('Y');

$stmt = $pdo->prepare("SELECT * FROM pemasukan_fee_unit WHERE date_deleted IS NULL AND unit_type = ? AND bulan = ? AND tahun = ? ORDER BY created_at DESC");
$stmt->execute([$type, $f_bulan, $f_tahun]);
$items = $stmt->fetchAll();
$formulas = [];
$stmtF = $pdo->query("SELECT formula_key, formula_value FROM formula_value");
while($f = $stmtF->fetch()) $formulas[$f['formula_key']] = (float)$f['formula_value'];
?>

<div class="container-fluid p-0">
    <div class="mb-5">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="pemasukan.php">Pemasukan</a></li><li class="breadcrumb-item active"><?= $config['title'] ?></li></ol></nav>
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3"><span class="bg-<?= $config['color'] ?> d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> <?= $config['title'] ?></h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-bumdes border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-dark text-white p-4"><h3 class="h6 fw-black mb-0 text-uppercase tracking-widest"><i data-lucide="plus-circle" class="text-<?= $config['color'] ?>"></i> Input Transaksi</h3></div>
                <div class="card-body p-4">
                    <form action="" method="POST" id="formUnit">
                        <input type="hidden" name="action" value="save">
                        <div class="mb-3"><label class="form-label fw-bold text-muted small text-uppercase">Pekerja</label><input type="text" name="dibayarkan" id="pekerja_name" list="pe_list" class="form-control border-light bg-light" required><datalist id="pe_list"><?php foreach($pdo->query("SELECT nama_pekerja FROM master_pekerja")->fetchAll(PDO::FETCH_COLUMN) as $p): ?><option value="<?= $p ?>"><?php endforeach; ?></datalist></div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><label class="form-label fw-bold text-muted small text-uppercase">Status Unit</label><input type="text" name="status_unit" id="status_unit" class="form-control border-light bg-light"></div>
                            <div class="col-6"><label class="form-label fw-bold text-muted small text-uppercase">Status SPK</label><input type="text" name="status_spk" id="status_spk" class="form-control border-light bg-light"></div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-7"><label class="form-label fw-bold text-muted small text-uppercase">Bulan</label><select name="bulan" class="form-select border-light bg-light"><?php foreach($months as $k=>$v): ?><option value="<?= $k ?>" <?= date('n')==$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
                            <div class="col-5"><label class="form-label fw-bold text-muted small text-uppercase">Tahun</label><input type="number" name="tahun" value="<?= date('Y') ?>" class="form-control border-light bg-light"></div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-<?= $config['has_lembur']?'6':'12' ?>"><label class="form-label fw-bold text-muted small text-uppercase"><?= $config['label1'] ?></label><input type="number" step="0.01" name="hari_kerja" id="val1" class="form-control border-light bg-light" value="0"></div>
                            <?php if($config['has_lembur']): ?><div class="col-6"><label class="form-label fw-bold text-muted small text-uppercase">Lembur</label><input type="number" step="0.01" name="hari_lembur" id="val2" class="form-control border-light bg-light" value="0"></div><?php endif; ?>
                        </div>
                        <div class="mb-3 p-3 bg-light rounded-3 d-flex justify-content-between small fw-bold text-muted uppercase"><span>Total Realisasi</span><span id="tot_display" class="text-dark fw-black">0</span></div>
                        <div class="mb-3"><label class="form-label fw-bold text-muted small text-uppercase">Gross Unit</label><div id="gross_display" class="fw-black h4 mb-0">Rp 0</div></div>
                        <div class="mb-3"><label class="form-label fw-bold text-muted small text-uppercase">PPh</label><input type="hidden" name="pph" id="pph_val"><div id="pph_display" class="fw-bold text-danger mb-0">Rp 0</div></div>
                        <div class="mb-3"><label class="form-label fw-bold text-muted small text-uppercase">Fee Netto</label><input type="hidden" name="nilai" id="net_val"><div id="net_display" class="fw-black h2 mb-0">Rp 0</div></div>
                        <div class="mb-4 p-3 bg-<?= $config['color'] ?> bg-opacity-10 rounded-3 border border-<?= $config['color'] ?> border-opacity-25">
                            <label class="form-label fw-bold text-<?= $config['color'] ?> small text-uppercase">Kontrak BUMDes</label>
                            <input type="hidden" name="nilai_kontrak_bumdes" id="kon_val"><div id="kon_display" class="fw-black text-dark h2 mb-0">Rp 0</div>
                        </div>
                        <div class="mb-4"><label class="form-label fw-bold text-muted small text-uppercase">Keterangan</label><select name="keterangan" class="form-select border-light bg-light"><option value="Lunas">Lunas</option><option value="Belum Lunas">Belum Lunas</option></select></div>
                        <button type="submit" class="btn btn-<?= $config['color'] ?> w-100 py-3 shadow fw-black text-white">SIMPAN DATA <?= $type ?></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-bumdes border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-light p-3 d-flex justify-content-between align-items-center">
                    <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest">Riwayat Fee <?= $type ?></h3>
                    <form class="d-flex gap-2">
                        <input type="hidden" name="type" value="<?= $type ?>">
                        <select name="f_bulan" class="form-select form-select-sm"><?php foreach($months as $k=>$v): ?><option value="<?= $k ?>" <?= $f_bulan==$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select>
                        <input type="number" name="f_tahun" value="<?= $f_tahun ?>" class="form-control form-control-sm" style="width: 85px;"><button type="submit" class="btn btn-sm btn-dark px-3"><i data-lucide="search" style="width: 14px;"></i></button>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light"><tr><th class="ps-4 py-3 text-uppercase small fw-black text-muted">Pekerja</th><th class="py-3 text-uppercase small fw-black text-muted">Status</th><th class="text-end py-3 text-uppercase small fw-black text-muted">Kontrak</th><th class="text-end pe-4 py-3 small fw-black text-muted">Aksi</th></tr></thead>
                            <tbody>
                                <?php if(empty($items)): ?><tr><td colspan="4" class="text-center py-5 text-muted small">Belum ada data.</td></tr><?php endif; ?>
                                <?php foreach($items as $row): ?>
                                <tr>
                                    <td class="ps-4 py-3"><div class="fw-bold text-dark"><?= htmlspecialchars($row['dibayarkan']) ?></div><div class="small text-muted"><?= $row['status_unit'] ?> | <?= number_format($row['total_tonase'], 2, ',', '.') ?> <?= $type==='KERNEL'?'Kg':'Ton' ?></div></td>
                                    <td><span class="badge rounded-pill <?= $row['keterangan']==='Lunas'?'bg-success':'bg-danger' ?> badge-bumdes"><?= $row['keterangan'] ?></span></td>
                                    <td class="text-end fw-black text-<?= $config['color'] ?>">Rp <?= number_format($row['nilai_kontrak_bumdes'], 0, ',', '.') ?></td>
                                    <td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary border-0 btn-det" data-item='<?= json_encode($row) ?>'><i data-lucide="eye" style="width: 18px;"></i></button>
                                        <?php if($row['keterangan']!=='Lunas'): ?><form action="" method="POST" class="d-inline"><input type="hidden" name="action" value="update_status"><input type="hidden" name="id" value="<?= $row['id'] ?>"><button type="submit" class="btn btn-sm btn-outline-success border-0"><i data-lucide="check-circle" style="width: 18px;"></i></button></form><?php endif; ?>
                                        <form action="" method="POST" class="d-inline delete-form"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $row['id'] ?>"><button type="button" class="btn btn-sm btn-outline-danger border-0 btn-del-act"><i data-lucide="trash-2" style="width: 18px;"></i></button></form>
                                    </div></td>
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

<div class="modal fade" id="modalDetail" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg rounded-4"><div class="modal-header bg-dark text-white border-0 py-3"><h5 class="modal-title fw-black tracking-tight text-uppercase">Detail Transaksi <?= $type ?></h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body p-4" id="detCont"></div></div></div></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const f = <?= json_encode($formulas) ?>;
    const c = <?= json_encode($config) ?>;
    const type = "<?= $type ?>";
    const months = <?= json_encode($months) ?>;
    const formatIDR = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(v);

    document.getElementById('pekerja_name').addEventListener('change', function() {
        fetch(`pemasukan_fee_unit.php?type=<?= $type ?>&get_info=pekerja&nama=${encodeURIComponent(this.value)}`)
            .then(r => r.json()).then(d => {
                document.getElementById('status_unit').value = d.status_unit || '';
                document.getElementById('status_spk').value = d.status_spk || '';
            });
    });

    const input1 = document.getElementById('val1');
    const input2 = document.getElementById('val2');
    
    function update() {
        const v1 = parseFloat(input1.value) || 0;
        const v2 = input2 ? (parseFloat(input2.value) || 0) : 0;
        const total = v1 + v2;
        const rpu = f[c.rpu] || 0;
        const gross = total * rpu;
        const pph = gross * (f.persenpph_dtcpo / 100);
        const net = gross - pph;
        
        // Perbaikan Logika Kontrak:
        // JANGKOS: Dihitung dari Fee Netto
        // LIMBAH: Tetap dari Hari Kerja Biasa (v1)
        // KERNEL: Dari total tonase
        let kon = 0;
        if (type === 'JANGKOS') {
            kon = net * (f[c.kontrak] / 100);
        } else {
            const baseKontrak = c.has_lembur ? v1 : total;
            kon = (baseKontrak * rpu) * (f[c.kontrak] / 100);
        }

        document.getElementById('tot_display').innerText = total.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 2}) + (c.has_lembur ? " Ton" : " Kg");
        document.getElementById('gross_display').innerText = formatIDR(gross);
        document.getElementById('pph_val').value = pph;
        document.getElementById('pph_display').innerText = formatIDR(pph);
        document.getElementById('net_val').value = net;
        document.getElementById('net_display').innerText = formatIDR(net);
        document.getElementById('kon_val').value = kon;
        document.getElementById('kon_display').innerText = formatIDR(kon);
    }

    input1.addEventListener('input', update);
    if(input2) input2.addEventListener('input', update);

    document.querySelectorAll('.btn-det').forEach(b => b.addEventListener('click', function() {
        const d = JSON.parse(this.getAttribute('data-item'));
        
        // Tentukan label keterangan kontrak untuk modal
        let kontrakKet = '';
        if (type === 'JANGKOS') {
            kontrakKet = `${f[c.kontrak]}% dari Netto`;
        } else if (type === 'LIMBAH') {
            kontrakKet = `${f[c.kontrak]}% dari HK Biasa`;
        } else {
            kontrakKet = `${f[c.kontrak]}%`;
        }

        document.getElementById('detCont').innerHTML = `
            <div class="text-center mb-4"><div class="small fw-bold text-muted">PEKERJA</div><div class="h4 fw-black">${d.dibayarkan}</div></div>
            <div class="space-y-3">
                <div class="d-flex justify-content-between"><span>${c.label1}</span><span class="fw-bold">${d.hari_kerja}</span></div>
                ${c.has_lembur ? `<div class="d-flex justify-content-between"><span>Lembur</span><span class="fw-bold">${d.hari_lembur}</span></div>` : ''}
                <div class="d-flex justify-content-between border-top pt-2"><span>Total Realisasi</span><span class="fw-black">${parseFloat(d.total_tonase).toLocaleString('id-ID')} ${c.has_lembur?'Ton':'Kg'}</span></div>
                <hr>
                <div class="d-flex justify-content-between"><span>Gross Realisasi</span><span>${formatIDR(d.total_tonase * f[c.rpu])}</span></div>
                <div class="d-flex justify-content-between text-danger"><span>Potongan PPh</span><span>-${formatIDR(d.pph)}</span></div>
                <div class="d-flex justify-content-between fw-black"><span>Fee Netto (Pekerja)</span><span>${formatIDR(d.nilai)}</span></div>
                <hr>
                <div class="d-flex justify-content-between h5 text-${c.color} mt-3 fw-black"><span>KONTRAK BUMDes (${kontrakKet})</span><span>${formatIDR(d.nilai_kontrak_bumdes)}</span></div>
            </div>`;
        new bootstrap.Modal(document.getElementById('modalDetail')).show();
    }));

    // Konfirmasi Simpan
    document.getElementById('formUnit').addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Simpan Transaksi?',
            text: "Pastikan data yang Anda masukkan sudah benar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) { this.submit(); }
        });
    });

    document.querySelectorAll('.btn-del-act').forEach(b => b.addEventListener('click', function() {
        Swal.fire({ title: 'Hapus data?', icon: 'warning', showCancelButton: true }).then(r => { if(r.isConfirmed) this.closest('form').submit(); });
    }));
});
</script>
<?php include 'footer.php'; ?>