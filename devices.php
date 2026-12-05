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
                    <h3>Devices</h3>
                </div>

                <div class="box">
                    <h3>Daftar devices terbaru</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Perangkat</th>
                                <th>IP Address</th>
                                <th>MAC Address</th>
                                <th>Kategori / Lokasi</th>
                                <th>Status</th>
                                <td>Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Laptop Dell XPS 15</td>
                                <td>192.168.0.10</td>
                                <td>39834929</td>
                                <td>Server / Ruang Lab. Lt.2</td>
                                <td><span class="badge-green">Available</span></td>
                                <td>
                                    <button type="button" class="btn">Edit</button> 
                                    <button type="button" class="btn-hapus">Hapus</button> 
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Router MikroTik RB2011</td>
                                <td>192.168.0.10</td>
                                <td>94921877</td>
                                <td>Server / Ruang Lab. Lt.2</td>
                                <td><span class="badge-red">Unferified</span></td>
                                <td>
                                    <button type="button" class="btn">Edit</button> 
                                    <button type="button" class="btn-hapus">Hapus</button> 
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