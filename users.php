<?php
include 'config.php';

// Proteksi halaman: Hanya admin yang boleh masuk
if ($_SESSION['role'] !== 'Admin') {
    header("Location: index.php");
    exit;
}

// Handle Simpan/Edit User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $full_name = $_POST['full_name'];
    $username  = $_POST['username'];
    $role      = $_POST['role'];
    $status    = $_POST['status'];

    if ($_POST['action'] === 'add') {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (id, username, password, full_name, role, status) VALUES (UUID(), ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $password, $full_name, $role, $status]);
    } elseif ($_POST['action'] === 'edit') {
        $id = $_POST['user_id'];
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET full_name=?, username=?, role=?, status=?, password=? WHERE id=?");
            $stmt->execute([$full_name, $username, $role, $status, $password, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name=?, username=?, role=?, status=? WHERE id=?");
            $stmt->execute([$full_name, $username, $role, $status, $id]);
        }
    }
    header("Location: users.php?status=success");
    exit;
}

include 'header.php';

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="h3 fw-black text-dark mb-0 d-flex align-items-center gap-3">
            <span class="bg-primary d-inline-block rounded-pill" style="width: 8px; height: 32px;"></span> 
            Manajemen Pengguna
        </h2>
        <button class="btn btn-indigo shadow px-4 py-2" data-bs-toggle="modal" data-bs-target="#userModal" onclick="resetForm()">
            <i data-lucide="plus" style="width: 18px; height: 18px;"></i> TAMBAH USER
        </button>
    </div>

    <div class="card card-bumdes overflow-hidden shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase small fw-black text-muted">Nama Lengkap</th>
                        <th class="py-3 text-uppercase small fw-black text-muted">Username</th>
                        <th class="py-3 text-uppercase small fw-black text-muted">Hak Akses</th>
                        <th class="py-3 text-uppercase small fw-black text-muted">Status</th>
                        <th class="text-end pe-4 py-3 text-uppercase small fw-black text-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr class="border-top border-light">
                        <td class="ps-4 fw-bold"><?php echo $u['full_name']; ?></td>
                        <td><code><?php echo $u['username']; ?></code></td>
                        <td><span class="badge bg-light text-primary border border-primary-subtle px-3"><?php echo $u['role']; ?></span></td>
                        <td>
                            <span class="badge rounded-pill <?php echo $u['status'] === 'Active' ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $u['status']; ?>
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-primary" onclick='editUser(<?php echo json_encode($u); ?>)'>
                                <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal User -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-black" id="modalTitle">TAMBAH USER BARU</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="users.php" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="user_id" id="userId">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                        <input type="text" name="full_name" id="fullName" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">USERNAME</label>
                        <input type="text" name="username" id="userName" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">PASSWORD</label>
                        <input type="password" name="password" id="userPass" class="form-control rounded-3" placeholder="Isi hanya jika ingin ganti">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">HAK AKSES</label>
                            <select name="role" id="userRole" class="form-select rounded-3" required>
                                <option value="Admin">Admin</option>
                                <option value="Operator Gudang">Operator Gudang</option>
                                <option value="Operator Armada">Operator Armada</option>
                                <option value="Kasir BRILink">Kasir BRILink</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">STATUS</label>
                            <select name="status" id="userStatus" class="form-select rounded-3" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive (Nonaktif)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-indigo w-100 py-2 shadow">SIMPAN DATA PENGGUNA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('modalTitle').innerText = 'TAMBAH USER BARU';
    document.getElementById('userId').value = '';
    document.getElementById('fullName').value = '';
    document.getElementById('userName').value = '';
    document.getElementById('userPass').required = true;
    document.getElementById('userRole').value = 'Operator Gudang';
    document.getElementById('userStatus').value = 'Active';
}

function editUser(user) {
    document.getElementById('formAction').value = 'edit';
    document.getElementById('modalTitle').innerText = 'EDIT USER: ' + user.username;
    document.getElementById('userId').value = user.id;
    document.getElementById('fullName').value = user.full_name;
    document.getElementById('userName').value = user.username;
    document.getElementById('userPass').required = false;
    document.getElementById('userRole').value = user.role;
    document.getElementById('userStatus').value = user.status;
    
    var myModal = new bootstrap.Modal(document.getElementById('userModal'));
    myModal.show();
}
</script>

<?php include 'footer.php'; ?>