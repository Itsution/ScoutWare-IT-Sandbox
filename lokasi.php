<?php
require_once './includes/auth.php';
requireAuth(['admin']);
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
                    <h3>Lokasi</h3>
                </div>

                <div class="box">
                    <form action="" method="post">
                        <div class="form-tambah">
                            <label for="">Nama Lokasi</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="form-tambah">
                            <label for="">Penanggung Jawab</label>
                            <input type="text" class="form-control">
                        </div>
                        <button type="submit" class="btn">Tambah Lokasi</button>
                    </form>
                </div>

                <div class="box">
                    <h3>Lokasi perangkat TI & Jaringan</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Lokasi</th>
                                <th>Penanggung Jawab</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Laboratorium 1</td>
                                <td>Budi Utomo</td>
                                <td>
                                    <button type="button" class="btn">Edit</button> 
                                    <button type="button" class="btn-hapus">Hapus</button> 
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Server Utama</td>
                                <td>Budi Utomo</td>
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