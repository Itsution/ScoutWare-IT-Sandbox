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
                    <h3>Peminjaman Perangkat</h3>
                </div>
                <div class="table-container" style="margin-top:0;">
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
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div>
                                            <strong>Tio</strong>
                                            <p>tio123@gmail.com</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong>Axioo 123</strong>
                                    <p>192.168.1.50</p>
                                </td>
                                <td>
                                    <strong>1 Oktober 2026 - 2 Oktober 2026</strong>
                                    <p>Durasi: 1 hari</p>
                                </td>
                                <td>When yah... punya sendiri</td>
                                <td>
                                    <span class="badge-red">Terlambat</span>
                                </td>
                                <td>
                                    <button type="button" class="btn">Setuju</button>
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