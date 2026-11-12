<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - ScoutWare IT</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="login-card">
        <h2>Daftar Akun Baru</h2>
        <p class="subtitle">Portal Peminjaman Inventaris TI</p>
        <div class="alert-error"></div>
        <div class="alert-success">
            <div style="margin-top: 12px;">
                <a href="login.php" class="btn btn-outline btn-block" style="text-align: center;">Kembali ke Halaman Login</a>
            </div>
        </div>

        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required placeholder="Cth: Syafiq">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required placeholder="karyawan@inventaris.local">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" class="form-control" required placeholder="Ulangi password">
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-4">Daftar Akun</button>
        </form>
        <p class="text-center mt-4 text-sm text-muted">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
    </div>
</body>
</html>