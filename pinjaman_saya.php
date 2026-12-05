<?php
require_once './includes/auth.php';
requireAuth(['user']);
require_once './config/connection.php';
require_once './includes/helpers.php';

$idUser = (int) $_SESSION['user_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT p.id_peminjaman, p.tgl_peminjaman, p.tgl_kembali_rencana, p.tgl_realisasi, p.keterangan, p.status,
            a.asset_tag, a.nama_perangkat, a.ip_address,
            k.nama_kategori,
            l.nama_lokasi
     FROM peminjaman p
     INNER JOIN aset a ON p.id_aset = a.id_aset
     LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
     LEFT JOIN lokasi l ON a.id_lokasi = l.id_lokasi
     WHERE p.id_user = ?
     ORDER BY p.id_peminjaman DESC"
);
mysqli_stmt_bind_param($stmt, "i", $idUser);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$riwayat = [];
$counts = [
    'total' => 0,
    'pending' => 0,
    'disetujui' => 0,
    'selesai' => 0,
];

while ($row = mysqli_fetch_assoc($result)) {
    $riwayat[] = $row;
    $counts['total']++;
    if ($row['status'] === 'pending') {
        $counts['pending']++;
    } elseif ($row['status'] === 'disetujui') {
        $counts['disetujui']++;
    } else {
        $counts['selesai']++;
    }
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Pinjaman Saya - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-header-flex">
                    <div class="page-title">
                        <h3>Pinjaman Saya</h3>
                        <p class="page-subtitle">Pantau status pengajuan dan riwayat peminjaman perangkat TI Anda.</p>
                    </div>
                    <a href="./katalog.php" class="btn" style="text-decoration:none;">
                        <i class="fa-solid fa-plus"></i> Pinjam Perangkat
                    </a>
                </div>

                <div class="cards">
                    <div class="card">
                        <span>Total Pengajuan</span>
                        <h2><?= $counts['total']; ?></h2>
                    </div>
                    <div class="card">
                        <span>Menunggu Persetujuan</span>
                        <h2><?= $counts['pending']; ?></h2>
                    </div>
                    <div class="card">
                        <span>Sedang Dipinjam</span>
                        <h2><?= $counts['disetujui']; ?></h2>
                    </div>
                    <div class="card">
                        <span>Dikembalikan / Ditolak</span>
                        <h2><?= $counts['selesai']; ?></h2>
                    </div>
                </div>

                <div class="box">
                    <h3>Daftar Pengajuan &amp; Riwayat Peminjaman</h3>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Perangkat</th>
                                    <th>Lokasi</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Rencana Kembali</th>
                                    <th>Realisasi Kembali</th>
                                    <th>Durasi</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($riwayat)) : ?>
                                    <tr>
                                        <td colspan="9" class="empty-state">
                                            Belum ada riwayat peminjaman. Silakan ajukan melalui halaman <a href="./katalog.php">Katalog</a>.
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($riwayat as $item) : ?>
                                        <?php
                                        $d1 = DateTime::createFromFormat('Y-m-d', $item['tgl_peminjaman']);
                                        $d2 = DateTime::createFromFormat('Y-m-d', $item['tgl_kembali_rencana']);
                                        $durasi = ($d1 && $d2) ? $d1->diff($d2)->days . ' hari' : '-';
                                        ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars($item['nama_perangkat']); ?></strong><br>
                                                <span class="text-muted text-sm">
                                                    <?= htmlspecialchars($item['asset_tag']); ?>
                                                    <?= $item['nama_kategori'] ? ' • ' . htmlspecialchars($item['nama_kategori']) : ''; ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($item['nama_lokasi'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($item['tgl_peminjaman']); ?></td>
                                            <td><?= htmlspecialchars($item['tgl_kembali_rencana']); ?></td>
                                            <td><?= htmlspecialchars($item['tgl_realisasi'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($durasi); ?></td>
                                            <td><?= htmlspecialchars($item['keterangan'] ?? '-'); ?></td>
                                            <td>
                                                <span class="<?= getLoanBadgeClass($item['status']); ?>">
                                                    <?= htmlspecialchars(ucfirst($item['status'])); ?>
                                                </span>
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
