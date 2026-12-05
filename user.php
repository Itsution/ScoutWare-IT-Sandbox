<?php
require_once './includes/auth.php';
requireAuth(['admin']);
require_once './config/connection.php';

$error = '';
$success = '';

if (isset($_GET['msg'])) {
    $messages = [
        'added' => 'Pengguna berhasil ditambahkan.',
        'updated' => 'Data pengguna berhasil diperbarui.',
        'deleted' => 'Pengguna berhasil dihapus.',
    ];
    $success = $messages[$_GET['msg']] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $nama = trim($_POST['nama_panjang'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $rawPassword = $_POST['password'] ?? '';
        $role = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';

        if ($nama === '' || $email === '' || $rawPassword === '') {
            $error = 'Nama lengkap, email, dan password wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } else {
            $stmtCheck = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
            mysqli_stmt_bind_param($stmtCheck, "s", $email);
            mysqli_stmt_execute($stmtCheck);
            mysqli_stmt_store_result($stmtCheck);
            $exists = mysqli_stmt_num_rows($stmtCheck) > 0;
            mysqli_stmt_close($stmtCheck);

            if ($exists) {
                $error = 'Email sudah digunakan oleh pengguna lain.';
            } else {
                $hash = password_hash($rawPassword, PASSWORD_DEFAULT);
                $stmtAdd = mysqli_prepare($conn, "INSERT INTO users (nama_panjang, email, password, role) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmtAdd, "ssss", $nama, $email, $hash, $role);
                if (mysqli_stmt_execute($stmtAdd)) {
                    mysqli_stmt_close($stmtAdd);
                    header("Location: user.php?msg=added");
                    exit;
                }
                $error = 'Gagal menambahkan pengguna.';
                mysqli_stmt_close($stmtAdd);
            }
        }
    } elseif ($action === 'edit') {
        $id = (int) ($_POST['id'] ?? 0);
        $nama = trim($_POST['nama_panjang'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $rawPassword = $_POST['password'] ?? '';
        $role = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';

        if ($id <= 0 || $nama === '' || $email === '') {
            $error = 'Nama lengkap dan email wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } else {
            $stmtCheck = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
            mysqli_stmt_bind_param($stmtCheck, "si", $email, $id);
            mysqli_stmt_execute($stmtCheck);
            mysqli_stmt_store_result($stmtCheck);
            $exists = mysqli_stmt_num_rows($stmtCheck) > 0;
            mysqli_stmt_close($stmtCheck);

            if ($exists) {
                $error = 'Email sudah digunakan oleh pengguna lain.';
            } else {
                if ($rawPassword !== '') {
                    $hash = password_hash($rawPassword, PASSWORD_DEFAULT);
                    $stmtUpd = mysqli_prepare($conn, "UPDATE users SET nama_panjang = ?, email = ?, password = ?, role = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmtUpd, "ssssi", $nama, $email, $hash, $role, $id);
                } else {
                    $stmtUpd = mysqli_prepare($conn, "UPDATE users SET nama_panjang = ?, email = ?, role = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmtUpd, "sssi", $nama, $email, $role, $id);
                }

                if (mysqli_stmt_execute($stmtUpd)) {
                    mysqli_stmt_close($stmtUpd);
                    header("Location: user.php?msg=updated");
                    exit;
                }
                $error = 'Gagal memperbarui data pengguna.';
                mysqli_stmt_close($stmtUpd);
            }
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
            $error = 'Akun yang sedang login tidak dapat dihapus.';
        } elseif ($id > 0) {
            $stmtRef1 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE id_user = ?");
            mysqli_stmt_bind_param($stmtRef1, "i", $id);
            mysqli_stmt_execute($stmtRef1);
            $cntPinjam = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtRef1))['total'] ?? 0);
            mysqli_stmt_close($stmtRef1);

            $stmtRef2 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM pemeliharaan WHERE id_user = ?");
            mysqli_stmt_bind_param($stmtRef2, "i", $id);
            mysqli_stmt_execute($stmtRef2);
            $cntMaint = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtRef2))['total'] ?? 0);
            mysqli_stmt_close($stmtRef2);

            if ($cntPinjam > 0 || $cntMaint > 0) {
                $error = 'Pengguna tidak dapat dihapus karena memiliki riwayat peminjaman atau pemeliharaan.';
            } else {
                $stmtDel = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
                mysqli_stmt_bind_param($stmtDel, "i", $id);
                if (mysqli_stmt_execute($stmtDel)) {
                    mysqli_stmt_close($stmtDel);
                    header("Location: user.php?msg=deleted");
                    exit;
                }
                $error = 'Gagal menghapus pengguna.';
                mysqli_stmt_close($stmtDel);
            }
        }
    }
}

$usersList = [];
$stmtList = mysqli_prepare($conn, "SELECT id, nama_panjang, email, role FROM users ORDER BY id DESC");
mysqli_stmt_execute($stmtList);
$resList = mysqli_stmt_get_result($stmtList);
while ($row = mysqli_fetch_assoc($resList)) {
    $usersList[] = $row;
}
mysqli_stmt_close($stmtList);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>User - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-header-flex">
                    <div class="page-title">
                        <h3>Manajemen Pengguna</h3>
                    </div>
                    <button type="button" class="btn" id="btnOpenAddUser">
                        <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
                    </button>
                </div>

                <?php if ($error !== '') : ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success !== '') : ?>
                    <div class="alert-success"><?= htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="box">
                    <h3>Daftar Pengguna Terdaftar</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($usersList)) : ?>
                                    <tr>
                                        <td colspan="5" class="empty-state">Belum ada pengguna terdaftar.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php $i = 1; ?>
                                    <?php foreach ($usersList as $user) : ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><strong><?= htmlspecialchars($user['nama_panjang']); ?></strong></td>
                                            <td><?= htmlspecialchars($user['email']); ?></td>
                                            <td>
                                                <span class="<?= $user['role'] === 'admin' ? 'badge-green' : 'badge-blue'; ?>">
                                                    <?= htmlspecialchars(ucfirst($user['role'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-cell">
                                                    <button type="button" class="btn btn-edit-user"
                                                        data-id="<?= (int) $user['id']; ?>"
                                                        data-nama="<?= htmlspecialchars($user['nama_panjang'], ENT_QUOTES); ?>"
                                                        data-email="<?= htmlspecialchars($user['email'], ENT_QUOTES); ?>"
                                                        data-role="<?= htmlspecialchars($user['role'], ENT_QUOTES); ?>">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="user.php" onsubmit="return confirm('Hapus pengguna ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?= (int) $user['id']; ?>">
                                                        <button type="submit" class="btn-hapus">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>

            <?php include './includes/footer.php'; ?>
        </div>
    </div>

    <!-- Modal Tambah User -->
    <div class="modal-overlay" id="modalAddUser" role="dialog" aria-modal="true">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Tambah Pengguna</h3>
                <button type="button" class="modal-close" data-close="modalAddUser">&times;</button>
            </div>
            <form method="POST" action="user.php">
                <input type="hidden" name="action" value="add">
                <div class="form-tambah">
                    <label for="addNamaUser">Nama Lengkap</label>
                    <input type="text" id="addNamaUser" name="nama_panjang" class="form-control" required>
                </div>
                <div class="form-tambah">
                    <label for="addEmailUser">Email</label>
                    <input type="email" id="addEmailUser" name="email" class="form-control" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-tambah">
                        <label for="addPassUser">Password</label>
                        <input type="password" id="addPassUser" name="password" class="form-control" required>
                    </div>
                    <div class="form-tambah">
                        <label for="addRoleUser">Role</label>
                        <select id="addRoleUser" name="role" class="form-control">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="modalAddUser">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit User -->
    <div class="modal-overlay" id="modalEditUser" role="dialog" aria-modal="true">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Edit Pengguna</h3>
                <button type="button" class="modal-close" data-close="modalEditUser">&times;</button>
            </div>
            <form method="POST" action="user.php">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editIdUser">
                <div class="form-tambah">
                    <label for="editNamaUser">Nama Lengkap</label>
                    <input type="text" id="editNamaUser" name="nama_panjang" class="form-control" required>
                </div>
                <div class="form-tambah">
                    <label for="editEmailUser">Email</label>
                    <input type="email" id="editEmailUser" name="email" class="form-control" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-tambah">
                        <label for="editPassUser">Password Baru (opsional)</label>
                        <input type="password" id="editPassUser" name="password" class="form-control"
                            placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div class="form-tambah">
                        <label for="editRoleUser">Role</label>
                        <select id="editRoleUser" name="role" class="form-control">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="modalEditUser">Batal</button>
                    <button type="submit" class="btn">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modalAdd = document.getElementById('modalAddUser');
            const modalEdit = document.getElementById('modalEditUser');

            document.getElementById('btnOpenAddUser').addEventListener('click', function () {
                modalAdd.classList.add('open');
            });

            document.querySelectorAll('.btn-edit-user').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('editIdUser').value = this.dataset.id;
                    document.getElementById('editNamaUser').value = this.dataset.nama;
                    document.getElementById('editEmailUser').value = this.dataset.email;
                    document.getElementById('editRoleUser').value = this.dataset.role;
                    document.getElementById('editPassUser').value = '';
                    modalEdit.classList.add('open');
                });
            });

            document.querySelectorAll('[data-close]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById(this.dataset.close).classList.remove('open');
                });
            });

            [modalAdd, modalEdit].forEach(function (m) {
                m.addEventListener('click', function (e) {
                    if (e.target === m) m.classList.remove('open');
                });
            });
        })();
    </script>
</body>

</html>
