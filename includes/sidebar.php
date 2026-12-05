<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isAdminUser = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$brandTarget = $isAdminUser ? './dashboard.php' : './katalog.php';
?>
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fa-solid fa-shield-cat"></i>
        <a href="<?= $brandTarget; ?>" style="text-decoration: none;"><h3 class="nama-website">ScoutWare IT</h3></a>
    </div>
    <hr>

    <nav class="sidebar-menu">
        <?php if ($isAdminUser) : ?>
            <p class="menu-title">MENU</p>
            <ul class="menu-list">
                <li class="<?= $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-table-columns"></i></span>
                    <a href="./dashboard.php">Dashboard</a>
                </li>
            </ul>

            <p class="menu-title">MONITORING</p>
            <ul class="menu-list">
                <li class="<?= $currentPage === 'devices.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-desktop"></i></span>
                    <a href="./devices.php">Devices</a>
                </li>
                <li class="<?= $currentPage === 'snmp_discovery.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-satellite-dish"></i></span>
                    <a href="./snmp_discovery.php">SNMP Discovery</a>
                </li>
                <li class="<?= $currentPage === 'peminjaman.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-handshake"></i></span>
                    <a href="./peminjaman.php">Peminjaman</a>
                </li>
                <li class="<?= $currentPage === 'maintenance.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-wrench"></i></span>
                    <a href="./maintenance.php">Maintenance</a>
                </li>
            </ul>

            <p class="menu-title">MASTER DATA</p>
            <ul class="menu-list">
                <li class="<?= $currentPage === 'kategori.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-tags"></i></span>
                    <a href="./kategori.php">Kategori</a>
                </li>
                <li class="<?= $currentPage === 'lokasi.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-location-dot"></i></span>
                    <a href="./lokasi.php">Lokasi</a>
                </li>
                <li class="<?= $currentPage === 'user.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-user"></i></span>
                    <a href="./user.php">User</a>
                </li>
            </ul>
        <?php else : ?>
            <p class="menu-title">PORTAL PEMINJAMAN</p>
            <ul class="menu-list">
                <li class="<?= $currentPage === 'katalog.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                    <a href="./katalog.php">Katalog</a>
                </li>
                <li class="<?= $currentPage === 'pinjaman_saya.php' ? 'active' : ''; ?>">
                    <span class="menu-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                    <a href="./pinjaman_saya.php">Pinjaman Saya</a>
                </li>
            </ul>
        <?php endif; ?>

        <p class="menu-title">AKUN</p>
        <ul class="menu-list">
            <li>
                <span class="menu-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                <a href="./logout.php">Logout</a>
            </li>
        </ul>
    </nav>
</div>
