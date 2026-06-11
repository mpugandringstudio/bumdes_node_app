<?php
include 'config.php';

// Handle Simpan Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $periode = $_POST['periode'];
    $tgl_diterima = $_POST['tgl_diterima'];
    $nominal = floatval($_POST['nominal']);
    $keterangan = $_POST['keterangan'];
    $user_created = $_SESSION['username']; // Mengambil Nama Lengkap user dari session

    try {
        $stmt = $pdo->prepare("INSERT INTO pemasukan_fee_bungkil (id, bulan, tahun, periode, tgl_diterima, nominal, keterangan, user_created) VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$bulan, $tahun, $periode, $tgl_diterima, $nominal, $keterangan, $user_created]);
        header("Location: pemasukan_fee_bungkil.php?status=success");
        exit;
    } catch (PDOException $e) {
        $error_msg = "Gagal menyimpan data: " . $e->getMessage();
    }
}

// Handle Soft Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = $_POST['id'];
    $user_deleted = $_SESSION['username'];
    $date_deleted = date('Y-m-d H:i:s');

    try {
        $stmt = $pdo->prepare("UPDATE pemasukan_fee_bungkil SET user_deleted = ?, date_deleted = ? WHERE id = ?");
        $stmt->execute([$user_deleted, $date_deleted, $id]);
        header("Location: pemasukan_fee_bungkil.php?status=success");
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

// Filter Logic
$f_bulan = isset($_GET['f_bulan']) ? (int)$_GET['f_bulan'] : (int)date('n');
$f_tahun = isset($_GET['f_tahun']) ? (int)$_GET['f_tahun'] : (int)date('Y');

// Ambil data berdasarkan filter
$items = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM pemasukan_fee_bungkil WHERE date_deleted IS NULL AND bulan = ? AND tahun = ? ORDER BY tgl_diterima DESC");
    $stmt->execute([$f_bulan, $f_tahun]);
    $items = $stmt->fetchAll();
} catch (PDOException $e) {}

// Hitung Total Nominal pada periode ini
$total_periode = array_sum(array_column($items, 'nominal'));
?>

<div class="container-fluid p-0">
    <div class="mb-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="pemasukan.php" class="text-decoration-none">Pemasukan</a></li>
                <li class="breadcrumb-item active">Fee Bungkil</li>
            </ol>
        </nav>
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3">
            <span class="bg-primary d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> 
            Pencatatan Fee Bungkil
        </h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-bumdes overflow-hidden border-0 shadow-sm">
                <div class="card-header bg-dark text-white p-4">
                    <h3 class="h6 fw-black d-flex align-items-center gap-2 text-uppercase mb-0 tracking-widest">
                        <i data-lucide="plus-circle" class="text-primary"></i> Input Data Baru
                    </h3>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="save">
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label fw-bold text-muted small text-uppercase">Bulan</label>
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
                            <label class="form-label fw-bold text-muted small text-uppercase">Periode Bungkil</label>
                            <input type="text" name="periode" class="form-control border-light bg-light" placeholder="Contoh: Minggu ke-1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Tanggal Diterima</label>
                            <input type="date" name="tgl_diterima" value="<?php echo date('Y-m-d'); ?>" class="form-control border-light bg-light" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Nominal Fee (Rp)</label>
                            <input type="number" name="nominal" class="form-control border-light bg-light fw-black text-indigo h4 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Keterangan</label>
                            <textarea name="keterangan" class="form-control border-light bg-light" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-indigo w-100 py-3 shadow fw-black">SIMPAN DATA</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-bumdes overflow-hidden border-0 shadow-sm">
                <div class="card-header bg-light p-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <h3 class="h6 fw-black text-uppercase text-muted mb-0 tracking-widest">Riwayat: <?php echo $months[$f_bulan] . ' ' . $f_tahun; ?></h3>
                    <form action="" method="GET" class="d-flex gap-2">
                        <select name="f_bulan" class="form-select form-select-sm border-light shadow-sm" style="min-width: 130px;">
                            <?php foreach($months as $num => $name): ?>
                                <option value="<?php echo $num; ?>" <?php echo $f_bulan == $num ? 'selected' : ''; ?>><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="f_tahun" value="<?php echo $f_tahun; ?>" class="form-control form-control-sm border-light shadow-sm" style="width: 85px;">
                        <button type="submit" class="btn btn-sm btn-indigo px-3">
                            <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                        </button>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-uppercase small fw-black text-muted">Bulan/Tahun</th>
                                    <th class="py-3 text-uppercase small fw-black text-muted">Periode</th>
                                    <th class="py-3 text-uppercase small fw-black text-muted">Tgl Terima</th>
                                    <th class="py-3 text-uppercase small fw-black text-muted">Operator</th>
                                    <th class="text-end pe-4 py-3 text-uppercase small fw-black text-muted">Nominal</th>
                                    <th class="text-end pe-4 py-3 text-uppercase small fw-black text-muted">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($items)): ?>
                                    <tr><td colspan="6" class="text-center py-5 text-muted small">Tidak ada data ditemukan untuk periode ini.</td></tr>
                                <?php else: foreach($items as $row): ?>
                                    <tr class="border-top border-light">
                                        <td class="ps-4 py-3">
                                            <div class="fw-bold text-dark"><?php echo $months[$row['bulan']] . ' ' . $row['tahun']; ?></div>
                                        </td>
                                        <td class="py-3 text-muted small"><?php echo $row['periode']; ?></td>
                                        <td class="py-3 text-muted small"><?php echo date('d/m/Y', strtotime($row['tgl_diterima'])); ?></td>
                                        <td class="py-3">
                                            <span class="badge bg-light text-dark border fw-normal"><?php echo htmlspecialchars($row['user_created'] ?? '-'); ?></span>
                                        </td>
                                        <td class="text-end pe-4 py-3 fw-black text-success">
                                            Rp <?php echo number_format($row['nominal'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-end pe-4 py-3">
                                            <form action="" method="POST" class="d-inline delete-form">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-delete" title="Hapus Data"><i data-lucide="trash-2" style="width: 16px; height: 16px;"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                            <?php if (!empty($items)): ?>
                            <tfoot class="bg-light fw-black">
                                <tr>
                                    <td colspan="4" class="ps-4 py-3 text-uppercase small text-muted">Total Penerimaan Periode Ini</td>
                                    <td class="text-end pe-4 py-3 text-indigo">Rp <?php echo number_format($total_periode, 0, ',', '.'); ?></td>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data ini akan dihapus dari riwayat aktif!",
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
});
</script>

<?php include 'footer.php'; ?>
```