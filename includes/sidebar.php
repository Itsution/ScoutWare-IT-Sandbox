<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isAdminUser = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$brandTarget = $isAdminUser ? './dashboard.php' : './katalog.php';
?>
<div class="sidebar">
    <div class="sidebar-header">
        <a href="<?= $brandTarget; ?>" class="brand-link" title="ScoutWare IT">
            <i class="fa-solid fa-shield-cat"></i>
            <h3 class="nama-website">ScoutWare IT</h3>
        </a>
    </div>
    <hr>

    <nav class="sidebar-menu">
        <?php if ($isAdminUser) : ?>
            <p class="menu-title">MENU</p>
            <ul class="menu-list">
                <li class="<?= $currentPage === 'dashboard.php' ? 'active' : ''; ?>" title="Dashboard">
                    <a href="./dashboard.php">
                        <span class="menu-icon"><i class="fa-solid fa-table-columns"></i></span>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
            </ul>

            <p class="menu-title">MONITORING</p>
            <ul class="menu-list">
                <li class="<?= $currentPage === 'devices.php' ? 'active' : ''; ?>" title="Devices">
                    <a href="./devices.php">
                        <span class="menu-icon"><i class="fa-solid fa-desktop"></i></span>
                        <span class="menu-text">Devices</span>
                    </a>
                </li>
                <li class="<?= $currentPage === 'snmp_discovery.php' ? 'active' : ''; ?>" title="SNMP Discovery">
                    <a href="./snmp_discovery.php">
                        <span class="menu-icon"><i class="fa-solid fa-satellite-dish"></i></span>
                        <span class="menu-text">SNMP Discovery</span>
                    </a>
                </li>
                <li class="<?= $currentPage === 'peminjaman.php' ? 'active' : ''; ?>" title="Peminjaman">
                    <a href="./peminjaman.php">
                        <span class="menu-icon"><i class="fa-solid fa-handshake"></i></span>
                        <span class="menu-text">Peminjaman</span>
                    </a>
                </li>
                <li class="<?= $currentPage === 'maintenance.php' ? 'active' : ''; ?>" title="Maintenance">
                    <a href="./maintenance.php">
                        <span class="menu-icon"><i class="fa-solid fa-wrench"></i></span>
                        <span class="menu-text">Maintenance</span>
                    </a>
                </li>
            </ul>

            <p class="menu-title">MASTER DATA</p>
            <ul class="menu-list">
                <li class="<?= $currentPage === 'kategori.php' ? 'active' : ''; ?>" title="Kategori">
                    <a href="./kategori.php">
                        <span class="menu-icon"><i class="fa-solid fa-tags"></i></span>
                        <span class="menu-text">Kategori</span>
                    </a>
                </li>
                <li class="<?= $currentPage === 'lokasi.php' ? 'active' : ''; ?>" title="Lokasi">
                    <a href="./lokasi.php">
                        <span class="menu-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <span class="menu-text">Lokasi</span>
                    </a>
                </li>
                <li class="<?= $currentPage === 'user.php' ? 'active' : ''; ?>" title="User">
                    <a href="./user.php">
                        <span class="menu-icon"><i class="fa-solid fa-user"></i></span>
                        <span class="menu-text">User</span>
                    </a>
                </li>
            </ul>
        <?php else : ?>
            <p class="menu-title">PORTAL PEMINJAMAN</p>
            <ul class="menu-list">
                <li class="<?= $currentPage === 'katalog.php' ? 'active' : ''; ?>" title="Katalog">
                    <a href="./katalog.php">
                        <span class="menu-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                        <span class="menu-text">Katalog</span>
                    </a>
                </li>
                <li class="<?= $currentPage === 'pinjaman_saya.php' ? 'active' : ''; ?>" title="Pinjaman Saya">
                    <a href="./pinjaman_saya.php">
                        <span class="menu-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                        <span class="menu-text">Pinjaman Saya</span>
                    </a>
                </li>
            </ul>
        <?php endif; ?>

        <p class="menu-title">AKUN</p>
        <ul class="menu-list">
            <li title="Logout">
                <a href="./logout.php">
                    <span class="menu-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                    <span class="menu-text">Logout</span>
                </a>
            </li>
        </ul>
    </nav>
</div>