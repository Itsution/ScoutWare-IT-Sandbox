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
        'approved' => 'Pengajuan peminjaman disetujui. Status perangkat diperbarui menjadi Dipakai.',
        'rejected' => 'Pengajuan peminjaman ditolak.',
        'returned' => 'Perangkat berhasil ditandai dikembalikan dan kembali Tersedia.',
    ];
    $success = $messages[$_GET['msg']] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $idPeminjaman = (int) ($_POST['id_peminjaman'] ?? 0);

    if ($idPeminjaman > 0 && in_array($action, ['approve', 'reject', 'return'], true)) {
        $stmtGet = mysqli_prepare($conn, "SELECT p.id_aset, p.status, a.status_aset FROM peminjaman p JOIN aset a ON p.id_aset = a.id_aset WHERE p.id_peminjaman = ?");
        mysqli_stmt_bind_param($stmtGet, "i", $idPeminjaman);
        mysqli_stmt_execute($stmtGet);
        $loan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtGet));
        mysqli_stmt_close($stmtGet);

        if (!$loan) {
            $error = 'Data peminjaman tidak ditemukan.';
        } else {
            $idAset = (int) $loan['id_aset'];

            if ($action === 'approve') {
                if ($loan['status'] !== 'pending') {
                    $error = 'Hanya pengajuan berstatus pending yang dapat disetujui.';
                } elseif ($loan['status_aset'] !== 'tersedia') {
                    $error = 'Perangkat sedang tidak tersedia (status saat ini: ' . $loan['status_aset'] . ').';
                } else {
                    mysqli_begin_transaction($conn);
                    try {
                        $stmtUpdLoan = mysqli_prepare($conn, "UPDATE peminjaman SET status = 'disetujui' WHERE id_peminjaman = ?");
                        mysqli_stmt_bind_param($stmtUpdLoan, "i", $idPeminjaman);
                        mysqli_stmt_execute($stmtUpdLoan);
                        mysqli_stmt_close($stmtUpdLoan);

                        $stmtUpdAset = mysqli_prepare($conn, "UPDATE aset SET status_aset = 'dipakai' WHERE id_aset = ?");
                        mysqli_stmt_bind_param($stmtUpdAset, "i", $idAset);
                        mysqli_stmt_execute($stmtUpdAset);
                        mysqli_stmt_close($stmtUpdAset);

                        mysqli_commit($conn);
                        header("Location: peminjaman.php?msg=approved");
                        exit;
                    } catch (Throwable $e) {
                        mysqli_rollback($conn);
                        $error = 'Terjadi kesalahan saat menyetujui peminjaman.';
                    }
                }
            } elseif ($action === 'reject') {
                if ($loan['status'] !== 'pending') {
                    $error = 'Hanya pengajuan berstatus pending yang dapat ditolak.';
                } else {
                    $stmtRej = mysqli_prepare($conn, "UPDATE peminjaman SET status = 'ditolak' WHERE id_peminjaman = ?");
                    mysqli_stmt_bind_param($stmtRej, "i", $idPeminjaman);
                    if (mysqli_stmt_execute($stmtRej)) {
                        mysqli_stmt_close($stmtRej);
                        header("Location: peminjaman.php?msg=rejected");
                        exit;
                    }
                    mysqli_stmt_close($stmtRej);
                    $error = 'Gagal menolak pengajuan peminjaman.';
                }
            } elseif ($action === 'return') {
                if ($loan['status'] !== 'disetujui') {
                    $error = 'Hanya peminjaman aktif (disetujui) yang dapat dikembalikan.';
                } else {
                    mysqli_begin_transaction($conn);
                    try {
                        $today = date('Y-m-d');
                        $stmtRetLoan = mysqli_prepare($conn, "UPDATE peminjaman SET status = 'dikembalikan', tgl_realisasi = ? WHERE id_peminjaman = ?");
                        mysqli_stmt_bind_param($stmtRetLoan, "si", $today, $idPeminjaman);
                        mysqli_stmt_execute($stmtRetLoan);
                        mysqli_stmt_close($stmtRetLoan);

                        $stmtRetAset = mysqli_prepare($conn, "UPDATE aset SET status_aset = 'tersedia' WHERE id_aset = ?");
                        mysqli_stmt_bind_param($stmtRetAset, "i", $idAset);
                        mysqli_stmt_execute($stmtRetAset);
                        mysqli_stmt_close($stmtRetAset);

                        mysqli_commit($conn);
                        header("Location: peminjaman.php?msg=returned");
                        exit;
                    } catch (Throwable $e) {
                        mysqli_rollback($conn);
                        $error = 'Terjadi kesalahan saat memproses pengembalian.';
                    }
                }
            }
        }
    }
}

$filterStatus = $_GET['status'] ?? '';
$allowedFilter = ['pending', 'disetujui', 'ditolak', 'dikembalikan'];

$sql = "SELECT p.id_peminjaman, p.tgl_peminjaman, p.tgl_kembali_rencana, p.tgl_realisasi, p.keterangan, p.status,
               u.nama_panjang, u.email,
               a.asset_tag, a.nama_perangkat, a.ip_address
        FROM peminjaman p
        JOIN users u ON p.id_user = u.id
        JOIN aset a ON p.id_aset = a.id_aset";

if (in_array($filterStatus, $allowedFilter, true)) {
    $sql .= " WHERE p.status = ? ORDER BY p.id_peminjaman DESC";
    $stmtList = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmtList, "s", $filterStatus);
} else {
    $sql .= " ORDER BY FIELD(p.status, 'pending', 'disetujui', 'dikembalikan', 'ditolak'), p.id_peminjaman DESC";
    $stmtList = mysqli_prepare($conn, $sql);
}

mysqli_stmt_execute($stmtList);
$resList = mysqli_stmt_get_result($stmtList);
$peminjamanList = [];
while ($row = mysqli_fetch_assoc($resList)) {
    $peminjamanList[] = $row;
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
    <title>Peminjaman Perangkat - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-title">
                    <h3>Peminjaman Perangkat</h3>
                </div>

                <?php if ($error !== '') { ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php } ?>
                <?php if ($success !== '') { ?>
                    <div class="alert-success"><?= htmlspecialchars($success); ?></div>
                <?php } ?>

                <div class="table-container" style="margin-top:0;">
                    <div class="table-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:15px;">
                        <div class="table-title">
                            <h2>Daftar Pengajuan & Riwayat Peminjaman</h2>
                        </div>
                        <form method="GET" action="peminjaman.php" style="display:flex; gap:8px; align-items:center;">
                            <select name="status" class="form-control" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="disetujui" <?= $filterStatus === 'disetujui' ? 'selected' : ''; ?>>Disetujui (Dipinjam)</option>
                                <option value="dikembalikan" <?= $filterStatus === 'dikembalikan' ? 'selected' : ''; ?>>Dikembalikan</option>
                                <option value="ditolak" <?= $filterStatus === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>PENGGUNA</th>
                                    <th>PERANGKAT</th>
                                    <th>PERIODE</th>
                                    <th>KETERANGAN</th>
                                    <th>STATUS</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($peminjamanList)) { ?>
                                    <tr>
                                        <td colspan="6" class="empty-state">Belum ada data peminjaman perangkat.</td>
                                    </tr>
                                <?php } else { ?>
                                    <?php foreach ($peminjamanList as $row) { ?>
                                        <?php
                                        $tglPinjam = new DateTime($row['tgl_peminjaman']);
                                        $tglRencana = new DateTime($row['tgl_kembali_rencana']);
                                        $durasi = max(1, (int) $tglPinjam->diff($tglRencana)->days);
                                        $isOverdue = ($row['status'] === 'disetujui' && date('Y-m-d') > $row['tgl_kembali_rencana']);
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="user-cell">
                                                    <div>
                                                        <strong><?= htmlspecialchars($row['nama_panjang']); ?></strong>
                                                        <p><?= htmlspecialchars($row['email']); ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($row['nama_perangkat']); ?></strong>
                                                <p><?= htmlspecialchars($row['asset_tag']); ?><?= !empty($row['ip_address']) ? ' &bull; ' . htmlspecialchars($row['ip_address']) : ''; ?></p>
                                            </td>
                                            <td>
                                                <strong><?= date('d M Y', strtotime($row['tgl_peminjaman'])); ?> - <?= date('d M Y', strtotime($row['tgl_kembali_rencana'])); ?></strong>
                                                <p>Durasi: <?= $durasi; ?> hari<?= !empty($row['tgl_realisasi']) ? ' &bull; Kembali: ' . date('d M Y', strtotime($row['tgl_realisasi'])) : ''; ?></p>
                                            </td>
                                            <td><?= htmlspecialchars($row['keterangan'] ?: '-'); ?></td>
                                            <td>
                                                <?php if ($isOverdue) { ?>
                                                    <span class="badge-red">Terlambat</span>
                                                <?php } else { ?>
                                                    <span class="<?= getLoanBadgeClass($row['status']); ?>">
                                                        <?= ucfirst(htmlspecialchars($row['status'])); ?>
                                                    </span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <div class="action-cell">
                                                    <?php if ($row['status'] === 'pending') { ?>
                                                        <form method="POST" action="peminjaman.php" onsubmit="return confirm('Setujui pengajuan peminjaman ini?');">
                                                            <input type="hidden" name="action" value="approve">
                                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $row['id_peminjaman']; ?>">
                                                            <button type="submit" class="btn">Setujui</button>
                                                        </form>
                                                        <form method="POST" action="peminjaman.php" onsubmit="return confirm('Tolak pengajuan peminjaman ini?');">
                                                            <input type="hidden" name="action" value="reject">
                                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $row['id_peminjaman']; ?>">
                                                            <button type="submit" class="btn-hapus">Tolak</button>
                                                        </form>
                                                    <?php } elseif ($row['status'] === 'disetujui') { ?>
                                                        <form method="POST" action="peminjaman.php" onsubmit="return confirm('Konfirmasi perangkat telah dikembalikan?');">
                                                            <input type="hidden" name="action" value="return">
                                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $row['id_peminjaman']; ?>">
                                                            <button type="submit" class="btn">Dikembalikan</button>
                                                        </form>
                                                    <?php } else { ?>
                                                        <span style="color:#888; font-size:0.85rem;">Selesai</span>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>

            <?php include './includes/footer.php'; ?>
        </div>
    </div>
</body>

</html>