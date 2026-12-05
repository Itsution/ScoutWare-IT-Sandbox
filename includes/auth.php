<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Memuat konfigurasi mode pengembangan dari config/local.php jika tersedia.
 *
 * @return array{dev_auto_login: bool, dev_role: string}
 */
function getDevAuthConfig(): array
{
    $dev_auto_login = false;
    $dev_role = 'admin';

    $localConfig = __DIR__ . '/../config/local.php';
    if (file_exists($localConfig)) {
        require $localConfig;
    }

    $allowedRoles = ['admin', 'user'];
    $normalizedRole = (isset($dev_role) && in_array($dev_role, $allowedRoles, true))
        ? $dev_role
        : 'admin';

    return [
        'dev_auto_login' => !empty($dev_auto_login),
        'dev_role' => $normalizedRole,
    ];
}

/**
 * Mengembalikan halaman utama sesuai role pengguna.
 */
function getHomeByRole(?string $role = null): string
{
    $activeRole = $role ?? ($_SESSION['role'] ?? 'user');
    return ($activeRole === 'admin') ? 'dashboard.php' : 'katalog.php';
}

/**
 * Memastikan pengguna sudah login dan memiliki role yang diizinkan.
 * Jika $dev_auto_login bernilai true di config/local.php, session dummy diisi otomatis
 * dan pengalihan paksa ke login.php dinonaktifkan sementara.
 *
 * @param array<int, string> $allowedRoles Daftar role yang diizinkan. Kosong berarti semua role yang login.
 */
function requireAuth(array $allowedRoles = []): void
{
    $devConfig = getDevAuthConfig();

    if ($devConfig['dev_auto_login']) {
        $devRole = $devConfig['dev_role'];
        if (!isset($_SESSION['user_id']) || !empty($_SESSION['dev_auto_login'])) {
            $_SESSION['user_id'] = ($devRole === 'admin') ? 4 : 3;
            $_SESSION['full_name'] = ($devRole === 'admin') ? 'Admin (Dev)' : 'User (Dev)';
            $_SESSION['email'] = ($devRole === 'admin') ? 'adminkece@gmail.com' : 'tio123@gmail.com';
            $_SESSION['role'] = $devRole;
            $_SESSION['dev_auto_login'] = true;
        }
    } elseif (!isset($_SESSION['user_id'], $_SESSION['role'])) {
        header("Location: login.php");
        exit;
    }

    if (!empty($allowedRoles) && !in_array($_SESSION['role'], $allowedRoles, true)) {
        $targetHome = getHomeByRole($_SESSION['role']);
        header("Location: " . $targetHome . "?error=forbidden");
        exit;
    }
}

/**
 * Mengecek apakah pengguna yang sedang login memiliki role admin.
 */
function isAdmin(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
