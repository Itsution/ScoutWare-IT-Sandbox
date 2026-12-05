<?php
require_once './includes/auth.php';
requireAuth(['user']);
require_once './config/connection.php';

/** @var mysqli $conn */

$error = '';
$success = '';

if (isset($_GET['success']) && $_GET['success'] === '1') {
    $success = 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan admin.';
}
if (isset($_GET['error']) && $_GET['error'] === 'forbidden') {
    $error = 'Halaman tersebut hanya dapat diakses oleh admin.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_peminjaman'])) {
    $idAset = (int) ($_POST['id_aset'] ?? 0);
    $tglPinjam = trim($_POST['tgl_peminjaman'] ?? '');
    $tglKembali = trim($_POST['tgl_kembali_rencana'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $idUser = (int) $_SESSION['user_id'];

    $startDate = DateTime::createFromFormat('Y-m-d', $tglPinjam);
    $endDate = DateTime::createFromFormat('Y-m-d', $tglKembali);
    $validDates = $startDate && $startDate->format('Y-m-d') === $tglPinjam
        && $endDate && $endDate->format('Y-m-d') === $tglKembali;

    if ($idAset <= 0 || !$validDates || $keterangan === '') {
        $error = 'Mohon lengkapi tanggal peminjaman, tanggal kembali rencana, dan keterangan keperluan.';
    } elseif ($endDate < $startDate) {
        $error = 'Tanggal kembali rencana tidak boleh lebih awal dari tanggal peminjaman.';
    } elseif ((int) $startDate->diff($endDate)->days > 14) {
        $error = 'Durasi peminjaman maksimal adalah 14 hari.';
    } else {
        // Cek status aset sekaligus pastikan tidak ada pengajuan 'pending' atau 'disetujui' dari user manapun
        $stmtCek = mysqli_prepare(
            $conn,
            "SELECT a.status_aset,
                    (SELECT COUNT(*) FROM peminjaman p
                     WHERE p.id_aset = a.id_aset AND p.status IN ('pending', 'disetujui')) AS sedang_diproses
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
        } elseif ($asetData['status_aset'] !== 'tersedia' || (int) $asetData['sedang_diproses'] > 0) {
            $error = 'Maaf, perangkat ini baru saja diajukan atau sedang dipinjam oleh pengguna lain.';
        } else {
            $stmtInsert = mysqli_prepare(
                $conn,
                "INSERT INTO peminjaman (id_aset, id_user, tgl_peminjaman, tgl_kembali_rencana, tgl_realisasi, keterangan, status)
                 VALUES (?, ?, ?, ?, NULL, ?, 'pending')"
            );
            mysqli_stmt_bind_param($stmtInsert, "iisss", $idAset, $idUser, $tglPinjam, $tglKembali, $keterangan);

            if (mysqli_stmt_execute($stmtInsert)) {
                mysqli_stmt_close($stmtInsert);
                header("Location: katalog.php?success=1");
                exit;
            } else {
                $error = 'Gagal menyimpan pengajuan peminjaman.';
                mysqli_stmt_close($stmtInsert);
            }
        }
    }
}

$filterKategori = (int) ($_GET['kategori'] ?? 0);
$filterLokasi = (int) ($_GET['lokasi'] ?? 0);
$search = trim($_GET['q'] ?? '');

$kategoriList = [];
$stmtKat = mysqli_prepare($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
mysqli_stmt_execute($stmtKat);
$resKat = mysqli_stmt_get_result($stmtKat);
while ($row = mysqli_fetch_assoc($resKat)) {
    $kategoriList[] = $row;
}
mysqli_stmt_close($stmtKat);

$lokasiList = [];
$stmtLok = mysqli_prepare($conn, "SELECT id_lokasi, nama_lokasi FROM lokasi ORDER BY nama_lokasi ASC");
mysqli_stmt_execute($stmtLok);
$resLok = mysqli_stmt_get_result($stmtLok);
while ($row = mysqli_fetch_assoc($resLok)) {
    $lokasiList[] = $row;
}
mysqli_stmt_close($stmtLok);

$sql = "SELECT a.id_aset, a.asset_tag, a.nama_perangkat, a.ip_address, a.mac_address, a.status_aset,
               k.nama_kategori, k.keterangan AS ket_kategori,
               l.nama_lokasi, l.penanggung_jawab
        FROM aset a
        INNER JOIN kategori k ON a.id_kategori = k.id_kategori
        INNER JOIN lokasi l ON a.id_lokasi = l.id_lokasi
        WHERE a.status_aset = 'tersedia'
          AND NOT EXISTS (
              SELECT 1
              FROM peminjaman p
              WHERE p.id_aset = a.id_aset
                AND p.status IN ('pending', 'disetujui')
          )";

$types = '';
$params = [];

if ($filterKategori > 0) {
    $sql .= " AND a.id_kategori = ?";
    $types .= 'i';
    $params[] = $filterKategori;
}

if ($filterLokasi > 0) {
    $sql .= " AND a.id_lokasi = ?";
    $types .= 'i';
    $params[] = $filterLokasi;
}

if ($search !== '') {
    $sql .= " AND (a.nama_perangkat LIKE ? OR a.asset_tag LIKE ? OR a.ip_address LIKE ? OR k.nama_kategori LIKE ? OR k.keterangan LIKE ? OR l.nama_lokasi LIKE ?)";
    $like = '%' . $search . '%';
    $types .= 'ssssss';
    array_push($params, $like, $like, $like, $like, $like, $like);
}

$sql .= " ORDER BY a.id_aset DESC";

$stmtDevices = mysqli_prepare($conn, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmtDevices, $types, ...$params);
}
mysqli_stmt_execute($stmtDevices);
$resDevices = mysqli_stmt_get_result($stmtDevices);
$devices = [];
while ($row = mysqli_fetch_assoc($resDevices)) {
    $devices[] = $row;
}
mysqli_stmt_close($stmtDevices);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Katalog Perangkat - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-header-flex">
                    <div class="page-title">
                        <h3>Katalog Perangkat TI</h3>
                        <p class="page-subtitle">Pilih perangkat yang tersedia dan ajukan peminjaman secara mandiri (maksimal 14 hari).</p>
                    </div>
                    <a href="./pinjaman_saya.php" class="btn" style="text-decoration:none;">
                        <i class="fa-solid fa-clipboard-list"></i> Lihat Pinjaman Saya
                    </a>
                </div>

                <?php if ($error !== '') { ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php } ?>
                <?php if ($success !== '') { ?>
                    <div class="alert-success">
                        <?= htmlspecialchars($success); ?>
                        <a href="./pinjaman_saya.php" style="color:#166534; font-weight:700; margin-left:8px;">Cek Status &rarr;</a>
                    </div>
                <?php } ?>

                <div class="box">
                    <form method="GET" action="katalog.php" class="filter-bar">
                        <div class="form-group">
                            <label for="filterKategori">Kategori</label>
                            <select name="kategori" id="filterKategori" class="form-control">
                                <option value="0">Semua Kategori</option>
                                <?php foreach ($kategoriList as $kat) { ?>
                                    <option value="<?= (int) $kat['id_kategori']; ?>" <?= $filterKategori === (int) $kat['id_kategori'] ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="filterLokasi">Lokasi</label>
                            <select name="lokasi" id="filterLokasi" class="form-control">
                                <option value="0">Semua Lokasi</option>
                                <?php foreach ($lokasiList as $lok) { ?>
                                    <option value="<?= (int) $lok['id_lokasi']; ?>" <?= $filterLokasi === (int) $lok['id_lokasi'] ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($lok['nama_lokasi']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="filterSearch">Pencarian Perangkat / Spesifikasi</label>
                            <input type="text" name="q" id="filterSearch" class="form-control"
                                value="<?= htmlspecialchars($search); ?>"
                                placeholder="Cari nama perangkat, tag, IP, atau kategori...">
                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="btn">
                                <i class="fa-solid fa-magnifying-glass"></i> Filter
                            </button>
                            <?php if ($filterKategori > 0 || $filterLokasi > 0 || $search !== '') { ?>
                                <a href="./katalog.php" class="btn-secondary">Reset</a>
                            <?php } ?>
                        </div>
                    </form>
                </div>

                <?php if (empty($devices)) { ?>
                    <div class="empty-card">
                        <i class="fa-solid fa-box-open"></i>
                        <h3>Belum Ada Perangkat Tersedia</h3>
                        <p class="page-subtitle">Tidak ada perangkat berstatus tersedia yang cocok dengan filter pencarian Anda.</p>
                    </div>
                <?php } else { ?>
                    <div class="katalog-grid">
                        <?php foreach ($devices as $device) { ?>
                            <article class="device-card">
                                <div>
                                    <div class="device-card-top">
                                        <span class="device-tag"><?= htmlspecialchars($device['asset_tag']); ?></span>
                                        <span class="badge-green">Tersedia</span>
                                    </div>

                                    <h4 class="device-card-title"><?= htmlspecialchars($device['nama_perangkat']); ?></h4>

                                    <div class="device-card-meta">
                                        <span>
                                            <i class="fa-solid fa-location-dot"></i>
                                            <?= htmlspecialchars($device['nama_lokasi']); ?>
                                        </span>
                                        <span>
                                            <i class="fa-solid fa-tag"></i>
                                            <?= htmlspecialchars($device['nama_kategori']); ?>
                                        </span>
                                        <span>
                                            <i class="fa-solid fa-network-wired"></i>
                                            IP: <?= htmlspecialchars($device['ip_address'] ?: '-'); ?>
                                        </span>
                                    </div>

                                    <p class="device-card-desc">
                                        <?= htmlspecialchars($device['ket_kategori'] ?: 'Perangkat TI siap digunakan dan terdata resmi di inventaris.'); ?>
                                    </p>
                                </div>

                                <div class="device-card-footer">
                                    <span class="duration-note">
                                        <i class="fa-regular fa-clock"></i> Maks. 14 hari
                                    </span>
                                    <button type="button"
                                        class="btn btn-ajukan"
                                        data-id="<?= (int) $device['id_aset']; ?>"
                                        data-nama="<?= htmlspecialchars($device['nama_perangkat'], ENT_QUOTES); ?>"
                                        data-tag="<?= htmlspecialchars($device['asset_tag'], ENT_QUOTES); ?>"
                                        data-lokasi="<?= htmlspecialchars($device['nama_lokasi'], ENT_QUOTES); ?>">
                                        Ajukan Peminjaman &rarr;
                                    </button>
                                </div>
                            </article>
                        <?php } ?>
                    </div>
                <?php } ?>
            </main>

            <?php include './includes/footer.php'; ?>
        </div>
    </div>

    <!-- Modal Pengajuan Peminjaman -->
    <div class="modal-overlay" id="modalPinjam" role="dialog" aria-modal="true" aria-labelledby="modalPinjamTitle">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalPinjamTitle">Ajukan Peminjaman Perangkat</h3>
                <button type="button" class="modal-close" id="closeModalPinjam" aria-label="Tutup">&times;</button>
            </div>

            <form method="POST" action="katalog.php" id="formPinjam">
                <input type="hidden" name="id_aset" id="modalIdAset">

                <div class="device-card-desc" style="margin-bottom: 16px;">
                    <strong id="modalNamaPerangkat">-</strong><br>
                    <span id="modalDetailPerangkat" class="text-muted text-sm">-</span>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="tglPeminjaman">Tanggal Peminjaman</label>
                        <input type="date" name="tgl_peminjaman" id="tglPeminjaman" class="form-control"
                            min="<?= date('Y-m-d'); ?>" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="tglKembali">Tanggal Kembali Rencana</label>
                        <input type="date" name="tgl_kembali_rencana" id="tglKembali" class="form-control"
                            min="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <p id="durationHint" class="text-muted text-sm" style="margin-top: 8px; margin-bottom: 14px;">
                    Durasi maksimal peminjaman adalah 14 hari.
                </p>

                <div class="form-group">
                    <label for="keteranganPinjam">Keterangan Keperluan</label>
                    <textarea name="keterangan" id="keteranganPinjam" rows="3" class="form-control"
                        required placeholder="Tuliskan keperluan peminjaman perangkat ini..."></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelModalPinjam">Batal</button>
                    <button type="submit" name="ajukan_peminjaman" class="btn">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            const modal = document.getElementById('modalPinjam');
            const closeBtn = document.getElementById('closeModalPinjam');
            const cancelBtn = document.getElementById('cancelModalPinjam');
            const idAsetInput = document.getElementById('modalIdAset');
            const namaEl = document.getElementById('modalNamaPerangkat');
            const detailEl = document.getElementById('modalDetailPerangkat');
            const tglPinjam = document.getElementById('tglPeminjaman');
            const tglKembali = document.getElementById('tglKembali');
            const durationHint = document.getElementById('durationHint');
            const formPinjam = document.getElementById('formPinjam');

            function formatIsoDate(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            function syncDateBounds() {
                if (!tglPinjam.value) return;
                const start = new Date(tglPinjam.value + 'T00:00:00');
                const maxDate = new Date(start);
                maxDate.setDate(maxDate.getDate() + 14);

                const minStr = formatIsoDate(start);
                const maxStr = formatIsoDate(maxDate);
                tglKembali.min = minStr;
                tglKembali.max = maxStr;

                if (!tglKembali.value || tglKembali.value < minStr || tglKembali.value > maxStr) {
                    const defaultEnd = new Date(start);
                    defaultEnd.setDate(defaultEnd.getDate() + 3);
                    tglKembali.value = formatIsoDate(defaultEnd);
                }
                updateDurationText();
            }

            function updateDurationText() {
                if (!tglPinjam.value || !tglKembali.value) return;
                const start = new Date(tglPinjam.value + 'T00:00:00');
                const end = new Date(tglKembali.value + 'T00:00:00');
                const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));

                if (diffDays < 0) {
                    durationHint.style.color = '#ce2f21';
                    durationHint.textContent = 'Tanggal kembali tidak boleh lebih awal dari tanggal peminjaman.';
                } else if (diffDays > 14) {
                    durationHint.style.color = '#ce2f21';
                    durationHint.textContent = `Durasi ${diffDays} hari melebihi batas maksimal 14 hari.`;
                } else {
                    durationHint.style.color = '#166534';
                    durationHint.textContent = `Durasi peminjaman: ${diffDays} hari (maksimal 14 hari).`;
                }
            }

            function closeModal() {
                modal.classList.remove('open');
            }

            document.querySelectorAll('.btn-ajukan').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    idAsetInput.value = this.dataset.id;
                    namaEl.textContent = this.dataset.nama;
                    detailEl.textContent = `${this.dataset.tag} • Lokasi: ${this.dataset.lokasi}`;
                    tglPinjam.value = formatIsoDate(new Date());
                    tglKembali.value = '';
                    syncDateBounds();
                    modal.classList.add('open');
                });
            });

            tglPinjam.addEventListener('change', syncDateBounds);
            tglKembali.addEventListener('change', updateDurationText);

            formPinjam.addEventListener('submit', function(e) {
                const start = new Date(tglPinjam.value + 'T00:00:00');
                const end = new Date(tglKembali.value + 'T00:00:00');
                const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));
                if (diffDays < 0 || diffDays > 14) {
                    e.preventDefault();
                    updateDurationText();
                }
            });

            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
            });
        })();
    </script>
</body>

</html>