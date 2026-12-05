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
                    <h3>Kategori</h3>
                </div>

                <div class="box">
                    <form action="" method="post">
                        <div class="form-tambah">
                            <label for="">Nama Kategori</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="form-tambah">
                            <label for="">Keterangan</label>
                            <input type="text" class="form-control">
                        </div>
                        <button type="submit" class="btn">Tambah Kategori</button>
                    </form>
                </div>

                <div class="box">
                    <h3>Kategori perangkat</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kategori</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Router</td>
                                <td>Router keluaran tahun 2024</td>
                                <td>
                                    <button type="button" class="btn">Edit</button> 
                                    <button type="button" class="btn-hapus">Hapus</button> 
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Komputer</td>
                                <td>MSI 27801</td>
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