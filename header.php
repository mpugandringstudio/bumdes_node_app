<?php

// Konfigurasi Inaktivitas (600 detik = 10 menit)
$timeout_duration = 600;

// Redirect to login page if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Cek Inaktivitas Sesi (Server-side)
// if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
//     // Sesi berakhir karena terlalu lama tidak ada interaksi
//     session_unset();
//     session_destroy();
//     header("Location: login.php?status=timeout");
//     exit;
// }

// Perbarui waktu aktivitas terakhir setiap kali halaman dimuat
$_SESSION['last_activity'] = time();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%234f46e5'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='central' text-anchor='middle' fill='white' font-family='sans-serif' font-weight='bold' font-size='60'%3EB%3C/text%3E%3C/svg%3E">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUMDes Digital - Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc;
        }
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: #0f172a;
            color: #fff;
            transition: all 0.3s;
            min-height: 100vh;
            z-index: 1000;
        }
        #sidebar.active {
            min-width: 80px;
            max-width: 80px;
            text-align: center;
        }
        #sidebar.active .sidebar-header h1 span:last-child,
        #sidebar.active .menu-text,
        #sidebar.active .user-details {
            display: none;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 0.75rem 1.25rem;
            border-radius: 0.75rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .sidebar-header {
            border-bottom: 1px solid #1e293b;
        }
        .user-profile {
            border-bottom: 1px solid #1e293b;
            padding-bottom: 1.5rem;
        }
        #sidebar.active .nav-link {
            justify-content: center;
        }
        .sidebar .nav-link:hover {
            background-color: #1e293b;
            color: white;
        }
        .sidebar .nav-link.active {
            background-color: #1e293b;
            color: #818cf8;
        }
        #content {
            width: 100%;
            min-height: 100vh;
            transition: all 0.3s;
            overflow-x: hidden;
        }
        .top-navbar {
            background: white;
            padding: 1rem 2rem;
        }
        .card-bumdes {
            border-radius: 1.25rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }
        .btn-indigo {
            background-color: #4f46e5;
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            border-radius: 0.75rem;
        }
        .btn-indigo:hover {
            background-color: #4338ca;
            color: white;
        }
        .text-indigo {
            color: #4f46e5;
        }
        .text-indigo-subtle {
            color: #e0e7ff;
        }
        .bg-indigo {
            background-color: #4f46e5;
        }
        .bg-indigo-subtle {
            background-color: #e0e7ff;
        }
        .badge-bumdes {
            padding: 0.35em 0.8em;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.65rem;
        }
        #sidebar.active .user-profile .d-flex {
            justify-content: center;
        }
        @media (max-width: 768px) {
            #sidebar { margin-left: -260px; }
            #sidebar.active { margin-left: 0; min-width: 260px; }
        }
    </style>
    <script>
        // Auto Logout di sisi Client jika tidak ada interaksi selama 10 menit
        // let idleTimer;
        // function resetIdleTimer() {
        //     clearTimeout(idleTimer);
        //     idleTimer = setTimeout(() => {
        //         window.location.href = 'logout.php';
        //     }, 600000); // 600,000 ms = 10 menit
        // }
        // // Dengarkan berbagai jenis interaksi pengguna
        // document.addEventListener('mousemove', resetIdleTimer);
        // document.addEventListener('keypress', resetIdleTimer);
        // document.addEventListener('click', resetIdleTimer);
        // document.addEventListener('scroll', resetIdleTimer);
        // resetIdleTimer();
    </script>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar shadow">
            <div class="sidebar-header p-4 mb-4 text-center text-md-start">
                <h1 class="h5 fw-black tracking-tighter mb-0 text-white">
                    <span class="p-1 bg-primary rounded text-white d-inline-block">
                         <i data-lucide="layout-dashboard" style="width: 20px; height: 20px;"></i>
                    </span>
                    <span class="logo-text">BUMDes <span class="text-primary">Digital</span></span>
                </h1>
            </div>
            <div class="user-profile px-4 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center border shadow-sm flex-shrink-0" style="width: 38px; height: 38px;">
                        <i data-lucide="user" class="text-primary" style="width: 18px; height: 18px;"></i>
                    </div>
                    <div class="user-details overflow-hidden">
                        <p class="mb-0 fw-bold small text-white text-truncate"><?php echo $_SESSION['username']; ?></p>
                        <p class="mb-0 text-muted" style="font-size: 10px;"><?php echo strtoupper($_SESSION['role']); ?></p>
                    </div>
                </div>
            </div>
            <div class="px-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                            <i data-lucide="home" style="width: 18px; height: 18px;"></i> <span class="menu-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'warehouse.php' ? 'active' : ''; ?>" href="warehouse.php">
                            <i data-lucide="package" style="width: 18px; height: 18px;"></i> <span class="menu-text">Gudang / Stok</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'armada.php' ? 'active' : ''; ?>" href="armada.php">
                            <i data-lucide="truck" style="width: 18px; height: 18px;"></i> <span class="menu-text">Armada</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'brilink.php' ? 'active' : ''; ?>" href="brilink.php">
                            <i data-lucide="credit-card" style="width: 18px; height: 18px;"></i> <span class="menu-text">BRILink</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pemasukan.php' ? 'active' : ''; ?>" href="pemasukan.php">
                            <i data-lucide="trending-up" style="width: 18px; height: 18px;"></i> <span class="menu-text">Pemasukan</span>
                        </a>
                    </li>
                    <?php if ($_SESSION['role'] === 'Admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" href="users.php">
                            <i data-lucide="users" style="width: 18px; height: 18px;"></i> <span class="menu-text">Manajemen User</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item mt-3 pt-3 border-top" style="border-color: #1e293b !important;">
                        <a class="nav-link text-danger" href="logout.php">
                            <i data-lucide="log-out" style="width: 18px; height: 18px;"></i> <span class="menu-text">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light top-navbar border-bottom mb-4">
                <div class="container-fluid p-0">
                    <button type="button" id="sidebarCollapse" class="btn btn-white border shadow-sm rounded-3">
                        <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
                    </button>
                </div>
            </nav>
            <main class="main-content pt-0 px-4">

<?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Berhasil!',
            text: 'Data telah berhasil disimpan ke dalam sistem.',
            icon: 'success',
            confirmButtonColor: '#4f46e5',
            confirmButtonText: 'OK'
        }).then(() => {
            const url = new URL(window.location);
            url.searchParams.delete('status');
            window.history.replaceState({}, document.title, url.pathname + url.search);
        });
    });
</script>
<?php endif; ?>
