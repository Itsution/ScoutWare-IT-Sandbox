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
                    <h3>User</h3>
                </div>

                <div class="box">
                    <h3>Pantau Pengguna</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Budi Pratama</td>
                                <td>budi01gamink@gmail.com</td>
                                <td>Admin</td>
                                <td>
                                    <button type="button" class="btn">Edit</button> 
                                    <button type="button" class="btn-hapus">Hapus</button> 
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Andi Setiawan</td>
                                <td>andi123@gmail.com</td>
                                <td>User</td>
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