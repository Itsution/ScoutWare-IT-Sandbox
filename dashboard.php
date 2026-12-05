<?php
require_once './includes/auth.php';
requireAuth();
?>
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
                    <h3>Ringkasan Inventaris TI</h3>
                </div>

                <?php if (isset($_GET['error']) && $_GET['error'] === 'forbidden') : ?>
                    <div class="alert-error">
                        Anda tidak memiliki hak akses untuk membuka halaman tersebut.
                    </div>
                <?php endif; ?>

                <div class="cards">
                    <div class="card">
                        <span>Total Perangkat</span>
                        <h2>0</h2>
                    </div>
                    <div class="card">
                        <span>Draft SNMP</span>
                        <h2>0</h2>
                    </div>
                    <div class="card">
                        <span>Sedang Dipinjam</span>
                        <h2>0</h2>
                    </div>
                    <div class="card">
                        <span>Maintenance</span>
                        <h2>0</h2>
                    </div>
                </div>

                <div class="box">
                    <h3>Permintaan Peminjaman Terbaru</h3>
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
                            <tr>
                                <td>Syafiq</td>
                                <td>Laptop Dell XPS 15</td>
                                <td>16 Nov 2026</td>
                                <td><span class="badge-yellow">Pending</span></td>
                                <td>
                                    <button type="button" class="btn">Setujui</button>
                                    <button type="button" class="btn-hapus">Tolak</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Tio</td>
                                <td>Router MikroTik RB2011</td>
                                <td>15 Nov 2026</td>
                                <td><span class="badge-yellow">Pending</span></td>
                                <td>
                                    <button type="button" class="btn">Setujui</button>
                                    <button type="button" class="btn-hapus">Tolak</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </main>

            <?php
            include './includes/footer.php';
            ?>
        </div>
    </div>
</body>

</html>