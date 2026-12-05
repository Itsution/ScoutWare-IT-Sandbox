<?php
require_once './includes/auth.php';
requireAuth(['admin']);
require_once './config/connection.php';
require_once './includes/helpers.php';

$error = '';
$success = '';

if (isset($_GET['error']) && $_GET['error'] === 'forbidden') {
    $error = 'Anda tidak memiliki hak akses untuk membuka halaman tersebut.';
}
if (isset($_GET['msg'])) {
    $messages = [
        'approved' => 'Pengajuan peminjaman disetujui dan status aset diubah menjadi dipakai.',
        'rejected' => 'Pengajuan peminjaman ditolak.',
        'returned' => 'Perangkat ditandai sudah dikembalikan dan status aset kembali tersedia.',
    ];
    $success = $messages[$_GET['msg']] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $idPeminjaman = (int) ($_POST['id_peminjaman'] ?? 0);

    if ($idPeminjaman > 0 && in_array($action, ['approve', 'reject', 'return'], true)) {
        $stmtGet = mysqli_prepare(
            $conn,
            "SELECT p.id_peminjaman, p.id_aset, p.status, a.status_aset
             FROM peminjaman p
             INNER JOIN aset a ON p.id_aset = a.id_aset
             WHERE p.id_peminjaman = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmtGet, "i", $idPeminjaman);
        mysqli_stmt_execute($stmtGet);
        $loan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtGet));
        mysqli_stmt_close($stmtGet);

        if (!$loan) {
            $error = 'Data peminjaman tidak ditemukan.';
        } elseif ($action === 'approve') {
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

                    $idAset = (int) $loan['id_aset'];
                    $stmtUpdAset = mysqli_prepare($conn, "UPDATE aset SET status_aset = 'dipakai' WHERE id_aset = ?");
                    mysqli_stmt_bind_param($stmtUpdAset, "i", $idAset);
                    mysqli_stmt_execute($stmtUpdAset);
                    mysqli_stmt_close($stmtUpdAset);

                    mysqli_commit($conn);
                    header("Location: dashboard.php?msg=approved");
                    exit;
                } catch (Throwable $e) {
                    mysqli_rollback($conn);
                    $error = 'Gagal menyetujui peminjaman.';
                }
            }
        } elseif ($action === 'reject') {
            if ($loan['status'] !== 'pending') {
                $error = 'Hanya pengajuan berstatus pending yang dapat ditolak.';
            } else {
                $stmtReject = mysqli_prepare($conn, "UPDATE peminjaman SET status = 'ditolak' WHERE id_peminjaman = ?");
                mysqli_stmt_bind_param($stmtReject, "i", $idPeminjaman);
                mysqli_stmt_execute($stmtReject);
                mysqli_stmt_close($stmtReject);
                header("Location: dashboard.php?msg=rejected");
                exit;
            }
        } elseif ($action === 'return') {
            if ($loan['status'] !== 'disetujui') {
                $error = 'Hanya peminjaman berstatus disetujui yang dapat dikembalikan.';
            } else {
                mysqli_begin_transaction($conn);
                try {
                    $stmtRetLoan = mysqli_prepare(
                        $conn,
                        "UPDATE peminjaman SET status = 'dikembalikan', tgl_realisasi = CURDATE() WHERE id_peminjaman = ?"
                    );
                    mysqli_stmt_bind_param($stmtRetLoan, "i", $idPeminjaman);
                    mysqli_stmt_execute($stmtRetLoan);
                    mysqli_stmt_close($stmtRetLoan);

                    $idAset = (int) $loan['id_aset'];
                    $stmtRetAset = mysqli_prepare($conn, "UPDATE aset SET status_aset = 'tersedia' WHERE id_aset = ?");
                    mysqli_stmt_bind_param($stmtRetAset, "i", $idAset);
                    mysqli_stmt_execute($stmtRetAset);
                    mysqli_stmt_close($stmtRetAset);

                    mysqli_commit($conn);
                    header("Location: dashboard.php?msg=returned");
                    exit;
                } catch (Throwable $e) {
                    mysqli_rollback($conn);
                    $error = 'Gagal memproses pengembalian perangkat.';
                }
            }
        }
    }
}

function fetchCount(mysqli $conn, string $sql): int
{
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return 0;
    }
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    return (int) ($row['total'] ?? 0);
}

$totalPerangkat = fetchCount($conn, "SELECT COUNT(*) AS total FROM aset");
$totalDraftSnmp = fetchCount($conn, "SELECT COUNT(*) AS total FROM draft_aset WHERE status_verifikasi = 'pending'");
$sedangDipinjam = fetchCount($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'disetujui'");
$totalMaintenance = fetchCount($conn, "SELECT COUNT(*) AS total FROM pemeliharaan WHERE status_perbaikan IN ('menunggu', 'diproses')");

$recentLoans = [];
$stmtLoans = mysqli_prepare(
    $conn,
    "SELECT p.id_peminjaman, p.tgl_peminjaman, p.tgl_kembali_rencana, p.status,
            u.nama_panjang, a.nama_perangkat, a.asset_tag
     FROM peminjaman p
     INNER JOIN users u ON p.id_user = u.id
     INNER JOIN aset a ON p.id_aset = a.id_aset
     ORDER BY p.id_peminjaman DESC
     LIMIT 10"
);
mysqli_stmt_execute($stmtLoans);
$resLoans = mysqli_stmt_get_result($stmtLoans);
while ($row = mysqli_fetch_assoc($resLoans)) {
    $recentLoans[] = $row;
}
mysqli_stmt_close($stmtLoans);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Dashboard - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-title">
                    <h3>Ringkasan Inventaris TI</h3>
                </div>

                <?php if ($error !== '') : ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success !== '') : ?>
                    <div class="alert-success"><?= htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="cards">
                    <div class="card">
                        <span>Total Perangkat</span>
                        <h2><?= $totalPerangkat; ?></h2>
                    </div>
                    <div class="card">
                        <span>Draft SNMP</span>
                        <h2><?= $totalDraftSnmp; ?></h2>
                    </div>
                    <div class="card">
                        <span>Sedang Dipinjam</span>
                        <h2><?= $sedangDipinjam; ?></h2>
                    </div>
                    <div class="card">
                        <span>Maintenance</span>
                        <h2><?= $totalMaintenance; ?></h2>
                    </div>
                </div>

                <div class="box">
                    <h3>Permintaan Peminjaman Terbaru</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Perangkat</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentLoans)) : ?>
                                    <tr>
                                        <td colspan="5" class="empty-state">Belum ada permintaan peminjaman.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($recentLoans as $loan) : ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($loan['nama_panjang']); ?></strong></td>
                                            <td>
                                                <?= htmlspecialchars($loan['nama_perangkat']); ?><br>
                                                <span class="text-muted text-sm"><?= htmlspecialchars($loan['asset_tag']); ?></span>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($loan['tgl_peminjaman']); ?> s.d.
                                                <?= htmlspecialchars($loan['tgl_kembali_rencana']); ?>
                                            </td>
                                            <td>
                                                <span class="<?= getLoanBadgeClass($loan['status']); ?>">
                                                    <?= htmlspecialchars(ucfirst($loan['status'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($loan['status'] === 'pending') : ?>
                                                    <div class="action-cell">
                                                        <form method="POST" action="dashboard.php">
                                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $loan['id_peminjaman']; ?>">
                                                            <input type="hidden" name="action" value="approve">
                                                            <button type="submit" class="btn">Setujui</button>
                                                        </form>
                                                        <form method="POST" action="dashboard.php" onsubmit="return confirm('Tolak pengajuan ini?');">
                                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $loan['id_peminjaman']; ?>">
                                                            <input type="hidden" name="action" value="reject">
                                                            <button type="submit" class="btn-hapus">Tolak</button>
                                                        </form>
                                                    </div>
                                                <?php elseif ($loan['status'] === 'disetujui') : ?>
                                                    <form method="POST" action="dashboard.php">
                                                        <input type="hidden" name="id_peminjaman" value="<?= (int) $loan['id_peminjaman']; ?>">
                                                        <input type="hidden" name="action" value="return">
                                                        <button type="submit" class="btn">Kembalikan</button>
                                                    </form>
                                                <?php else : ?>
                                                    <span class="text-muted text-sm">-</span>
                                                <?php endif; ?>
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
</body>

</html>
