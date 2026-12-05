<?php
require_once './includes/auth.php';
requireAuth(['admin']);
require_once './config/connection.php';
require_once './includes/helpers.php';

/** @var mysqli $conn */

$error = '';
$success = '';

if (isset($_GET['msg'])) {
    $messages = [
        'added' => 'Catatan pemeliharaan berhasil ditambahkan dan status perangkat diperbarui.',
        'updated' => 'Catatan pemeliharaan berhasil diperbarui.',
        'deleted' => 'Catatan pemeliharaan berhasil dihapus.',
    ];
    $success = $messages[$_GET['msg']] ?? '';
}

$allowedStatus = ['menunggu', 'diproses', 'selesai'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $idAset = (int) ($_POST['id_aset'] ?? 0);
        $idUser = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
        $tglLapor = trim($_POST['tgl_lapor'] ?? date('Y-m-d'));
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $tindakan = trim($_POST['tindakan'] ?? '');
        $biayaServis = (float) ($_POST['biaya_servis'] ?? 0);
        $statusPerbaikan = $_POST['status_perbaikan'] ?? 'menunggu';

        if ($idAset <= 0 || $deskripsi === '' || !in_array($statusPerbaikan, $allowedStatus, true)) {
            $error = 'Perangkat, deskripsi kerusakan, dan status perbaikan wajib diisi dengan benar.';
        } else {
            // Validasi bahwa perangkat berstatus 'tersedia' dan tidak sedang diajukan/dipinjam
            $stmtCek = mysqli_prepare(
                $conn,
                "SELECT a.status_aset,
                        (SELECT COUNT(*) FROM peminjaman p
                         WHERE p.id_aset = a.id_aset AND p.status IN ('pending', 'disetujui')) AS sedang_dipinjam
                 FROM aset a
                 WHERE a.id_aset = ?
                 LIMIT 1"
            );
            mysqli_stmt_bind_param($stmtCek, "i", $idAset);
            mysqli_stmt_execute($stmtCek);
            $asetData = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCek));
            mysqli_stmt_close($stmtCek);

            if (!$asetData) {
                $error = 'Perangkat tidak ditemukan.';
            } elseif ($asetData['status_aset'] !== 'tersedia' || (int) $asetData['sedang_dipinjam'] > 0) {
                $error = 'Perangkat tidak dapat masuk maintenance karena sedang dipinjam, sudah dalam perbaikan, atau afkir.';
            } else {
                mysqli_begin_transaction($conn);
                try {
                    $stmtIns = mysqli_prepare($conn, "INSERT INTO pemeliharaan (id_aset, id_user, tgl_lapor, deskripsi, tindakan, biaya_servis, status_perbaikan) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmtIns, "iisssds", $idAset, $idUser, $tglLapor, $deskripsi, $tindakan, $biayaServis, $statusPerbaikan);
                    mysqli_stmt_execute($stmtIns);
                    mysqli_stmt_close($stmtIns);

                    $newAsetStatus = ($statusPerbaikan === 'selesai') ? 'tersedia' : 'maintenance';
                    $stmtAset = mysqli_prepare($conn, "UPDATE aset SET status_aset = ? WHERE id_aset = ?");
                    mysqli_stmt_bind_param($stmtAset, "si", $newAsetStatus, $idAset);
                    mysqli_stmt_execute($stmtAset);
                    mysqli_stmt_close($stmtAset);

                    mysqli_commit($conn);
                    header("Location: maintenance.php?msg=added");
                    exit;
                } catch (Throwable $e) {
                    mysqli_rollback($conn);
                    $error = 'Gagal menyimpan catatan pemeliharaan.';
                }
            }
        }
    } elseif ($action === 'edit') {
        $idPemeliharaan = (int) ($_POST['id_pemeliharaan'] ?? 0);
        $tglLapor = trim($_POST['tgl_lapor'] ?? date('Y-m-d'));
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $tindakan = trim($_POST['tindakan'] ?? '');
        $biayaServis = (float) ($_POST['biaya_servis'] ?? 0);
        $statusPerbaikan = $_POST['status_perbaikan'] ?? 'menunggu';

        if ($idPemeliharaan <= 0 || $deskripsi === '' || !in_array($statusPerbaikan, $allowedStatus, true)) {
            $error = 'Data pemeliharaan tidak valid.';
        } else {
            $stmtFind = mysqli_prepare($conn, "SELECT id_aset FROM pemeliharaan WHERE id_pemeliharaan = ?");
            mysqli_stmt_bind_param($stmtFind, "i", $idPemeliharaan);
            mysqli_stmt_execute($stmtFind);
            $rowFind = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtFind));
            mysqli_stmt_close($stmtFind);

            if (!$rowFind) {
                $error = 'Catatan pemeliharaan tidak ditemukan.';
            } else {
                $idAset = (int) $rowFind['id_aset'];
                mysqli_begin_transaction($conn);
                try {
                    $stmtUpd = mysqli_prepare($conn, "UPDATE pemeliharaan SET tgl_lapor = ?, deskripsi = ?, tindakan = ?, biaya_servis = ?, status_perbaikan = ? WHERE id_pemeliharaan = ?");
                    mysqli_stmt_bind_param($stmtUpd, "sssdsi", $tglLapor, $deskripsi, $tindakan, $biayaServis, $statusPerbaikan, $idPemeliharaan);
                    mysqli_stmt_execute($stmtUpd);
                    mysqli_stmt_close($stmtUpd);

                    $newAsetStatus = ($statusPerbaikan === 'selesai') ? 'tersedia' : 'maintenance';
                    $stmtAset = mysqli_prepare($conn, "UPDATE aset SET status_aset = ? WHERE id_aset = ?");
                    mysqli_stmt_bind_param($stmtAset, "si", $newAsetStatus, $idAset);
                    mysqli_stmt_execute($stmtAset);
                    mysqli_stmt_close($stmtAset);

                    mysqli_commit($conn);
                    header("Location: maintenance.php?msg=updated");
                    exit;
                } catch (Throwable $e) {
                    mysqli_rollback($conn);
                    $error = 'Gagal memperbarui catatan pemeliharaan.';
                }
            }
        }
    } elseif ($action === 'delete') {
        $idPemeliharaan = (int) ($_POST['id_pemeliharaan'] ?? 0);
        if ($idPemeliharaan > 0) {
            $stmtFind = mysqli_prepare($conn, "SELECT id_aset, status_perbaikan FROM pemeliharaan WHERE id_pemeliharaan = ?");
            mysqli_stmt_bind_param($stmtFind, "i", $idPemeliharaan);
            mysqli_stmt_execute($stmtFind);
            $rowFind = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtFind));
            mysqli_stmt_close($stmtFind);

            if ($rowFind) {
                $idAset = (int) $rowFind['id_aset'];
                mysqli_begin_transaction($conn);
                try {
                    $stmtDel = mysqli_prepare($conn, "DELETE FROM pemeliharaan WHERE id_pemeliharaan = ?");
                    mysqli_stmt_bind_param($stmtDel, "i", $idPemeliharaan);
                    mysqli_stmt_execute($stmtDel);
                    mysqli_stmt_close($stmtDel);

                    // Jika tidak ada tiket aktif lain untuk aset ini dan statusnya masih 'maintenance', kembalikan ke 'tersedia'
                    $stmtSisa = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM pemeliharaan WHERE id_aset = ? AND status_perbaikan IN ('menunggu', 'diproses')");
                    mysqli_stmt_bind_param($stmtSisa, "i", $idAset);
                    mysqli_stmt_execute($stmtSisa);
                    $sisaAktif = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtSisa))['total'] ?? 0);
                    mysqli_stmt_close($stmtSisa);

                    if ($sisaAktif === 0) {
                        $stmtRestore = mysqli_prepare($conn, "UPDATE aset SET status_aset = 'tersedia' WHERE id_aset = ? AND status_aset = 'maintenance'");
                        mysqli_stmt_bind_param($stmtRestore, "i", $idAset);
                        mysqli_stmt_execute($stmtRestore);
                        mysqli_stmt_close($stmtRestore);
                    }

                    mysqli_commit($conn);
                    header("Location: maintenance.php?msg=deleted");
                    exit;
                } catch (Throwable $e) {
                    mysqli_rollback($conn);
                    $error = 'Gagal menghapus catatan pemeliharaan.';
                }
            }
        }
    }
}

// Ambil hanya perangkat berstatus 'tersedia' dan tidak sedang memiliki peminjaman pending/disetujui
$asetOptions = [];
$stmtAsetOpt = mysqli_prepare(
    $conn,
    "SELECT a.id_aset, a.asset_tag, a.nama_perangkat
     FROM aset a
     WHERE a.status_aset = 'tersedia'
       AND NOT EXISTS (
           SELECT 1
           FROM peminjaman p
           WHERE p.id_aset = a.id_aset
             AND p.status IN ('pending', 'disetujui')
       )
     ORDER BY a.nama_perangkat ASC"
);
mysqli_stmt_execute($stmtAsetOpt);
$resAsetOpt = mysqli_stmt_get_result($stmtAsetOpt);
while ($r = mysqli_fetch_assoc($resAsetOpt)) {
    $asetOptions[] = $r;
}
mysqli_stmt_close($stmtAsetOpt);

// Ambil daftar catatan pemeliharaan
$maintenanceList = [];
$stmtList = mysqli_prepare($conn, "SELECT m.id_pemeliharaan, m.id_aset, m.tgl_lapor, m.deskripsi, m.tindakan, m.biaya_servis, m.status_perbaikan,
                                          a.asset_tag, a.nama_perangkat, a.ip_address, a.status_aset,
                                          u.nama_panjang AS pelapor
                                   FROM pemeliharaan m
                                   JOIN aset a ON m.id_aset = a.id_aset
                                   LEFT JOIN users u ON m.id_user = u.id
                                   ORDER BY FIELD(m.status_perbaikan, 'menunggu', 'diproses', 'selesai'), m.tgl_lapor DESC, m.id_pemeliharaan DESC");
mysqli_stmt_execute($stmtList);
$resList = mysqli_stmt_get_result($stmtList);
while ($row = mysqli_fetch_assoc($resList)) {
    $maintenanceList[] = $row;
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
    <title>Maintenance - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-title">
                    <h3>Maintenance</h3>
                </div>

                <?php if ($error !== '') : ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success !== '') : ?>
                    <div class="alert-success"><?= htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="box">
                    <h3>Tambah Catatan Perbaikan</h3>
                    <form action="maintenance.php" method="POST">
                        <input type="hidden" name="action" value="add">
                        <div class="form-tambah">
                            <label for="idAset">Perangkat TI (Hanya Status Tersedia)</label>
                            <select id="idAset" name="id_aset" class="form-control" required>
                                <option value="">-- Pilih Perangkat --</option>
                                <?php foreach ($asetOptions as $aset) : ?>
                                    <option value="<?= (int) $aset['id_aset']; ?>">
                                        [<?= htmlspecialchars($aset['asset_tag']); ?>] <?= htmlspecialchars($aset['nama_perangkat']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-tambah">
                            <label for="tglLapor">Tanggal Lapor</label>
                            <input type="date" id="tglLapor" name="tgl_lapor" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-tambah">
                            <label for="deskripsi">Deskripsi Kerusakan / Keluhan</label>
                            <input type="text" id="deskripsi" name="deskripsi" class="form-control" required
                                placeholder="Contoh: Port LAN 2 mati / Overheat saat beban tinggi">
                        </div>
                        <div class="form-tambah">
                            <label for="tindakan">Tindakan Perbaikan</label>
                            <input type="text" id="tindakan" name="tindakan" class="form-control"
                                placeholder="Contoh: Penggantian pasta termal & pembersihan kipas">
                        </div>
                        <div class="form-tambah">
                            <label for="biayaServis">Biaya Servis (Rp)</label>
                            <input type="number" id="biayaServis" name="biaya_servis" class="form-control" min="0" step="1000" value="0">
                        </div>
                        <div class="form-tambah">
                            <label for="statusPerbaikan">Status Perbaikan</label>
                            <select id="statusPerbaikan" name="status_perbaikan" class="form-control">
                                <option value="menunggu">Menunggu</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Simpan Catatan</button>
                    </form>
                </div>

                <div class="table-container" style="margin-top:0;">
                    <div class="table-header">
                        <div class="table-title">
                            <h2>Catatan Perbaikan</h2>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>PERANGKAT</th>
                                    <th>TANGGAL</th>
                                    <th>DESKRIPSI & TINDAKAN</th>
                                    <th>STATUS PERBAIKAN</th>
                                    <th>BIAYA</th>
                                    <th>STATUS ASET</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($maintenanceList)) : ?>
                                    <tr>
                                        <td colspan="7" class="empty-state">Belum ada catatan pemeliharaan perangkat.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($maintenanceList as $m) : ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($m['nama_perangkat']); ?></strong>
                                                <p><?= htmlspecialchars($m['asset_tag']); ?><?= !empty($m['ip_address']) ? ' &bull; ' . htmlspecialchars($m['ip_address']) : ''; ?></p>
                                            </td>
                                            <td>
                                                <strong><?= date('d M Y', strtotime($m['tgl_lapor'])); ?></strong>
                                                <p>Pelapor: <?= htmlspecialchars($m['pelapor'] ?? 'Admin'); ?></p>
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($m['deskripsi']); ?></strong>
                                                <p>Tindakan: <?= htmlspecialchars($m['tindakan'] ?: '-'); ?></p>
                                            </td>
                                            <td>
                                                <span class="<?= getMaintenanceBadgeClass($m['status_perbaikan']); ?>">
                                                    <?= ucfirst(htmlspecialchars($m['status_perbaikan'])); ?>
                                                </span>
                                            </td>
                                            <td>Rp <?= number_format((float) $m['biaya_servis'], 0, ',', '.'); ?></td>
                                            <td>
                                                <span class="<?= getAsetBadgeClass($m['status_aset']); ?>">
                                                    <?= ucfirst(htmlspecialchars($m['status_aset'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-cell">
                                                    <button type="button" class="btn btn-edit-maint"
                                                        data-id="<?= (int) $m['id_pemeliharaan']; ?>"
                                                        data-tgl="<?= htmlspecialchars($m['tgl_lapor'], ENT_QUOTES); ?>"
                                                        data-desk="<?= htmlspecialchars($m['deskripsi'], ENT_QUOTES); ?>"
                                                        data-tindakan="<?= htmlspecialchars($m['tindakan'] ?? '', ENT_QUOTES); ?>"
                                                        data-biaya="<?= (float) $m['biaya_servis']; ?>"
                                                        data-status="<?= htmlspecialchars($m['status_perbaikan'], ENT_QUOTES); ?>">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="maintenance.php" onsubmit="return confirm('Hapus catatan pemeliharaan ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id_pemeliharaan" value="<?= (int) $m['id_pemeliharaan']; ?>">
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

    <div class="modal-overlay" id="modalEditMaint" role="dialog" aria-modal="true">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Edit Catatan Pemeliharaan</h3>
                <button type="button" class="modal-close" id="closeEditMaint">&times;</button>
            </div>
            <form method="POST" action="maintenance.php">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id_pemeliharaan" id="editIdMaint">
                <div class="form-tambah">
                    <label for="editTglMaint">Tanggal Lapor</label>
                    <input type="date" id="editTglMaint" name="tgl_lapor" class="form-control" required>
                </div>
                <div class="form-tambah">
                    <label for="editDeskMaint">Deskripsi Kerusakan</label>
                    <input type="text" id="editDeskMaint" name="deskripsi" class="form-control" required>
                </div>
                <div class="form-tambah">
                    <label for="editTindakanMaint">Tindakan Perbaikan</label>
                    <input type="text" id="editTindakanMaint" name="tindakan" class="form-control">
                </div>
                <div class="form-tambah">
                    <label for="editBiayaMaint">Biaya Servis (Rp)</label>
                    <input type="number" id="editBiayaMaint" name="biaya_servis" class="form-control" min="0" step="1000">
                </div>
                <div class="form-tambah">
                    <label for="editStatusMaint">Status Perbaikan</label>
                    <select id="editStatusMaint" name="status_perbaikan" class="form-control">
                        <option value="menunggu">Menunggu</option>
                        <option value="diproses">Diproses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelEditMaint">Batal</button>
                    <button type="submit" class="btn">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('modalEditMaint');
            const closeBtn = document.getElementById('closeEditMaint');
            const cancelBtn = document.getElementById('cancelEditMaint');

            document.querySelectorAll('.btn-edit-maint').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('editIdMaint').value = this.dataset.id;
                    document.getElementById('editTglMaint').value = this.dataset.tgl;
                    document.getElementById('editDeskMaint').value = this.dataset.desk;
                    document.getElementById('editTindakanMaint').value = this.dataset.tindakan;
                    document.getElementById('editBiayaMaint').value = this.dataset.biaya;
                    document.getElementById('editStatusMaint').value = this.dataset.status;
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