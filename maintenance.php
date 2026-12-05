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
                    <h3>Maintenance</h3>
                </div>

                <div class="table-container" style="margin-top:0;">
                    <div class="table-header">
                        <div class="table-title">
                            <h2>Catatan Perbaikan</h2>
                        </div>
                    </div>

                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>PERANGKAT</th>
                                <th>TANGGAL</th>
                                <th>DESKRIPSI</th>
                                <th>KELAYAKAN</th>
                                <th>BIAYA</th>
                                <th>STATUS PERANGKAT</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong>Nama System</strong>
                                    <p>ip address</p>
                                </td>
                                <td>tanggal rusak</td>
                                <td>deskripsi</td>
                                <td><span>status kelayakan</span></td>
                                <td>biaya servis</td>
                                <td><span class="badge-green">Success</span></td>
                                <td>
                                    <div class="action-cell">
                                        <button type="button" class="btn">Edit</button>
                                        <button type="button" class="btn-hapus">Hapus</button>
                                    </div>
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