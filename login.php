<?php
// Aktifkan pelaporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php'; // Include config.php to start session and get credentials

// Redirect if already logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php");
    exit;
}

$error_message = '';

// Cek jika dialihkan karena sesi habis (timeout)
if (isset($_GET['status']) && $_GET['status'] === 'timeout') {
    $error_message = 'Sesi Anda telah berakhir karena tidak ada aktivitas selama 10 menit.';
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            if ($user['status'] !== 'Active') {
                $error_message = 'Akun Anda dinonaktifkan. Hubungi Administrator.';
            } elseif (password_verify($password, $user['password'])) {
                // Login Berhasil
                $_SESSION['loggedin'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time(); // Catat waktu login awal
                header("Location: index.php");
                exit;
            } else {
                $error_message = 'Password yang Anda masukkan salah.';
            }
        } else {
            $error_message = 'Username "' . htmlspecialchars($username) . '" tidak ditemukan.';
        }
    } catch (PDOException $e) {
        $error_message = 'Terjadi kesalahan database: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BUMDes Digital Wahau Sejahtera Bersama</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            border-radius: 1.25rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            background-color: white;
        }
        .btn-indigo {
            background-color: #4f46e5;
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            border-radius: 0.75rem;
            border: none;
        }
        .btn-indigo:hover {
            background-color: #4338ca;
            color: white;
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="text-center mb-4">
            <h1 class="h4 fw-black tracking-tighter mb-2">
                <span class="p-1 bg-primary rounded text-white d-inline-block">
                     <i data-lucide="layout-dashboard" style="width: 20px; height: 20px;"></i>
                </span>
                BUMDes <span class="text-primary">Digital</span>
            </h1>
            <p class="text-muted fw-semibold">Wahau Sejahtera Bersama</p>
        </div>
        <h2 class="h5 fw-bold text-center mb-4">Login ke Dashboard</h2>
        <?php if ($error_message): ?>
            <div class="alert alert-danger text-center small" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label fw-bold small text-muted">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label fw-bold small text-muted">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-indigo w-100">LOGIN</button>
        </form>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>