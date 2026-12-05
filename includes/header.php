<?php
$displayName = $_SESSION['full_name'] ?? 'Pengguna';
$displayRole = $_SESSION['role'] ?? 'user';
$initial = strtoupper(substr(trim($displayName), 0, 1) ?: 'U');
?>
<header>
    <div class="header">
        <div class="header-right">
            <div class="icon">☰</div>
            <div class="search">
                <input type="text" name="search" id="search" class="search" placeholder="Search...">
            </div>
        </div>
        <div class="header-left">
            <div class="user-avatar" aria-hidden="true"><?= htmlspecialchars($initial); ?></div>
            <div class="user-info">
                <h3><?= htmlspecialchars($displayName); ?></h3>
                <span class="role-badge <?= $displayRole === 'admin' ? 'role-admin' : 'role-user'; ?>">
                    <?= htmlspecialchars(ucfirst($displayRole)); ?>
                </span>
            </div>
            <a href="./logout.php" class="btn-logout" title="Keluar dari sistem">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
    <hr>
</header>
