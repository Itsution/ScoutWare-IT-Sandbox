<?php
require_once './includes/auth.php';
requireAuth(['admin']);
require_once './config/connection.php';

$error = '';
$success = '';

if (isset($_GET['msg'])) {
    $messages = [
        'added' => 'Kategori berhasil ditambahkan.',
        'updated' => 'Kategori berhasil diperbarui.',
        'deleted' => 'Kategori berhasil dihapus.',
    ];
    $success = $messages[$_GET['msg']] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $nama = trim($_POST['nama_kategori'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');

        if ($nama === '') {
            $error = 'Nama kategori wajib diisi.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $nama, $keterangan);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: kategori.php?msg=added");
                exit;
            }
            $error = 'Gagal menambahkan kategori.';
            mysqli_stmt_close($stmt);
        }
    } elseif ($action === 'edit') {
        $id = (int) ($_POST['id_kategori'] ?? 0);
        $nama = trim($_POST['nama_kategori'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');

        if ($id <= 0 || $nama === '') {
            $error = 'Data kategori tidak valid.';
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $keterangan, $id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: kategori.php?msg=updated");
                exit;
            }
            $error = 'Gagal memperbarui kategori.';
            mysqli_stmt_close($stmt);
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id_kategori'] ?? 0);
        if ($id > 0) {
            $stmtCheck = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM aset WHERE id_kategori = ?");
            mysqli_stmt_bind_param($stmtCheck, "i", $id);
            mysqli_stmt_execute($stmtCheck);
            $rowCheck = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCheck));
            mysqli_stmt_close($stmtCheck);

            if (($rowCheck['total'] ?? 0) > 0) {
                $error = 'Kategori tidak dapat dihapus karena masih digunakan oleh data perangkat.';
            } else {
                $stmtDel = mysqli_prepare($conn, "DELETE FROM kategori WHERE id_kategori = ?");
                mysqli_stmt_bind_param($stmtDel, "i", $id);
                if (mysqli_stmt_execute($stmtDel)) {
                    mysqli_stmt_close($stmtDel);
                    header("Location: kategori.php?msg=deleted");
                    exit;
                }
                $error = 'Gagal menghapus kategori.';
                mysqli_stmt_close($stmtDel);
            }
        }
    }
}

$kategoriList = [];
$stmtList = mysqli_prepare($conn, "SELECT id_kategori, nama_kategori, keterangan FROM kategori ORDER BY id_kategori DESC");
mysqli_stmt_execute($stmtList);
$resList = mysqli_stmt_get_result($stmtList);
while ($row = mysqli_fetch_assoc($resList)) {
    $kategoriList[] = $row;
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
    <title>Kategori - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-title">
                    <h3>Kategori</h3>
                </div>

                <?php if ($error !== '') : ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success !== '') : ?>
                    <div class="alert-success"><?= htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="box">
                    <h3>Tambah Kategori Baru</h3>
                    <form action="kategori.php" method="post">
                        <input type="hidden" name="action" value="add">
                        <div class="form-tambah">
                            <label for="namaKategori">Nama Kategori</label>
                            <input type="text" id="namaKategori" name="nama_kategori" class="form-control" required
                                placeholder="Contoh: Laptop, Router, Switch">
                        </div>
                        <div class="form-tambah">
                            <label for="keteranganKategori">Keterangan</label>
                            <input type="text" id="keteranganKategori" name="keterangan" class="form-control"
                                placeholder="Deskripsi singkat kategori perangkat">
                        </div>
                        <button type="submit" class="btn">Tambah Kategori</button>
                    </form>
                </div>

                <div class="box">
                    <h3>Kategori Perangkat</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Kategori</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($kategoriList)) : ?>
                                    <tr>
                                        <td colspan="4" class="empty-state">Belum ada data kategori.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($kategoriList as $kat) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><strong><?= htmlspecialchars($kat['nama_kategori']); ?></strong></td>
                                            <td><?= htmlspecialchars($kat['keterangan'] ?? '-'); ?></td>
                                            <td>
                                                <div class="action-cell">
                                                    <button type="button" class="btn btn-edit-kat"
                                                        data-id="<?= (int) $kat['id_kategori']; ?>"
                                                        data-nama="<?= htmlspecialchars($kat['nama_kategori'], ENT_QUOTES); ?>"
                                                        data-ket="<?= htmlspecialchars($kat['keterangan'] ?? '', ENT_QUOTES); ?>">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="kategori.php" onsubmit="return confirm('Hapus kategori ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id_kategori" value="<?= (int) $kat['id_kategori']; ?>">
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

    <div class="modal-overlay" id="modalEditKat" role="dialog" aria-modal="true">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Edit Kategori</h3>
                <button type="button" class="modal-close" id="closeEditKat">&times;</button>
            </div>
            <form method="POST" action="kategori.php">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id_kategori" id="editIdKat">
                <div class="form-tambah">
                    <label for="editNamaKat">Nama Kategori</label>
                    <input type="text" id="editNamaKat" name="nama_kategori" class="form-control" required>
                </div>
                <div class="form-tambah">
                    <label for="editKetKat">Keterangan</label>
                    <input type="text" id="editKetKat" name="keterangan" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelEditKat">Batal</button>
                    <button type="submit" class="btn">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('modalEditKat');
            const closeBtn = document.getElementById('closeEditKat');
            const cancelBtn = document.getElementById('cancelEditKat');

            document.querySelectorAll('.btn-edit-kat').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('editIdKat').value = this.dataset.id;
                    document.getElementById('editNamaKat').value = this.dataset.nama;
                    document.getElementById('editKetKat').value = this.dataset.ket;
                    modal.classList.add('open');
                });
            });

            function closeModal() {
                modal.classList.remove('open');
            }
            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
        })();
    </script>
</body>

</html>
