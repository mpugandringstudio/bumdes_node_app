<?php
include 'config.php';
include 'header.php';
?>

<div class="container-fluid p-0">
    <div class="d-flex align-items-center mb-5">
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3">
            <span class="bg-primary d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> 
            Submenu Pemasukan
        </h2>
    </div>

    <!-- Submenu Grid -->
    <div class="row g-4">
        <?php
        $submenus = [
            ['title' => 'Fee Bungkil', 'icon' => 'pie-chart', 'color' => 'text-primary', 'link' => 'pemasukan_fee_bungkil.php'],
            ['title' => 'Fee DT CPO WSB', 'icon' => 'truck', 'color' => 'text-success', 'link' => 'pemasukan_fee_cpo.php'],
            ['title' => 'Fee DT Limbah/Sampah Pabrik WSB', 'icon' => 'trash-2', 'color' => 'text-danger', 'link' => 'pemasukan_fee_unit.php?type=LIMBAH'],
            ['title' => 'Fee Unit Rental Kecil AD', 'icon' => 'car', 'color' => 'text-warning', 'link' => 'pemasukan_fee_rental.php?type=AD'],
            ['title' => 'Fee DT Jangkos HRN', 'icon' => 'package', 'color' => 'text-info', 'link' => 'pemasukan_fee_unit.php?type=JANGKOS'],
            ['title' => 'Fee Unit Rental Kecil WSB', 'icon' => 'car', 'color' => 'text-indigo', 'link' => 'pemasukan_fee_rental.php?type=WSB'],
            ['title' => 'Fee DT Kernel BCK', 'icon' => 'box', 'color' => 'text-secondary', 'link' => 'pemasukan_fee_unit.php?type=KERNEL'],
            ['title' => 'Penyertaan Modal dari Desa', 'icon' => 'landmark', 'color' => 'text-dark', 'link' => '#'],
        ];

        foreach ($submenus as $menu):
        ?>
        <div class="col-md-6 col-lg-3">
            <a href="<?php echo $menu['link']; ?>" class="text-decoration-none">
                <div class="card card-bumdes h-100 border-0 shadow-sm transition-all hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="rounded-4 <?php echo str_replace('text', 'bg', $menu['color']); ?>-subtle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 56px; height: 56px;">
                            <i data-lucide="<?php echo $menu['icon']; ?>" class="<?php echo $menu['color']; ?>" style="width: 28px; height: 28px;"></i>
                        </div>
                        <h3 class="h6 fw-black text-dark text-uppercase tracking-tight mb-0" style="font-size: 0.8rem;">
                            <?php echo $menu['title']; ?>
                        </h3>
                    </div>
                    <div class="card-footer bg-light border-0 py-2 text-center">
                        <span class="text-muted small fw-bold text-uppercase tracking-widest" style="font-size: 0.6rem;">Buka Modul <i data-lucide="chevron-right" class="d-inline-block" style="width: 10px; height: 10px;"></i></span>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .hover-lift {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .bg-primary-subtle { background-color: #e0e7ff !important; }
    .bg-success-subtle { background-color: #dcfce7 !important; }
    .bg-danger-subtle { background-color: #fee2e2 !important; }
    .bg-warning-subtle { background-color: #fef3c7 !important; }
    .bg-info-subtle { background-color: #e0f2fe !important; }
    .bg-indigo-subtle { background-color: #e0e7ff !important; }
    .bg-secondary-subtle { background-color: #f1f5f9 !important; }
    .bg-dark-subtle { background-color: #e2e8f0 !important; }
</style>

<?php include 'footer.php'; ?>