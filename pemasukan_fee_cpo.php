<?php
include 'config.php';

// AJAX Handler: Ambil data pekerja untuk fitur autofill
if (isset($_GET['get_info']) && $_GET['get_info'] === 'pekerja') {
    $nama = $_GET['nama'] ?? '';
    $stmt = $pdo->prepare("SELECT status_unit, status_spk FROM master_pekerja WHERE nama_pekerja = ?");
    $stmt->execute([$nama]);
    echo json_encode($stmt->fetch() ?: ['status_unit' => '', 'status_spk' => '']);
    exit;
}

// Handle Simpan Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $dibayarkan             = $_POST['dibayarkan'];           // Nama Pekerja
    $status_unit            = $_POST['status_unit'];
    $status_spk             = $_POST['status_spk'];
    $bulan                  = intval($_POST['bulan']);
    $tahun                  = intval($_POST['tahun']);
    $trip_hk                = intval($_POST['trip_hk']);
    $trip_insentif_biasa    = intval($_POST['trip_insentif_biasa']);
    $trip_insentif_libur    = intval($_POST['trip_insentif_libur']);
    $pph_2                  = floatval($_POST['pph_2']);
    $nilai                  = floatval($_POST['nilai']);      // Nilai Fee Netto
    $nilai_kontrak_bumdes   = floatval($_POST['nilai_kontrak_bumdes']);
    $keterangan             = $_POST['keterangan'];           // Lunas / Belum Lunas
    $user_created           = $_SESSION['username'];

    try {
        $stmt = $pdo->prepare("INSERT INTO pemasukan_fee_cpo (id, dibayarkan, status_unit, status_spk, bulan, tahun, trip_hk, trip_insentif_biasa, trip_insentif_libur, pph_2, nilai, nilai_kontrak_bumdes, keterangan, user_created) VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$dibayarkan, $status_unit, $status_spk, $bulan, $tahun, $trip_hk, $trip_insentif_biasa, $trip_insentif_libur, $pph_2, $nilai, $nilai_kontrak_bumdes, $keterangan, $user_created]);

        // Sinkronisasi ke Master Pekerja (Simpan/Update info terakhir pekerja)
        $stmtMaster = $pdo->prepare("INSERT INTO master_pekerja (id, nama_pekerja, status_unit, status_spk) VALUES (UUID(), ?, ?, ?) ON DUPLICATE KEY UPDATE status_unit = VALUES(status_unit), status_spk = VALUES(status_spk)");
        $stmtMaster->execute([$dibayarkan, $status_unit, $status_spk]);

        header("Location: pemasukan_fee_cpo.php?status=success");
        exit;
    } catch (PDOException $e) {
        $error_msg = "Gagal menyimpan data: " . $e->getMessage();
    }
}

// Handle Update Status (Lunas)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id = $_POST['id'];
    $user_updated = $_SESSION['username'];

    try {
        $stmt = $pdo->prepare("UPDATE pemasukan_fee_cpo SET keterangan = 'Lunas' WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: pemasukan_fee_cpo.php?status=success");
        exit;
    } catch (PDOException $e) {
        $error_msg = "Gagal memperbarui status: " . $e->getMessage();
    }
}

// Handle Soft Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = $_POST['id'];
    $user_deleted = $_SESSION['username'];
    $date_deleted = date('Y-m-d H:i:s');

    try {
        $stmt = $pdo->prepare("UPDATE pemasukan_fee_cpo SET user_deleted = ?, date_deleted = ? WHERE id = ?");
        $stmt->execute([$user_deleted, $date_deleted, $id]);
        header("Location: pemasukan_fee_cpo.php?status=success");
        exit;
    } catch (PDOException $e) {
        $error_msg = "Gagal menghapus data: " . $e->getMessage();
    }
}

include 'header.php';

$months = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$f_bulan = isset($_GET['f_bulan']) ? (int)$_GET['f_bulan'] : (int)date('n');
$f_tahun = isset($_GET['f_tahun']) ? (int)$_GET['f_tahun'] : (int)date('Y');

$items = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM pemasukan_fee_cpo WHERE date_deleted IS NULL AND bulan = ? AND tahun = ? ORDER BY created_at DESC");
    $stmt->execute([$f_bulan, $f_tahun]);
    $items = $stmt->fetchAll();
} catch (PDOException $e) {}

$total_nilai = array_sum(array_column($items, 'nilai'));
$total_kontrak = array_sum(array_column($items, 'nilai_kontrak_bumdes'));

// Ambil daftar semua pekerja untuk fitur autocomplete (datalist)
$pekerja_list = [];
try {
    $pekerja_list = $pdo->query("SELECT nama_pekerja FROM master_pekerja ORDER BY nama_pekerja ASC")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {}

// Ambil data formula untuk kalkulasi real-time
$formulas = [
    'trip_hk_dtcpo' => 0,
    'trip_insentip_dtcpo' => 0,
    'persenpph_dtcpo' => 0,
    'kontrak_dtcpo' => 0
];

try {
    $stmt = $pdo->query("SELECT formula_key, formula_value FROM formula_value");
    $formula_keys_to_fetch = ['trip_hk_dtcpo', 'trip_insentip_dtcpo', 'persenpph_dtcpo', 'kontrak_dtcpo'];
    $placeholders = implode(',', array_fill(0, count($formula_keys_to_fetch), '?'));
    $stmt = $pdo->prepare("SELECT formula_key, formula_value FROM formula_value WHERE formula_key IN ($placeholders)");
    $stmt->execute($formula_keys_to_fetch);
    while ($f = $stmt->fetch()) {
        $formulas[$f['formula_key']] = (float)$f['formula_value'];
    }
} catch (PDOException $e) {}
?>

<div class="container-fluid p-0">
    <div class="mb-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="pemasukan.php" class="text-decoration-none">Pemasukan</a></li>
                <li class="breadcrumb-item active">Fee DT CPO WSB</li>
            </ol>
        </nav>
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3">
            <span class="bg-success d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> 
            Fee DT CPO WSB
        </h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-bumdes overflow-hidden border-0 shadow-sm">
                <div class="card-header bg-dark text-white p-4">
                    <h3 class="h6 fw-black d-flex align-items-center gap-2 text-uppercase mb-0 tracking-widest">
                        <i data-lucide="plus-circle" class="text-success"></i> Input Transaksi
                    </h3>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="" method="POST" id="formPemasukan">
                        <input type="hidden" name="action" value="save">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Pekerja</label>
                            <input type="text" name="dibayarkan" id="pekerja_name" list="pekerja_datalist" class="form-control border-light bg-light" required autocomplete="off">
                            <datalist id="pekerja_datalist">
                                <?php foreach($pekerja_list as $nama_p): ?>
                                    <option value="<?php echo htmlspecialchars($nama_p); ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Status Unit</label>
                            <input type="text" name="status_unit" id="status_unit" class="form-control border-light bg-light">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Status SPK</label>
                            <input type="text" name="status_spk" id="status_spk" class="form-control border-light bg-light">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label fw-bold text-muted small text-uppercase">Bulan Periode</label>
                                <select name="bulan" class="form-select border-light bg-light" required>
                                    <?php foreach($months as $num => $name): ?>
                                        <option value="<?php echo $num; ?>" <?php echo date('n') == $num ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold text-muted small text-uppercase">Tahun</label>
                                <input type="number" name="tahun" value="<?php echo date('Y'); ?>" class="form-control border-light bg-light" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Trip HK</label>
                            <input type="number" name="trip_hk" id="trip_hk" class="form-control border-light bg-light" value="0">
                            <div id="calc_hk" class="small text-success fw-bold mt-1">Total HK: Rp 0</div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Trip Insentif Biasa</label>
                                <input type="number" name="trip_insentif_biasa" id="trip_insentif_biasa" class="form-control border-light bg-light" value="0">
                                <div id="calc_biasa" class="small text-success fw-bold mt-1">Rp 0</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Trip Insentif Libur</label>
                                <input type="number" name="trip_insentif_libur" id="trip_insentif_libur" class="form-control border-light bg-light" value="0">
                                <div id="calc_libur" class="small text-success fw-bold mt-1">Rp 0</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Potongan PPh</label>
                            <input type="hidden" name="pph_2" id="pph_2" value="0">
                            <div id="calc_pph_label" class="small text-danger fw-bold mt-1">Potongan: Rp 0</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Nilai Fee (Total Rp)</label>
                            <input type="hidden" name="nilai" id="total_nilai_fee" value="0">
                            <div id="total_nilai_fee_display" class="fw-bold text-dark h4 mb-0">Rp 0</div>
                            <div class="small text-muted italic mt-1">*Sudah dipotong PPh otomatis</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Nilai Kontrak BUMDes</label>
                            <input type="hidden" name="nilai_kontrak_bumdes" id="nilai_kontrak_bumdes" value="0">
                            <div id="calc_kontrak_display" class="fw-black text-success h3 mb-0">Rp 0</div>
                            <div id="calc_kontrak_info" class="small text-muted mt-1">Otomatis Terhitung (0%)</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Keterangan</label>
                            <select name="keterangan" class="form-select border-light bg-light" required>
                                <option value="Lunas">Lunas</option>
                                <option value="Belum Lunas">Belum Lunas</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-3 shadow fw-black text-white">SIMPAN DATA FEE CPO</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-bumdes overflow-hidden border-0 shadow-sm">
                <div class="card-header bg-light p-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest">Riwayat Fee CPO</h3>
                    <form action="" method="GET" class="d-flex gap-2">
                        <select name="f_bulan" class="form-select form-select-sm border-light shadow-sm">
                            <?php foreach($months as $num => $name): ?>
                                <option value="<?php echo $num; ?>" <?php echo $f_bulan == $num ? 'selected' : ''; ?>><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="f_tahun" value="<?php echo $f_tahun; ?>" class="form-control form-control-sm border-light shadow-sm" style="width: 85px;">
                        <button type="submit" class="btn btn-sm btn-dark px-3"><i data-lucide="search" style="width: 14px;"></i></button>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-uppercase small fw-black text-muted">Periode / Pekerja</th>
                                    <th class="py-3 text-uppercase small fw-black text-muted">Status Pembayaran</th>
                                    <th class="text-end py-3 text-uppercase small fw-black text-muted">Kontrak BUMDes</th>
                                    <th class="text-end pe-4 py-3 text-uppercase small fw-black text-muted">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($items)): ?>
                                    <tr><td colspan="3" class="text-center py-5 text-muted small">Belum ada data untuk periode ini.</td></tr>
                                <?php else: foreach($items as $row): ?>
                                    <tr class="border-top border-light">
                                        <td class="ps-4 py-3">
                                            <div class="fw-bold text-dark"><?php echo $months[$row['bulan']] . ' ' . $row['tahun']; ?></div>
                                            <div class="small text-muted">Pekerja: <?php echo htmlspecialchars($row['dibayarkan']); ?></div>
                                            <div class="small text-muted">Unit: <?php echo htmlspecialchars($row['status_unit'] ?? '-'); ?> | SPK: <?php echo htmlspecialchars($row['status_spk'] ?? '-'); ?></div>
                                        </td>
                                        <td class="py-3">
                                            <span class="badge rounded-pill <?php echo $row['keterangan'] === 'Lunas' ? 'bg-success' : 'bg-danger'; ?> badge-bumdes">
                                                <?php echo $row['keterangan']; ?>
                                            </span>
                                        </td>
                                        <td class="text-end py-3 fw-black text-success">
                                            Rp <?php echo number_format($row['nilai_kontrak_bumdes'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-end pe-4 py-3">
                                            <div class="d-flex justify-content-end gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-primary border-0 btn-detail" 
                                                        data-item='<?php echo json_encode($row); ?>' title="Lihat Rincian">
                                                    <i data-lucide="eye" style="width: 18px;"></i>
                                                </button>
                                                
                                                <?php if ($row['keterangan'] !== 'Lunas'): ?>
                                                <form action="" method="POST" class="d-inline lunas-form">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <button type="button" class="btn btn-sm btn-outline-success border-0 btn-set-lunas" title="Set Lunas">
                                                        <i data-lucide="check-circle" style="width: 18px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <form action="" method="POST" class="d-inline delete-form">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-delete" title="Hapus">
                                                        <i data-lucide="trash-2" style="width: 18px;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                            <?php if (!empty($items)): ?>
                            <tfoot class="bg-light fw-black">
                                <tr>
                                    <td colspan="2" class="ps-4 py-3 text-uppercase small text-muted text-end">Total Pendapatan (Kontrak BUMDes)</td>
                                    <td class="text-end py-3 text-success">Rp <?php echo number_format($total_kontrak, 0, ',', '.'); ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rincian Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-black tracking-tight">RINCIAN FEE CPO</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="detailContent">
                <!-- Content populated by JS -->
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary w-100 rounded-3 fw-bold" data-bs-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data Formula & Utility Functions (Dideklarasikan di awal agar tersedia untuk semua fungsi)
    const formulas = <?php echo json_encode($formulas); ?>;
    const months = <?php echo json_encode($months); ?>;

    function formatIDR(amount) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
    }

    // Validasi dan Konfirmasi Simpan
    const formPemasukan = document.getElementById('formPemasukan');
    formPemasukan.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const pekerja = document.getElementById('pekerja_name').value.trim();
        const tripHk = parseInt(document.getElementById('trip_hk').value) || 0;

        if (pekerja === "") {
            Swal.fire({ icon: 'warning', title: 'Data Belum Lengkap', text: 'Nama Pekerja wajib diisi!' });
            return;
        }
        
        if (tripHk <= 0) {
            Swal.fire({ icon: 'warning', title: 'Data Belum Lengkap', text: 'Trip HK harus diisi (minimal 1)!' });
            return;
        }

        Swal.fire({
            title: 'Simpan Transaksi?',
            text: "Pastikan data yang dimasukkan sudah sesuai.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) { formPemasukan.submit(); }
        });
    });

    // Konfirmasi Set Lunas
    document.querySelectorAll('.btn-set-lunas').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.lunas-form');
            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                text: "Ubah status transaksi ini menjadi LUNAS?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Lunas!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { form.submit(); }
            });
        });
    });

    // Konfirmasi Hapus
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: 'Hapus Data Fee CPO?',
                text: "Data akan dipindahkan ke folder sampah.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { form.submit(); }
            });
        });
    });

    // Detail Modal Handler
    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', function() {
            const data = JSON.parse(this.getAttribute('data-item'));
            
            let content = `
                <div class="mb-4 text-center">
                    <div class="text-muted small fw-bold text-uppercase tracking-widest">Pekerja</div>
                    <div class="h4 fw-black text-dark mb-0">${data.dibayarkan}</div>
                    <div class="badge bg-light text-muted border mt-1">${data.status_unit} | ${data.status_spk}</div>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <div class="small text-muted fw-bold">PERIODE</div>
                            <div class="fw-black">${months[data.bulan]} ${data.tahun}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <div class="small text-muted fw-bold">STATUS</div>
                            <div class="fw-black text-${data.keterangan === 'Lunas' ? 'success' : 'danger'}">${data.keterangan.toUpperCase()}</div>
                        </div>
                    </div>
                </div>
                <hr class="my-4 opacity-50">
                <div class="space-y-3">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Trip HK (${data.trip_hk})</span>
                        <span class="fw-bold text-dark">${formatIDR(data.trip_hk * formulas.trip_hk_dtcpo)}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Trip Insentif Biasa (${data.trip_insentif_biasa})</span>
                        <span class="fw-bold text-dark">${formatIDR(parseInt(data.trip_insentif_biasa) * formulas.trip_insentip_dtcpo)}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Trip Insentif Libur (${data.trip_insentif_libur})</span>
                        <span class="fw-bold text-dark">${formatIDR(parseInt(data.trip_insentif_libur) * formulas.trip_insentip_dtcpo)}</span>
                    </div>
                    <div class="d-flex justify-content-between text-danger">
                        <span>Potongan PPh (${formulas.persenpph_dtcpo}%)</span>
                        <span>- ${formatIDR(data.pph_2)}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted small">
                        <span>Nilai Fee Netto (Pekerja)</span>
                        <span class="fw-bold">${formatIDR(data.nilai)}</span>
                    </div>
                    <div class="d-flex justify-content-between pt-3 border-top mt-3 h5 mb-0">
                        <span class="fw-black">KONTRAK BUMDES (${formulas.kontrak_dtcpo}%)</span>
                        <span class="fw-black text-success">${formatIDR(data.nilai_kontrak_bumdes)}</span>
                    </div>
                </div>
            `;
            
            document.getElementById('detailContent').innerHTML = content;
            const myModal = new bootstrap.Modal(document.getElementById('modalDetail'));
            myModal.show();
        });
    });

    // Logika Autofill saat nama pekerja dipilih/diketik
    document.getElementById('pekerja_name').addEventListener('change', function() {
        const nama = this.value;
        if (!nama) return;

        fetch(`pemasukan_fee_cpo.php?get_info=pekerja&nama=${encodeURIComponent(nama)}`)
            .then(res => res.json())
            .then(data => {
                if (data.status_unit) document.getElementById('status_unit').value = data.status_unit;
                if (data.status_spk) document.getElementById('status_spk').value = data.status_spk;
            });
    });

    // Logika Kalkulasi Real-time berdasarkan Formula
    const tripHkInput = document.getElementById('trip_hk');
    const tripBiasaInput = document.getElementById('trip_insentif_biasa');
    const tripLiburInput = document.getElementById('trip_insentif_libur');
    
    const pphHiddenInput = document.getElementById('pph_2');
    const totalFeeInput = document.getElementById('total_nilai_fee');
    const totalFeeDisplay = document.getElementById('total_nilai_fee_display');
    const kontrakHiddenInput = document.getElementById('nilai_kontrak_bumdes');
    const kontrakDisplay = document.getElementById('calc_kontrak_display');

    function updateCalculations() {
        // Kalkulasi HK
        const hkVal = parseInt(tripHkInput.value) || 0;
        const totalHk = hkVal * (formulas.trip_hk_dtcpo || 0);
        document.getElementById('calc_hk').innerText = `Nominal HK: ${formatIDR(totalHk)}`;

        // Kalkulasi Insentif Biasa
        const biasaVal = parseInt(tripBiasaInput.value) || 0;
        const totalBiasa = biasaVal * (formulas.trip_insentip_dtcpo || 0);
        document.getElementById('calc_biasa').innerText = `Nominal: ${formatIDR(totalBiasa)}`;

        // Kalkulasi Insentif Libur
        const liburVal = parseInt(tripLiburInput.value) || 0;
        const totalLibur = liburVal * (formulas.trip_insentip_dtcpo || 0);
        document.getElementById('calc_libur').innerText = `Nominal: ${formatIDR(totalLibur)}`;

        // Kalkulasi PPh (Otomatis)
        // Rumus: (HK + Biasa + Libur) * (persen / 100)
        const persenPPh = formulas.persenpph_dtcpo || 0;
        const brutoPPh = totalHk + totalBiasa + totalLibur;
        const pphVal = brutoPPh * (persenPPh / 100);

        pphHiddenInput.value = pphVal.toFixed(2);
        document.getElementById('calc_pph_label').innerText = `Otomatis Terhitung (${persenPPh}%): ${formatIDR(pphVal)}`;

        // Update Total Nilai Fee (Netto)
        const finalNilai = brutoPPh - pphVal;
        const roundedNilai = Math.round(finalNilai);
        totalFeeInput.value = roundedNilai;
        totalFeeDisplay.innerText = formatIDR(roundedNilai);

        // Kalkulasi Kontrak BUMDes (Otomatis)
        // Rumus: Nilai Fee (Netto) * (persenKontrak / 100)
        const persenKontrak = formulas.kontrak_dtcpo || 0;
        const kontrakVal = roundedNilai * (persenKontrak / 100);
        kontrakHiddenInput.value = kontrakVal.toFixed(2);
        kontrakDisplay.innerText = formatIDR(kontrakVal);
        document.getElementById('calc_kontrak_info').innerText = `Otomatis Terhitung (${persenKontrak}%)`;
    }

    tripHkInput.addEventListener('input', updateCalculations);
    tripBiasaInput.addEventListener('input', updateCalculations);
    tripLiburInput.addEventListener('input', updateCalculations);
});
</script>

<style>
    .btn-success { background-color: #10b981; border-color: #10b981; }
    .btn-success:hover { background-color: #059669; border-color: #059669; color: white; }
    .text-success { color: #10b981 !important; }
</style>

<?php include 'footer.php'; ?>