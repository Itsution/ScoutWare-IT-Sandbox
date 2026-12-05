<?php
require_once './includes/auth.php';
requireAuth(['admin']);
require_once './config/connection.php';

$error = '';
$success = '';

if (isset($_GET['msg'])) {
    $messages = [
        'added' => 'Lokasi berhasil ditambahkan.',
        'updated' => 'Lokasi berhasil diperbarui.',
        'deleted' => 'Lokasi berhasil dihapus.',
    ];
    $success = $messages[$_GET['msg']] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $nama = trim($_POST['nama_lokasi'] ?? '');
        $pj = trim($_POST['penanggung_jawab'] ?? '');

        if ($nama === '' || $pj === '') {
            $error = 'Nama lokasi dan penanggung jawab wajib diisi.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO lokasi (nama_lokasi, penanggung_jawab) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $nama, $pj);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: lokasi.php?msg=added");
                exit;
            }
            $error = 'Gagal menambahkan lokasi.';
            mysqli_stmt_close($stmt);
        }
    } elseif ($action === 'edit') {
        $id = (int) ($_POST['id_lokasi'] ?? 0);
        $nama = trim($_POST['nama_lokasi'] ?? '');
        $pj = trim($_POST['penanggung_jawab'] ?? '');

        if ($id <= 0 || $nama === '' || $pj === '') {
            $error = 'Data lokasi tidak valid.';
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE lokasi SET nama_lokasi = ?, penanggung_jawab = ? WHERE id_lokasi = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $pj, $id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: lokasi.php?msg=updated");
                exit;
            }
            $error = 'Gagal memperbarui lokasi.';
            mysqli_stmt_close($stmt);
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id_lokasi'] ?? 0);
        if ($id > 0) {
            $stmtCheck = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM aset WHERE id_lokasi = ?");
            mysqli_stmt_bind_param($stmtCheck, "i", $id);
            mysqli_stmt_execute($stmtCheck);
            $rowCheck = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCheck));
            mysqli_stmt_close($stmtCheck);

            if (($rowCheck['total'] ?? 0) > 0) {
                $error = 'Lokasi tidak dapat dihapus karena masih digunakan oleh data perangkat.';
            } else {
                $stmtDel = mysqli_prepare($conn, "DELETE FROM lokasi WHERE id_lokasi = ?");
                mysqli_stmt_bind_param($stmtDel, "i", $id);
                if (mysqli_stmt_execute($stmtDel)) {
                    mysqli_stmt_close($stmtDel);
                    header("Location: lokasi.php?msg=deleted");
                    exit;
                }
                $error = 'Gagal menghapus lokasi.';
                mysqli_stmt_close($stmtDel);
            }
        }
    }
}

$lokasiList = [];
$stmtList = mysqli_prepare($conn, "SELECT id_lokasi, nama_lokasi, penanggung_jawab FROM lokasi ORDER BY id_lokasi DESC");
mysqli_stmt_execute($stmtList);
$resList = mysqli_stmt_get_result($stmtList);
while ($row = mysqli_fetch_assoc($resList)) {
    $lokasiList[] = $row;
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
    <title>Lokasi - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-title">
                    <h3>Lokasi</h3>
                </div>

                <?php if ($error !== '') : ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success !== '') : ?>
                    <div class="alert-success"><?= htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="box">
                    <h3>Tambah Lokasi Baru</h3>
                    <form action="lokasi.php" method="post">
                        <input type="hidden" name="action" value="add">
                        <div class="form-tambah">
                            <label for="namaLokasi">Nama Lokasi</label>
                            <input type="text" id="namaLokasi" name="nama_lokasi" class="form-control" required
                                placeholder="Contoh: Ruang Lab Lt. 2, Ruang Server">
                        </div>
                        <div class="form-tambah">
                            <label for="penanggungJawab">Penanggung Jawab</label>
                            <input type="text" id="penanggungJawab" name="penanggung_jawab" class="form-control" required
                                placeholder="Nama penanggung jawab ruangan">
                        </div>
                        <button type="submit" class="btn">Tambah Lokasi</button>
                    </form>
                </div>

                <div class="box">
                    <h3>Lokasi Perangkat TI &amp; Jaringan</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Lokasi</th>
                                    <th>Penanggung Jawab</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($lokasiList)) : ?>
                                    <tr>
                                        <td colspan="4" class="empty-state">Belum ada data lokasi.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($lokasiList as $lok) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><strong><?= htmlspecialchars($lok['nama_lokasi']); ?></strong></td>
                                            <td><?= htmlspecialchars($lok['penanggung_jawab']); ?></td>
                                            <td>
                                                <div class="action-cell">
                                                    <button type="button" class="btn btn-edit-lok"
                                                        data-id="<?= (int) $lok['id_lokasi']; ?>"
                                                        data-nama="<?= htmlspecialchars($lok['nama_lokasi'], ENT_QUOTES); ?>"
                                                        data-pj="<?= htmlspecialchars($lok['penanggung_jawab'], ENT_QUOTES); ?>">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="lokasi.php" onsubmit="return confirm('Hapus lokasi ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id_lokasi" value="<?= (int) $lok['id_lokasi']; ?>">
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

    <div class="modal-overlay" id="modalEditLok" role="dialog" aria-modal="true">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Edit Lokasi</h3>
                <button type="button" class="modal-close" id="closeEditLok">&times;</button>
            </div>
            <form method="POST" action="lokasi.php">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id_lokasi" id="editIdLok">
                <div class="form-tambah">
                    <label for="editNamaLok">Nama Lokasi</label>
                    <input type="text" id="editNamaLok" name="nama_lokasi" class="form-control" required>
                </div>
                <div class="form-tambah">
                    <label for="editPjLok">Penanggung Jawab</label>
                    <input type="text" id="editPjLok" name="penanggung_jawab" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelEditLok">Batal</button>
                    <button type="submit" class="btn">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('modalEditLok');
            const closeBtn = document.getElementById('closeEditLok');
            const cancelBtn = document.getElementById('cancelEditLok');

            document.querySelectorAll('.btn-edit-lok').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('editIdLok').value = this.dataset.id;
                    document.getElementById('editNamaLok').value = this.dataset.nama;
                    document.getElementById('editPjLok').value = this.dataset.pj;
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
