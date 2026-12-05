<?php
require_once './includes/auth.php';
requireAuth(['admin']);
require_once './config/connection.php';
require_once './includes/helpers.php';

/** @var mysqli $conn */

$error = '';
$success = '';
$allStatuses = ['tersedia', 'dipakai', 'maintenance', 'afkir'];
$manualStatuses = ['tersedia', 'afkir'];

if (isset($_GET['msg'])) {
    $messages = [
        'added' => 'Perangkat berhasil ditambahkan.',
        'updated' => 'Data perangkat berhasil diperbarui.',
        'deleted' => 'Perangkat berhasil dihapus.',
    ];
    $success = $messages[$_GET['msg']] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $idAset = (int) ($_POST['id_aset'] ?? 0);
        $idKategori = (int) ($_POST['id_kategori'] ?? 0);
        $idLokasi = (int) ($_POST['id_lokasi'] ?? 0);
        $assetTag = trim($_POST['asset_tag'] ?? '');
        $namaPerangkat = trim($_POST['nama_perangkat'] ?? '');
        $ipAddress = trim($_POST['ip_address'] ?? '');
        $macAddress = trim($_POST['mac_address'] ?? '');
        $hargaBeli = (float) ($_POST['harga_beli'] ?? 0);
        $tglPengadaan = trim($_POST['tanggal_pengadaan'] ?? '');
        $masaGaransi = trim($_POST['masa_garansi'] ?? '');
        $statusInput = $_POST['status_aset'] ?? 'tersedia';

        if (!in_array($statusInput, $manualStatuses, true)) {
            $statusInput = 'tersedia';
        }

        if ($idKategori <= 0 || $idLokasi <= 0 || $assetTag === '' || $namaPerangkat === '' || $tglPengadaan === '' || $masaGaransi === '') {
            $error = 'Kategori, lokasi, asset tag, nama perangkat, tanggal pengadaan, dan masa garansi wajib diisi.';
        } elseif ($action === 'add') {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO aset (id_kategori, id_lokasi, asset_tag, nama_perangkat, ip_address, mac_address, harga_beli, tanggal_pengadaan, masa_garansi, status_aset)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param(
                $stmt,
                "iissssdsss",
                $idKategori,
                $idLokasi,
                $assetTag,
                $namaPerangkat,
                $ipAddress,
                $macAddress,
                $hargaBeli,
                $tglPengadaan,
                $masaGaransi,
                $statusInput
            );
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: devices.php?msg=added");
                exit;
            }
            $error = 'Gagal menambahkan perangkat.';
            mysqli_stmt_close($stmt);
        } elseif ($idAset > 0) {
            // Cek status aktual di database agar status transaksi aktif (dipakai/maintenance) tidak tertimpa
            $stmtCek = mysqli_prepare($conn, "SELECT status_aset FROM aset WHERE id_aset = ? LIMIT 1");
            mysqli_stmt_bind_param($stmtCek, "i", $idAset);
            mysqli_stmt_execute($stmtCek);
            $currentRow = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCek));
            mysqli_stmt_close($stmtCek);

            if (!$currentRow) {
                $error = 'Perangkat tidak ditemukan.';
            } else {
                $currentStatus = $currentRow['status_aset'];
                $finalStatus = in_array($currentStatus, ['dipakai', 'maintenance'], true)
                    ? $currentStatus
                    : $statusInput;

                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE aset
                     SET id_kategori = ?, id_lokasi = ?, asset_tag = ?, nama_perangkat = ?, ip_address = ?, mac_address = ?, harga_beli = ?, tanggal_pengadaan = ?, masa_garansi = ?, status_aset = ?
                     WHERE id_aset = ?"
                );
                mysqli_stmt_bind_param(
                    $stmt,
                    "iissssdsssi",
                    $idKategori,
                    $idLokasi,
                    $assetTag,
                    $namaPerangkat,
                    $ipAddress,
                    $macAddress,
                    $hargaBeli,
                    $tglPengadaan,
                    $masaGaransi,
                    $finalStatus,
                    $idAset
                );
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: devices.php?msg=updated");
                    exit;
                }
                $error = 'Gagal memperbarui data perangkat.';
                mysqli_stmt_close($stmt);
            }
        }
    } elseif ($action === 'delete') {
        $idAset = (int) ($_POST['id_aset'] ?? 0);
        if ($idAset > 0) {
            $stmtRef1 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE id_aset = ?");
            mysqli_stmt_bind_param($stmtRef1, "i", $idAset);
            mysqli_stmt_execute($stmtRef1);
            $cntPinjam = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtRef1))['total'] ?? 0);
            mysqli_stmt_close($stmtRef1);

            $stmtRef2 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM pemeliharaan WHERE id_aset = ?");
            mysqli_stmt_bind_param($stmtRef2, "i", $idAset);
            mysqli_stmt_execute($stmtRef2);
            $cntMaint = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtRef2))['total'] ?? 0);
            mysqli_stmt_close($stmtRef2);

            if ($cntPinjam > 0 || $cntMaint > 0) {
                $error = 'Perangkat tidak dapat dihapus karena masih memiliki riwayat peminjaman atau pemeliharaan.';
            } else {
                $stmtDel = mysqli_prepare($conn, "DELETE FROM aset WHERE id_aset = ?");
                mysqli_stmt_bind_param($stmtDel, "i", $idAset);
                if (mysqli_stmt_execute($stmtDel)) {
                    mysqli_stmt_close($stmtDel);
                    header("Location: devices.php?msg=deleted");
                    exit;
                }
                $error = 'Gagal menghapus perangkat.';
                mysqli_stmt_close($stmtDel);
            }
        }
    }
}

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

$filterStatus = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "SELECT a.*, k.nama_kategori, l.nama_lokasi
        FROM aset a
        INNER JOIN kategori k ON a.id_kategori = k.id_kategori
        INNER JOIN lokasi l ON a.id_lokasi = l.id_lokasi
        WHERE 1=1";
$types = '';
$params = [];

if ($filterStatus !== '' && in_array($filterStatus, $allStatuses, true)) {
    $sql .= " AND a.status_aset = ?";
    $types .= 's';
    $params[] = $filterStatus;
}

if ($search !== '') {
    $sql .= " AND (a.nama_perangkat LIKE ? OR a.asset_tag LIKE ? OR a.ip_address LIKE ? OR a.mac_address LIKE ?)";
    $like = '%' . $search . '%';
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}

$sql .= " ORDER BY a.id_aset DESC";

$stmtList = mysqli_prepare($conn, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmtList, $types, ...$params);
}
mysqli_stmt_execute($stmtList);
$resList = mysqli_stmt_get_result($stmtList);
$devices = [];
while ($row = mysqli_fetch_assoc($resList)) {
    $devices[] = $row;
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
    <title>Devices - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-header-flex">
                    <div class="page-title">
                        <h3>Devices (Inventaris Aset TI)</h3>
                    </div>
                    <button type="button" class="btn" id="btnOpenAddDevice">
                        <i class="fa-solid fa-plus"></i> Tambah Perangkat
                    </button>
                </div>

                <?php if ($error !== '') { ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php } ?>
                <?php if ($success !== '') { ?>
                    <div class="alert-success"><?= htmlspecialchars($success); ?></div>
                <?php } ?>
                <?php if (empty($kategoriList) || empty($lokasiList)) { ?>
                    <div class="alert-error">
                        Master data <strong>Kategori</strong> atau <strong>Lokasi</strong> masih kosong. Tambahkan minimal 1 kategori dan 1 lokasi terlebih dahulu sebelum menambah perangkat.
                    </div>
                <?php } ?>

                <div class="box">
                    <form method="GET" action="devices.php" class="filter-bar" style="grid-template-columns: 1fr 2fr auto;">
                        <div class="form-group">
                            <label for="filterStatus">Status Aset</label>
                            <select name="status" id="filterStatus" class="form-control">
                                <option value="">Semua Status</option>
                                <?php foreach ($allStatuses as $st) { ?>
                                    <option value="<?= $st; ?>" <?= $filterStatus === $st ? 'selected' : ''; ?>>
                                        <?= ucfirst($st); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="filterQ">Cari Perangkat</label>
                            <input type="text" name="q" id="filterQ" class="form-control"
                                value="<?= htmlspecialchars($search); ?>"
                                placeholder="Nama perangkat, Asset Tag, IP, atau MAC...">
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn">Filter</button>
                            <?php if ($filterStatus !== '' || $search !== '') { ?>
                                <a href="./devices.php" class="btn-secondary">Reset</a>
                            <?php } ?>
                        </div>
                    </form>
                </div>

                <div class="box">
                    <h3>Daftar Perangkat Terdaftar</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Asset Tag</th>
                                    <th>Perangkat</th>
                                    <th>IP / MAC Address</th>
                                    <th>Kategori / Lokasi</th>
                                    <th>Harga Beli</th>
                                    <th>Garansi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($devices)) { ?>
                                    <tr>
                                        <td colspan="9" class="empty-state">Belum ada data perangkat di inventaris.</td>
                                    </tr>
                                <?php } else { ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($devices as $dev) { ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><strong><?= htmlspecialchars($dev['asset_tag']); ?></strong></td>
                                            <td><?= htmlspecialchars($dev['nama_perangkat']); ?></td>
                                            <td>
                                                <?= htmlspecialchars($dev['ip_address'] ?: '-'); ?><br>
                                                <span class="text-muted text-sm"><?= htmlspecialchars($dev['mac_address'] ?: '-'); ?></span>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($dev['nama_kategori']); ?> /<br>
                                                <span class="text-muted text-sm"><?= htmlspecialchars($dev['nama_lokasi']); ?></span>
                                            </td>
                                            <td>Rp <?= number_format((float) $dev['harga_beli'], 0, ',', '.'); ?></td>
                                            <td><?= htmlspecialchars($dev['masa_garansi']); ?></td>
                                            <td>
                                                <span class="<?= getAsetBadgeClass($dev['status_aset']); ?>">
                                                    <?= htmlspecialchars(ucfirst($dev['status_aset'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-cell">
                                                    <button type="button" class="btn btn-edit-dev"
                                                        data-id="<?= (int) $dev['id_aset']; ?>"
                                                        data-kategori="<?= (int) $dev['id_kategori']; ?>"
                                                        data-lokasi="<?= (int) $dev['id_lokasi']; ?>"
                                                        data-tag="<?= htmlspecialchars($dev['asset_tag'], ENT_QUOTES); ?>"
                                                        data-nama="<?= htmlspecialchars($dev['nama_perangkat'], ENT_QUOTES); ?>"
                                                        data-ip="<?= htmlspecialchars($dev['ip_address'], ENT_QUOTES); ?>"
                                                        data-mac="<?= htmlspecialchars($dev['mac_address'], ENT_QUOTES); ?>"
                                                        data-harga="<?= htmlspecialchars((string) $dev['harga_beli'], ENT_QUOTES); ?>"
                                                        data-pengadaan="<?= htmlspecialchars($dev['tanggal_pengadaan'], ENT_QUOTES); ?>"
                                                        data-garansi="<?= htmlspecialchars($dev['masa_garansi'], ENT_QUOTES); ?>"
                                                        data-status="<?= htmlspecialchars($dev['status_aset'], ENT_QUOTES); ?>">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="devices.php" onsubmit="return confirm('Hapus perangkat ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id_aset" value="<?= (int) $dev['id_aset']; ?>">
                                                        <button type="submit" class="btn-hapus">Hapus</button>
                                                    </form>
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

    <!-- Modal Tambah / Edit Perangkat -->
    <div class="modal-overlay" id="modalDevice" role="dialog" aria-modal="true">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalDeviceTitle">Tambah Perangkat</h3>
                <button type="button" class="modal-close" id="closeModalDevice">&times;</button>
            </div>
            <form method="POST" action="devices.php">
                <input type="hidden" name="action" id="devAction" value="add">
                <input type="hidden" name="id_aset" id="devId">

                <div class="form-grid-2">
                    <div class="form-tambah">
                        <label for="devTag">Asset Tag</label>
                        <input type="text" id="devTag" name="asset_tag" class="form-control" required placeholder="AST-001">
                    </div>
                    <div class="form-tambah">
                        <label for="devNama">Nama Perangkat</label>
                        <input type="text" id="devNama" name="nama_perangkat" class="form-control" required placeholder="Laptop Dell XPS 15">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-tambah">
                        <label for="devKategori">Kategori</label>
                        <select id="devKategori" name="id_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategoriList as $kat) { ?>
                                <option value="<?= (int) $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-tambah">
                        <label for="devLokasi">Lokasi</label>
                        <select id="devLokasi" name="id_lokasi" class="form-control" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php foreach ($lokasiList as $lok) { ?>
                                <option value="<?= (int) $lok['id_lokasi']; ?>"><?= htmlspecialchars($lok['nama_lokasi']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-tambah">
                        <label for="devIp">IP Address</label>
                        <input type="text" id="devIp" name="ip_address" class="form-control" placeholder="192.168.1.10">
                    </div>
                    <div class="form-tambah">
                        <label for="devMac">MAC Address</label>
                        <input type="text" id="devMac" name="mac_address" class="form-control" placeholder="AA:BB:CC:DD:EE:FF">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-tambah">
                        <label for="devHarga">Harga Beli (Rp)</label>
                        <input type="number" step="0.01" min="0" id="devHarga" name="harga_beli" class="form-control" value="0" required>
                    </div>
                    <div class="form-tambah">
                        <label for="devStatus">Status Aset</label>
                        <select id="devStatus" name="status_aset" class="form-control" required>
                            <option value="tersedia">Tersedia</option>
                            <option value="afkir">Afkir</option>
                        </select>
                        <small id="devStatusLockHint" class="text-muted text-sm" style="display:none; margin-top:4px; color:#b45309;"></small>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-tambah">
                        <label for="devPengadaan">Tanggal Pengadaan</label>
                        <input type="date" id="devPengadaan" name="tanggal_pengadaan" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-tambah">
                        <label for="devGaransi">Masa Garansi</label>
                        <input type="date" id="devGaransi" name="masa_garansi" class="form-control" value="<?= date('Y-m-d', strtotime('+1 year')); ?>" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelModalDevice">Batal</button>
                    <button type="submit" class="btn">Simpan Perangkat</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('modalDevice');
            const titleEl = document.getElementById('modalDeviceTitle');
            const actionEl = document.getElementById('devAction');
            const idEl = document.getElementById('devId');
            const statusSelect = document.getElementById('devStatus');
            const statusHint = document.getElementById('devStatusLockHint');

            function resetStatusSelect(statusValue) {
                // Hapus opsi transaksi sementara jika sebelumnya pernah ditambahkan
                const tempOpt = statusSelect.querySelector('option[data-locked="1"]');
                if (tempOpt) tempOpt.remove();

                if (statusValue === 'dipakai' || statusValue === 'maintenance') {
                    const lockedOpt = document.createElement('option');
                    lockedOpt.value = statusValue;
                    lockedOpt.textContent = statusValue.charAt(0).toUpperCase() + statusValue.slice(1) + ' (Terkunci)';
                    lockedOpt.dataset.locked = '1';
                    statusSelect.appendChild(lockedOpt);
                    statusSelect.value = statusValue;
                    statusSelect.disabled = true;

                    statusHint.style.display = 'block';
                    statusHint.textContent = statusValue === 'dipakai'
                        ? 'Status dikunci: selesaikan pengembalian melalui menu Peminjaman.'
                        : 'Status dikunci: selesaikan perbaikan melalui menu Maintenance.';
                } else {
                    statusSelect.disabled = false;
                    statusSelect.value = (statusValue === 'afkir') ? 'afkir' : 'tersedia';
                    statusHint.style.display = 'none';
                    statusHint.textContent = '';
                }
            }

            document.getElementById('btnOpenAddDevice').addEventListener('click', function () {
                titleEl.textContent = 'Tambah Perangkat';
                actionEl.value = 'add';
                idEl.value = '';
                document.getElementById('devTag').value = '';
                document.getElementById('devNama').value = '';
                document.getElementById('devIp').value = '';
                document.getElementById('devMac').value = '';
                document.getElementById('devHarga').value = '0';
                resetStatusSelect('tersedia');
                modal.classList.add('open');
            });

            document.querySelectorAll('.btn-edit-dev').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    titleEl.textContent = 'Edit Perangkat';
                    actionEl.value = 'edit';
                    idEl.value = this.dataset.id;
                    document.getElementById('devKategori').value = this.dataset.kategori;
                    document.getElementById('devLokasi').value = this.dataset.lokasi;
                    document.getElementById('devTag').value = this.dataset.tag;
                    document.getElementById('devNama').value = this.dataset.nama;
                    document.getElementById('devIp').value = this.dataset.ip;
                    document.getElementById('devMac').value = this.dataset.mac;
                    document.getElementById('devHarga').value = this.dataset.harga;
                    document.getElementById('devPengadaan').value = this.dataset.pengadaan;
                    document.getElementById('devGaransi').value = this.dataset.garansi;
                    resetStatusSelect(this.dataset.status);
                    modal.classList.add('open');
                });
            });

            function closeModal() {
                modal.classList.remove('open');
            }
            document.getElementById('closeModalDevice').addEventListener('click', closeModal);
            document.getElementById('cancelModalDevice').addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
        })();
    </script>
</body>

</html>