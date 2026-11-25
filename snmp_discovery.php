<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>ScoutWare IT</title>
</head>

<body>
    <div class="dashboard">
        <?php
        include './includes/sidebar.php';
        ?>

        <div class="main">
            <?php
            include './includes/header.php';
            ?>

            <!-- Main Content -->
            <main class="content">
                <div class="page-title">
                    <h3>SNMP Discovery</h3>
                </div>
                <div class="card discovery-card">

                    <div class="scan-grid">
                        <div class="form-group">
                            <label for="scanStart">IP Awal</label>
                            <input type="text" id="scanStart" class="form-control" placeholder="mis. 192.168.1.1">
                        </div>
                        <div class="form-group">
                            <label for="scanEnd">IP Akhir</label>
                            <input type="text" id="scanEnd" class="form-control" placeholder="mis. 192.168.1.254">
                        </div>
                        <div class="form-group">
                            <label for="scanCommunity">Community String (SNMP V2c)</label>
                            <select class="form-control" name="" id="">
                                <option hidden>-= Pilih Salah Satu =-</option>
                                <option value="public">Public</option>
                                <option value="private">Private</option>
                            </select>
                        </div>
                        <div class="form-group flex-bottom">
                            <div class="scan-buttons">
                                <button type="button" class="btn" id="btnStartScan">Mulai Pindai</button>
                                <!-- tombol batal muncul setelah klik tombol pindai -->
                                <button type="button" class="btn-hapus" id="btnCancelScan">Batal</button>
                            </div>
                        </div>
                    </div>

                    <div class="scan-options">
                        <label for="scanParallel">Kecepatan pindai:</label>
                        <select id="scanParallel" class="form-control">
                            <option value="1" selected>Aman (1 permintaan sekaligus)</option>
                            <option value="4">Sedang (4 sekaligus, belum teruji)</option>
                            <option value="8">Cepat (8 sekaligus, membuat Apache crash di XAMPP ini)</option>
                        </select>
                        <small>Jika muncul "Koneksi ke server gagal", gunakan Aman.</small>
                    </div>
                </div>

                <div class="table-container">
                    <div class="table-header">
                        <div class="table-title">
                            <h2>Perangkat Ditemukan</h2>
                            <span class="badge-green" id="foundCount">0 Terdeteksi</span>
                        </div>
                        <span class="text-muted text-sm" id="resultHint">Isi rentang IP lalu klik Mulai Pindai.</span>
                    </div>

                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>ALAMAT IP</th>
                                <th>ALAMAT MAC</th>
                                <th>NAMA SISTEM</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="resultBody">
                            <tr id="emptyRow"><td colspan="6" class="empty-state">Belum ada hasil pemindaian.</td></tr>
                        </tbody>
                    </table>

                    <!-- kodingan ini muncul setelah datanya ada/terscan -->
                    <div class="table-footer-action" id="saveAllWrap" style="display:none;">
                        <button type="button" class="btn btn-large" id="btnSaveAll">
                            + Simpan Semua ke Draft <span class="badge-red" id="saveAllCount">(0 Perangkat)</span>
                        </button>
                    </div>
                </div>
            </main>

            <?php
            include './includes/footer.php';
            ?>
        </div>
    </div>
</body>

</html>