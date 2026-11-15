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
                    <h1>Ringkasan Inventaris TI</h1>
                    <p>Pantau jumlah perangkat, hasil pemindaian SNMP, dan status peminjaman.</p>
                </div>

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
                                <td><span class="badge">Pending</span></td>
                                <td>
                                    <button type="button" class="btn btn-yes">Setujui</button>
                                    <button type="button" class="btn btn-no">Tolak</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Tio</td>
                                <td>Router MikroTik RB2011</td>
                                <td>15 Nov 2026</td>
                                <td><span class="badge">Pending</span></td>
                                <td>
                                    <button type="button" class="btn btn-yes">Setujui</button>
                                    <button type="button" class="btn btn-no">Tolak</button>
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