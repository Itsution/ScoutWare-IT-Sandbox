<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ScoutWare IT</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .login-page {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: var(--sidebar-bg);
        }
        .login-card {
            background: var(--white);
            padding: 40px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .login-card h2 { text-align: center; margin-bottom: 24px; color: var(--text-main); }
        .alert-error { background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .login-card .form-group { margin-bottom: 16px; }
    </style>
</head>
<body class="login-page">
    <div class="login-card">
        <h2>Masuk ke ScoutWare IT</h2>

        <form method="POST" action="">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required placeholder="admin@inventaris.local">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-4">Login</button>
        </form>
        <p class="text-center mt-4 text-sm text-muted">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>
</html>