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
            <div class="content">
                <h3>Selamat Datang...</h3>
                <p>ini website ScoutWare IT</p>
            </div>

            <?php
            include './includes/footer.php';
            ?>
        </div>
    </div>
</body>
</html>