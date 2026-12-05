<?php
require_once './includes/auth.php';
requireAuth(['admin']);
require_once './config/connection.php';
require_once './includes/helpers.php';

/** @var mysqli $conn */

/**
 * Memeriksa apakah IPv4 termasuk jaringan lokal (Private RFC 1918 atau Loopback).
 */
function isLocalOrPrivateIpv4(string $ip): bool
{
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return false;
    }
    $isPrivate = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE) === false;
    $isLoopback = strncmp($ip, '127.', 4) === 0;
    return $isPrivate || $isLoopback;
}

/**
 * Fungsi pemindaian single IP menggunakan SNMP (jika tersedia), Ping, dan ARP lokal.
 */
function scanSingleIpAddress(string $ip, string $community = 'public', bool $simulate = false): ?array
{
    if (!isLocalOrPrivateIpv4($ip)) {
        return null;
    }

    // Mode Simulasi untuk demo tanpa perangkat jaringan fisik
    if ($simulate) {
        $lastOctet = (int) substr(strrchr($ip, '.'), 1);
        $sampleDevices = [
            1   => ['hostname' => 'GW-MikroTik-RB2011', 'tipe' => 'Router', 'mac' => 'DC:2C:6E:10:44:01', 'uptime' => '14 days, 06:22:10'],
            2   => ['hostname' => 'SW-Cisco-2960-Lab1', 'tipe' => 'Switch', 'mac' => '00:1A:2B:3C:4D:02', 'uptime' => '32 days, 11:05:44'],
            10  => ['hostname' => 'AP-Unifi-RuangServer', 'tipe' => 'Access Point', 'mac' => '74:83:C2:99:18:10', 'uptime' => '7 days, 19:40:12'],
            20  => ['hostname' => 'SRV-Proxmox-Node01', 'tipe' => 'Server', 'mac' => 'B4:2E:99:A1:77:20', 'uptime' => '45 days, 02:15:09'],
            50  => ['hostname' => 'PRN-Epson-L3110-TU', 'tipe' => 'Printer', 'mac' => 'A4:EE:57:31:09:50', 'uptime' => '3 days, 08:12:33'],
        ];
        if (isset($sampleDevices[$lastOctet])) {
            $dev = $sampleDevices[$lastOctet];
            return [
                'ip_address'     => $ip,
                'mac_address'    => $dev['mac'],
                'hostname'       => $dev['hostname'],
                'tipe_perangkat' => $dev['tipe'],
                'uptime'         => $dev['uptime'],
                'status_koneksi' => 'online',
            ];
        }
        return null;
    }

    $hostname = '';
    $uptime = '-';
    $tipe = 'Network Device';
    $isOnline = false;

    // 1. Coba query SNMP v2c jika ekstensi php_snmp aktif di PHP/XAMPP
    if (function_exists('snmp2_get')) {
        @snmp_set_quick_print(true);
        $sysName = @snmp2_get($ip, $community, '1.3.6.1.2.1.1.5.0', 300000, 1);
        if ($sysName !== false && $sysName !== '') {
            $isOnline = true;
            $hostname = trim((string) $sysName, "\" \t\n\r\0\x0B");
            $sysDescr = @snmp2_get($ip, $community, '1.3.6.1.2.1.1.1.0', 300000, 1);
            $sysUpTime = @snmp2_get($ip, $community, '1.3.6.1.2.1.1.3.0', 300000, 1);
            if ($sysUpTime !== false) {
                $uptime = trim((string) $sysUpTime, "\" \t\n\r\0\x0B");
            }
            if ($sysDescr !== false) {
                $descrLower = strtolower((string) $sysDescr);
                if (strpos($descrLower, 'router') !== false || strpos($descrLower, 'mikrotik') !== false) {
                    $tipe = 'Router';
                } elseif (strpos($descrLower, 'switch') !== false || strpos($descrLower, 'cisco') !== false) {
                    $tipe = 'Switch';
                } elseif (strpos($descrLower, 'windows') !== false || strpos($descrLower, 'linux') !== false) {
                    $tipe = 'Komputer / Server';
                } elseif (strpos($descrLower, 'printer') !== false) {
                    $tipe = 'Printer';
                }
            }
        }
    }

    // 2. Fallback ICMP Ping jika SNMP tidak merespons / ekstensi tidak aktif
    if (!$isOnline) {
        $isWindows = (stripos(PHP_OS, 'WIN') === 0);
        $cmd = $isWindows
            ? 'ping -n 1 -w 250 ' . escapeshellarg($ip)
            : 'ping -c 1 -W 1 ' . escapeshellarg($ip);
        $output = [];
        $exitCode = 1;
        @exec($cmd, $output, $exitCode);
        if ($exitCode === 0) {
            $isOnline = true;
            $resolved = @gethostbyaddr($ip);
            $hostname = ($resolved && $resolved !== $ip) ? $resolved : 'Host-' . str_replace('.', '-', $ip);
        }
    }

    if (!$isOnline) {
        return null;
    }

    // 3. Ambil MAC Address dari tabel ARP lokal
    $mac = '00:00:00:00:00:00';
    $arpOut = [];
    @exec('arp -a ' . escapeshellarg($ip), $arpOut);
    foreach ($arpOut as $line) {
        if (preg_match('/([0-9a-f]{2}[:-]){5}[0-9a-f]{2}/i', $line, $matches)) {
            $mac = strtoupper(str_replace('-', ':', $matches[0]));
            break;
        }
    }

    return [
        'ip_address'     => $ip,
        'mac_address'    => $mac,
        'hostname'       => $hostname !== '' ? $hostname : 'Unknown-Host',
        'tipe_perangkat' => $tipe,
        'uptime'         => $uptime,
        'status_koneksi' => 'online',
    ];
}

// Endpoint internal ringan (PHP Native di file yang sama) untuk memindai 1 IP per request agar Apache tidak crash
if (isset($_GET['ajax_scan']) && $_GET['ajax_scan'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    $ip = trim($_GET['ip'] ?? '');
    $community = trim($_GET['community'] ?? 'public');
    $simulate = (($_GET['simulate'] ?? '0') === '1');

    if (!isLocalOrPrivateIpv4($ip)) {
        echo json_encode([
            'ok'      => false,
            'found'   => false,
            'message' => 'Hanya IP Private atau Loopback yang diizinkan.',
        ]);
        exit;
    }

    $result = scanSingleIpAddress($ip, $community !== '' ? $community : 'public', $simulate);
    echo json_encode([
        'ok'     => true,
        'found'  => $result !== null,
        'device' => $result,
    ]);
    exit;
}

$error = '';
$success = '';

if (isset($_GET['msg'])) {
    $messages = [
        'draft_saved' => 'Perangkat hasil pindai berhasil disimpan ke tabel Draft Aset.',
        'verified'    => 'Draft perangkat berhasil diverifikasi dan ditambahkan ke Inventaris Aset resmi.',
        'rejected'    => 'Draft perangkat ditolak.',
        'deleted'     => 'Data draft berhasil dihapus.',
    ];
    $success = $messages[$_GET['msg']] ?? '';
}

$currentFile = basename($_SERVER['PHP_SELF']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_draft') {
        $rawJson = $_POST['devices_json'] ?? '[]';
        $devices = json_decode($rawJson, true);

        if (!is_array($devices) || empty($devices)) {
            $error = 'Tidak ada perangkat valid untuk disimpan ke draft.';
        } else {
            $stmtCheckDraft = mysqli_prepare($conn, "SELECT id_draf FROM draft_aset WHERE ip_address = ? AND status_verifikasi = 'pending'");
            $stmtInsDraft = mysqli_prepare($conn, "INSERT INTO draft_aset (ip_address, mac_address, hostname, tipe_perangkat, uptime, status_koneksi, status_verifikasi) VALUES (?, ?, ?, ?, ?, ?, 'pending')");

            $inserted = 0;
            foreach ($devices as $dev) {
                $ip = trim($dev['ip_address'] ?? '');
                if (!isLocalOrPrivateIpv4($ip)) {
                    continue;
                }
                $mac = substr(trim($dev['mac_address'] ?? '00:00:00:00:00:00'), 0, 30);
                $host = substr(trim($dev['hostname'] ?? 'Unknown'), 0, 120);
                $tipe = substr(trim($dev['tipe_perangkat'] ?? 'Network Device'), 0, 80);
                $uptime = substr(trim($dev['uptime'] ?? '-'), 0, 100);
                $koneksi = in_array($dev['status_koneksi'] ?? '', ['online', 'offline', 'unknown'], true) ? $dev['status_koneksi'] : 'online';

                mysqli_stmt_bind_param($stmtCheckDraft, "s", $ip);
                mysqli_stmt_execute($stmtCheckDraft);
                $exists = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCheckDraft));

                if (!$exists) {
                    mysqli_stmt_bind_param($stmtInsDraft, "ssssss", $ip, $mac, $host, $tipe, $uptime, $koneksi);
                    if (mysqli_stmt_execute($stmtInsDraft)) {
                        $inserted++;
                    }
                }
            }
            mysqli_stmt_close($stmtCheckDraft);
            mysqli_stmt_close($stmtInsDraft);

            if ($inserted > 0) {
                header("Location: {$currentFile}?msg=draft_saved");
                exit;
            }
            $error = 'Semua perangkat terpilih sudah ada di daftar draft yang menunggu verifikasi.';
        }
    } elseif ($action === 'verify_draft') {
        $idDraf = (int) ($_POST['id_draf'] ?? 0);
        $assetTag = trim($_POST['asset_tag'] ?? '');
        $namaPerangkat = trim($_POST['nama_perangkat'] ?? '');
        $idKategori = (int) ($_POST['id_kategori'] ?? 0);
        $idLokasi = (int) ($_POST['id_lokasi'] ?? 0);
        $hargaBeli = (float) ($_POST['harga_beli'] ?? 0);
        $tglPengadaan = trim($_POST['tanggal_pengadaan'] ?? date('Y-m-d'));
        $masaGaransi = trim($_POST['masa_garansi'] ?? '');
        $masaGaransiVal = ($masaGaransi !== '') ? $masaGaransi : date('Y-m-d', strtotime($tglPengadaan . ' +1 year'));

        if ($idDraf <= 0 || $assetTag === '' || $namaPerangkat === '' || $idKategori <= 0 || $idLokasi <= 0) {
            $error = 'Asset Tag, Nama Perangkat, Kategori, dan Lokasi wajib diisi saat verifikasi.';
        } else {
            $stmtDraf = mysqli_prepare($conn, "SELECT ip_address, mac_address, status_verifikasi FROM draft_aset WHERE id_draf = ?");
            mysqli_stmt_bind_param($stmtDraf, "i", $idDraf);
            mysqli_stmt_execute($stmtDraf);
            $draf = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtDraf));
            mysqli_stmt_close($stmtDraf);

            if (!$draf || $draf['status_verifikasi'] !== 'pending') {
                $error = 'Data draft tidak ditemukan atau sudah diproses sebelumnya.';
            } else {
                $stmtTag = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM aset WHERE asset_tag = ?");
                mysqli_stmt_bind_param($stmtTag, "s", $assetTag);
                mysqli_stmt_execute($stmtTag);
                $tagCount = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtTag))['total'] ?? 0);
                mysqli_stmt_close($stmtTag);

                if ($tagCount > 0) {
                    $error = 'Asset Tag sudah digunakan perangkat lain. Gunakan kode Asset Tag yang unik.';
                } else {
                    mysqli_begin_transaction($conn);
                    try {
                        $stmtInsAset = mysqli_prepare($conn, "INSERT INTO aset (id_kategori, id_lokasi, asset_tag, nama_perangkat, ip_address, mac_address, harga_beli, tanggal_pengadaan, masa_garansi, status_aset) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'tersedia')");
                        mysqli_stmt_bind_param(
                            $stmtInsAset,
                            "iissssdss",
                            $idKategori,
                            $idLokasi,
                            $assetTag,
                            $namaPerangkat,
                            $draf['ip_address'],
                            $draf['mac_address'],
                            $hargaBeli,
                            $tglPengadaan,
                            $masaGaransiVal
                        );
                        mysqli_stmt_execute($stmtInsAset);
                        mysqli_stmt_close($stmtInsAset);

                        $stmtUpdDraf = mysqli_prepare($conn, "UPDATE draft_aset SET status_verifikasi = 'verified' WHERE id_draf = ?");
                        mysqli_stmt_bind_param($stmtUpdDraf, "i", $idDraf);
                        mysqli_stmt_execute($stmtUpdDraf);
                        mysqli_stmt_close($stmtUpdDraf);

                        mysqli_commit($conn);
                        header("Location: {$currentFile}?msg=verified");
                        exit;
                    } catch (Throwable $e) {
                        mysqli_rollback($conn);
                        $error = 'Gagal memindahkan draft ke inventaris aset:' . $e->getMessage();
                    }
                }
            }
        }
    } elseif ($action === 'reject_draft') {
        $idDraf = (int) ($_POST['id_draf'] ?? 0);
        if ($idDraf > 0) {
            $stmtRej = mysqli_prepare($conn, "UPDATE draft_aset SET status_verifikasi = 'rejected' WHERE id_draf = ?");
            mysqli_stmt_bind_param($stmtRej, "i", $idDraf);
            if (mysqli_stmt_execute($stmtRej)) {
                mysqli_stmt_close($stmtRej);
                header("Location: {$currentFile}?msg=rejected");
                exit;
            }
            mysqli_stmt_close($stmtRej);
            $error = 'Gagal menolak draft perangkat.';
        }
    } elseif ($action === 'delete_draft') {
        $idDraf = (int) ($_POST['id_draf'] ?? 0);
        if ($idDraf > 0) {
            $stmtDel = mysqli_prepare($conn, "DELETE FROM draft_aset WHERE id_draf = ?");
            mysqli_stmt_bind_param($stmtDel, "i", $idDraf);
            if (mysqli_stmt_execute($stmtDel)) {
                mysqli_stmt_close($stmtDel);
                header("Location: {$currentFile}?msg=deleted");
                exit;
            }
            mysqli_stmt_close($stmtDel);
            $error = 'Gagal menghapus draft perangkat.';
        }
    }
}

$kategoriList = [];
$resKat = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
if ($resKat) {
    while ($r = mysqli_fetch_assoc($resKat)) {
        $kategoriList[] = $r;
    }
}

$lokasiList = [];
$resLok = mysqli_query($conn, "SELECT id_lokasi, nama_lokasi FROM lokasi ORDER BY nama_lokasi ASC");
if ($resLok) {
    while ($r = mysqli_fetch_assoc($resLok)) {
        $lokasiList[] = $r;
    }
}

$draftList = [];
$stmtDraftList = mysqli_prepare($conn, "SELECT id_draf, ip_address, mac_address, hostname, tipe_perangkat, uptime, status_koneksi, status_verifikasi FROM draft_aset ORDER BY FIELD(status_verifikasi, 'pending', 'verified', 'rejected'), id_draf DESC");
mysqli_stmt_execute($stmtDraftList);
$resDraftList = mysqli_stmt_get_result($stmtDraftList);
while ($row = mysqli_fetch_assoc($resDraftList)) {
    $draftList[] = $row;
}
mysqli_stmt_close($stmtDraftList);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>SNMP Discovery - ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>

        <div class="main">
            <?php include './includes/header.php'; ?>

            <main class="content">
                <div class="page-title">
                    <h3>SNMP Discovery</h3>
                </div>

                <?php if ($error !== '') { ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php } ?>
                <?php if ($success !== '') { ?>
                    <div class="alert-success"><?= htmlspecialchars($success); ?></div>
                <?php } ?>

                <div class="card discovery-card">
                    <div class="scan-grid">
                        <div class="form-group">
                            <label for="scanStart">IP Awal</label>
                            <input type="text" id="scanStart" class="form-control" value="192.168.1.1" placeholder="mis. 192.168.1.1">
                        </div>
                        <div class="form-group">
                            <label for="scanEnd">IP Akhir</label>
                            <input type="text" id="scanEnd" class="form-control" value="192.168.1.25" placeholder="mis. 192.168.1.254">
                        </div>
                        <div class="form-group flex-bottom">
                            <div class="scan-buttons">
                                <button type="button" class="btn" id="btnStartScan">Mulai Pindai</button>
                                <button type="button" class="btn-hapus" id="btnCancelScan" style="display:none;">Batal</button>
                            </div>
                        </div>
                    </div>

                    <small id="ipClassHint" style="display:block; margin-top:8px; font-weight:600;"></small>

                    <div class="scan-options" style="margin-top:12px; display:flex; flex-wrap:wrap; gap:15px; align-items:center;">
                        <div>
                            <label for="scanParallel">Kecepatan pindai:</label>
                            <select id="scanParallel" class="form-control">
                                <option value="1" selected>Aman (1 permintaan sekaligus)</option>
                                <option value="4">Sedang (4 sekaligus, belum teruji)</option>
                                <option value="8">Cepat (8 sekaligus, berisiko di XAMPP)</option>
                            </select>
                        </div>
                        <div>
                            <label for="snmpCommunity">SNMP Community:</label>
                            <input type="text" id="snmpCommunity" class="form-control" value="public" placeholder="public">
                        </div>
                        <div style="padding-top:18px;">
                            <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                                <input type="checkbox" id="scanSimulate">
                                <span>Mode Simulasi Lab (Demo tanpa perangkat fisik)</span>
                            </label>
                        </div>
                    </div>
                    <small style="display:block; margin-top:8px; color:#666;">
                        Jika muncul "Koneksi ke server gagal", gunakan mode kecepatan Aman. Centang <strong>Mode Simulasi Lab</strong> untuk memindai sampel perangkat jaringan virtual (oktet akhir .1, .2, .10, .20, .50).
                    </small>
                </div>

                <div class="table-container">
                    <div class="table-header">
                        <div class="table-title">
                            <h2>Perangkat Ditemukan (Hasil Pindai Sesi Ini)</h2>
                            <span class="badge-green" id="foundCount">0 Terdeteksi</span>
                        </div>
                        <span class="text-muted text-sm" id="resultHint">Isi rentang IP lalu klik Mulai Pindai.</span>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>ALAMAT IP</th>
                                    <th>ALAMAT MAC</th>
                                    <th>NAMA SISTEM & TIPE</th>
                                    <th>STATUS</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="resultBody">
                                <tr id="emptyRow">
                                    <td colspan="6" class="empty-state">Belum ada hasil pemindaian.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer-action" id="saveAllWrap" style="display:none; margin-top:15px;">
                        <form method="POST" action="<?= htmlspecialchars($currentFile); ?>" id="formSaveAll">
                            <input type="hidden" name="action" value="save_draft">
                            <input type="hidden" name="devices_json" id="devicesJsonAll">
                            <button type="submit" class="btn btn-large" id="btnSaveAll">
                                + Simpan Semua ke Draft <span class="badge-red" id="saveAllCount">(0 Perangkat)</span>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-container" style="margin-top:25px;">
                    <div class="table-header">
                        <div class="table-title">
                            <h2>Antrean Verifikasi Draft Aset</h2>
                        </div>
                        <span class="text-muted text-sm">Verifikasi perangkat hasil discovery untuk dimasukkan ke tabel Inventaris Aset resmi.</span>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>HOSTNAME / TIPE</th>
                                    <th>IP & MAC ADDRESS</th>
                                    <th>UPTIME</th>
                                    <th>KONEKSI</th>
                                    <th>VERIFIKASI</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($draftList)) { ?>
                                    <tr>
                                        <td colspan="6" class="empty-state">Belum ada data di tabel Draft Aset.</td>
                                    </tr>
                                <?php } else { ?>
                                    <?php foreach ($draftList as $draf) { ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($draf['hostname'] ?: 'Unknown'); ?></strong>
                                                <p><?= htmlspecialchars($draf['tipe_perangkat'] ?: 'Network Device'); ?></p>
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($draf['ip_address']); ?></strong>
                                                <p><?= htmlspecialchars($draf['mac_address'] ?: '-'); ?></p>
                                            </td>
                                            <td><?= htmlspecialchars($draf['uptime'] ?: '-'); ?></td>
                                            <td>
                                                <span class="<?= $draf['status_koneksi'] === 'online' ? 'badge-green' : 'badge-red'; ?>">
                                                    <?= ucfirst(htmlspecialchars($draf['status_koneksi'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $vClass = 'badge-yellow';
                                                if ($draf['status_verifikasi'] === 'verified') {
                                                    $vClass = 'badge-green';
                                                } elseif ($draf['status_verifikasi'] === 'rejected') {
                                                    $vClass = 'badge-red';
                                                }
                                                ?>
                                                <span class="<?= $vClass; ?>">
                                                    <?= ucfirst(htmlspecialchars($draf['status_verifikasi'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-cell">
                                                    <?php if ($draf['status_verifikasi'] === 'pending') { ?>
                                                        <button type="button" class="btn btn-verify-draft"
                                                            data-id="<?= (int) $draf['id_draf']; ?>"
                                                            data-host="<?= htmlspecialchars($draf['hostname'] ?: '', ENT_QUOTES); ?>"
                                                            data-ip="<?= htmlspecialchars($draf['ip_address'], ENT_QUOTES); ?>"
                                                            data-mac="<?= htmlspecialchars($draf['mac_address'] ?: '', ENT_QUOTES); ?>">
                                                            Verifikasi
                                                        </button>
                                                        <form method="POST" action="<?= htmlspecialchars($currentFile); ?>" onsubmit="return confirm('Tolak perangkat draft ini?');">
                                                            <input type="hidden" name="action" value="reject_draft">
                                                            <input type="hidden" name="id_draf" value="<?= (int) $draf['id_draf']; ?>">
                                                            <button type="submit" class="btn-hapus">Tolak</button>
                                                        </form>
                                                    <?php } else { ?>
                                                        <form method="POST" action="<?= htmlspecialchars($currentFile); ?>" onsubmit="return confirm('Hapus riwayat draft ini?');">
                                                            <input type="hidden" name="action" value="delete_draft">
                                                            <input type="hidden" name="id_draf" value="<?= (int) $draf['id_draf']; ?>">
                                                            <button type="submit" class="btn-hapus">Hapus</button>
                                                        </form>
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

    <form method="POST" action="<?= htmlspecialchars($currentFile); ?>" id="formSaveSingle" style="display:none;">
        <input type="hidden" name="action" value="save_draft">
        <input type="hidden" name="devices_json" id="devicesJsonSingle">
    </form>

    <div class="modal-overlay" id="modalVerifyDraft" role="dialog" aria-modal="true">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Verifikasi & Daftarkan ke Aset</h3>
                <button type="button" class="modal-close" id="closeVerifyModal">&times;</button>
            </div>
            <form method="POST" action="<?= htmlspecialchars($currentFile); ?>">
                <input type="hidden" name="action" value="verify_draft">
                <input type="hidden" name="id_draf" id="verifyIdDraf">

                <div class="form-tambah">
                    <label>IP / MAC Terdeteksi</label>
                    <input type="text" id="verifyIpMac" class="form-control" readonly>
                </div>
                <div class="form-tambah">
                    <label for="verifyAssetTag">Asset Tag (Kode Inventaris)</label>
                    <input type="text" id="verifyAssetTag" name="asset_tag" class="form-control" required placeholder="Contoh: AST-NET-001">
                </div>
                <div class="form-tambah">
                    <label for="verifyNamaPerangkat">Nama Perangkat</label>
                    <input type="text" id="verifyNamaPerangkat" name="nama_perangkat" class="form-control" required>
                </div>
                <div class="form-tambah">
                    <label for="verifyKategori">Kategori Perangkat</label>
                    <select id="verifyKategori" name="id_kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategoriList as $kat) { ?>
                            <option value="<?= (int) $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-tambah">
                    <label for="verifyLokasi">Lokasi Penempatan</label>
                    <select id="verifyLokasi" name="id_lokasi" class="form-control" required>
                        <option value="">-- Pilih Lokasi --</option>
                        <?php foreach ($lokasiList as $lok) { ?>
                            <option value="<?= (int) $lok['id_lokasi']; ?>"><?= htmlspecialchars($lok['nama_lokasi']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-tambah">
                    <label for="verifyHarga">Harga Beli (Rp)</label>
                    <input type="number" id="verifyHarga" name="harga_beli" class="form-control" min="0" step="1000" value="0">
                </div>
                <div class="form-tambah">
                    <label for="verifyTgl">Tanggal Pengadaan</label>
                    <input type="date" id="verifyTgl" name="tanggal_pengadaan" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                </div>
                <div class="form-tambah">
                    <label for="verifyGaransi">Masa Garansi</label>
                    <input type="date" id="verifyGaransi" name="masa_garansi" class="form-control" value="<?= date('Y-m-d', strtotime('+1 year')); ?>" required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelVerifyModal">Batal</button>
                    <button type="submit" class="btn">Simpan ke Inventaris Aset</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            const currentEndpoint = <?= json_encode($currentFile); ?>;
            const inputStart = document.getElementById('scanStart');
            const inputEnd = document.getElementById('scanEnd');
            const ipClassHint = document.getElementById('ipClassHint');
            const btnStart = document.getElementById('btnStartScan');
            const btnCancel = document.getElementById('btnCancelScan');
            const resultBody = document.getElementById('resultBody');
            const foundCountEl = document.getElementById('foundCount');
            const resultHintEl = document.getElementById('resultHint');
            const saveAllWrap = document.getElementById('saveAllWrap');
            const saveAllCountEl = document.getElementById('saveAllCount');
            const devicesJsonAll = document.getElementById('devicesJsonAll');
            const devicesJsonSingle = document.getElementById('devicesJsonSingle');
            const formSaveSingle = document.getElementById('formSaveSingle');

            let isScanning = false;
            let abortController = null;
            let discoveredDevices = [];

            function classifySingleIp(ip) {
                const parts = ip.trim().split('.');
                if (parts.length !== 4) return 'invalid';
                const p = [];
                for (let i = 0; i < 4; i++) {
                    if (parts[i] === '') return 'invalid';
                    const n = Number(parts[i]);
                    if (!Number.isInteger(n) || n < 0 || n > 255) return 'invalid';
                    p.push(n);
                }
                if (p[0] === 10) return 'private-a';
                if (p[0] === 172 && p[1] >= 16 && p[1] <= 31) return 'private-b';
                if (p[0] === 192 && p[1] === 168) return 'private-c';
                if (p[0] === 127) return 'loopback';
                return 'public';
            }

            function classifyIpRange(startIp, endIp) {
                if (!startIp.trim() && !endIp.trim()) {
                    ipClassHint.textContent = '';
                    return false;
                }

                const startType = classifySingleIp(startIp);
                const endType = classifySingleIp(endIp);

                if (startType === 'invalid' || endType === 'invalid') {
                    ipClassHint.style.color = '#dc2626';
                    ipClassHint.textContent = 'Format alamat IPv4 belum valid.';
                    return false;
                }

                if (startType === 'public' || endType === 'public') {
                    ipClassHint.style.color = '#d97706';
                    ipClassHint.textContent = 'Peringatan: Rentang mencakup IP Public. Pemindaian hanya diizinkan untuk jaringan lokal (IP Private / Loopback).';
                    return false;
                }

                if (startType === 'loopback' || endType === 'loopback') {
                    ipClassHint.style.color = '#059669';
                    ipClassHint.textContent = 'Terdeteksi: Loopback / Localhost (127.0.0.0/8) — aman untuk uji SNMP Agent lokal.';
                    return true;
                }

                const kelas = startType === 'private-a' ? 'Kelas A (10.0.0.0/8)' :
                    startType === 'private-b' ? 'Kelas B (172.16.0.0/12)' :
                    'Kelas C (192.168.0.0/16)';
                ipClassHint.style.color = '#059669';
                ipClassHint.textContent = 'Terdeteksi: IP Private ' + kelas + ' — aman untuk pemindaian LAN.';
                return true;
            }

            inputStart.addEventListener('input', function() {
                classifyIpRange(inputStart.value, inputEnd.value);
            });
            inputEnd.addEventListener('input', function() {
                classifyIpRange(inputStart.value, inputEnd.value);
            });
            classifyIpRange(inputStart.value, inputEnd.value);

            function ipToLong(ip) {
                const parts = ip.trim().split('.');
                if (parts.length !== 4) return null;
                let num = 0;
                for (let i = 0; i < 4; i++) {
                    const octet = Number(parts[i]);
                    if (!Number.isInteger(octet) || octet < 0 || octet > 255) return null;
                    num = (num * 256) + octet;
                }
                return num;
            }

            function longToIp(num) {
                return [
                    (num >>> 24) & 255,
                    (num >>> 16) & 255,
                    (num >>> 8) & 255,
                    num & 255
                ].join('.');
            }

            function escapeHtml(str) {
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function updateSummary() {
                const total = discoveredDevices.length;
                foundCountEl.textContent = total + ' Terdeteksi';
                saveAllCountEl.textContent = '(' + total + ' Perangkat)';
                devicesJsonAll.value = JSON.stringify(discoveredDevices);
                saveAllWrap.style.display = total > 0 ? 'block' : 'none';
            }

            function appendDeviceRow(dev, index) {
                const emptyRow = document.getElementById('emptyRow');
                if (emptyRow) emptyRow.remove();

                const tr = document.createElement('tr');
                tr.innerHTML =
                    '<td>' + (index + 1) + '</td>' +
                    '<td><strong>' + escapeHtml(dev.ip_address) + '</strong></td>' +
                    '<td>' + escapeHtml(dev.mac_address) + '</td>' +
                    '<td><strong>' + escapeHtml(dev.hostname) + '</strong><p>' + escapeHtml(dev.tipe_perangkat) + ' &bull; Uptime: ' + escapeHtml(dev.uptime) + '</p></td>' +
                    '<td><span class="badge-green">Online</span></td>' +
                    '<td><button type="button" class="btn btn-save-one" data-idx="' + index + '">+ Draft</button></td>';

                tr.querySelector('.btn-save-one').addEventListener('click', function() {
                    const idx = Number(this.dataset.idx);
                    devicesJsonSingle.value = JSON.stringify([discoveredDevices[idx]]);
                    formSaveSingle.submit();
                });

                resultBody.appendChild(tr);
            }

            btnStart.addEventListener('click', async function() {
                if (isScanning) return;

                const startIp = inputStart.value;
                const endIp = inputEnd.value;

                if (!classifyIpRange(startIp, endIp)) {
                    alert('Pastikan rentang IP valid dan termasuk jaringan lokal (IP Private atau Loopback).');
                    return;
                }

                const parallel = Math.max(1, Number(document.getElementById('scanParallel').value) || 1);
                const community = document.getElementById('snmpCommunity').value.trim() || 'public';
                const simulate = document.getElementById('scanSimulate').checked ? '1' : '0';

                const startLong = ipToLong(startIp);
                const endLong = ipToLong(endIp);

                if (startLong === null || endLong === null || startLong > endLong) {
                    alert('Rentang IP Awal harus lebih kecil atau sama dengan IP Akhir.');
                    return;
                }

                const totalHosts = (endLong - startLong) + 1;
                if (totalHosts > 255) {
                    alert('Maksimal rentang pemindaian adalah 255 host dalam satu sesi.');
                    return;
                }

                isScanning = true;
                abortController = new AbortController();
                discoveredDevices = [];
                resultBody.innerHTML = '<tr id="emptyRow"><td colspan="6" class="empty-state">Sedang memindai jaringan...</td></tr>';
                updateSummary();

                btnStart.disabled = true;
                btnCancel.style.display = 'inline-block';

                const ipQueue = [];
                for (let cur = startLong; cur <= endLong; cur++) {
                    ipQueue.push(longToIp(cur));
                }

                let scannedCount = 0;

                async function worker() {
                    while (ipQueue.length > 0 && isScanning) {
                        const targetIp = ipQueue.shift();
                        resultHintEl.textContent = 'Memindai ' + targetIp + ' (' + (scannedCount + 1) + '/' + totalHosts + ')...';
                        try {
                            const url = currentEndpoint + '?ajax_scan=1&ip=' + encodeURIComponent(targetIp) +
                                '&community=' + encodeURIComponent(community) + '&simulate=' + simulate;
                            const resp = await fetch(url, {
                                signal: abortController.signal
                            });
                            const data = await resp.json();
                            if (data && data.found && data.device) {
                                const newIndex = discoveredDevices.length;
                                discoveredDevices.push(data.device);
                                appendDeviceRow(data.device, newIndex);
                                updateSummary();
                            }
                        } catch (err) {
                            if (err.name === 'AbortError') break;
                        }
                        scannedCount++;
                    }
                }

                const workers = [];
                for (let w = 0; w < parallel; w++) {
                    workers.push(worker());
                }
                await Promise.all(workers);

                isScanning = false;
                btnStart.disabled = false;
                btnCancel.style.display = 'none';

                if (discoveredDevices.length === 0) {
                    resultBody.innerHTML = '<tr id="emptyRow"><td colspan="6" class="empty-state">Tidak ada perangkat aktif ditemukan pada rentang tersebut.</td></tr>';
                }
                resultHintEl.textContent = 'Pemindaian selesai (' + scannedCount + ' IP diperiksa).';
            });

            btnCancel.addEventListener('click', function() {
                if (!isScanning) return;
                isScanning = false;
                if (abortController) abortController.abort();
                resultHintEl.textContent = 'Pemindaian dibatalkan oleh pengguna.';
            });

            const modalVerify = document.getElementById('modalVerifyDraft');
            const closeVerify = document.getElementById('closeVerifyModal');
            const cancelVerify = document.getElementById('cancelVerifyModal');

            document.querySelectorAll('.btn-verify-draft').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    document.getElementById('verifyIdDraf').value = id;
                    document.getElementById('verifyIpMac').value = this.dataset.ip + ' (' + (this.dataset.mac || '-') + ')';
                    document.getElementById('verifyNamaPerangkat').value = this.dataset.host || ('Perangkat-' + this.dataset.ip);
                    document.getElementById('verifyAssetTag').value = 'AST-' + String(id).padStart(4, '0');
                    modalVerify.classList.add('open');
                });
            });

            function closeModal() {
                modalVerify.classList.remove('open');
            }
            closeVerify.addEventListener('click', closeModal);
            cancelVerify.addEventListener('click', closeModal);
            modalVerify.addEventListener('click', function(e) {
                if (e.target === modalVerify) closeModal();
            });
        })();
    </script>
</body>

</html>