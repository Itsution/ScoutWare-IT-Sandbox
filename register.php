<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Daftar - ScoutWare IT</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            margin: 0;
        }

        .auth-container {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            overflow: hidden;
        }

        .auth-left {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 55px 70px 35px;
        }

        .auth-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #031d14;
        }

        .auth-logo i {
            font-size: 27px;
        }

        .auth-logo h3 {
            font-size: 21px;
        }

        .auth-content {
            width: 100%;
            max-width: 420px;
            margin: 40px auto;
        }

        .auth-content h2 {
            font-size: 28px;
            color: #031d14;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 13px;
            color: #999;
            margin-bottom: 25px;
        }

        .auth-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #f1f2f2;
            padding: 4px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .auth-tabs a {
            text-decoration: none;
            text-align: center;
            padding: 12px;
            font-size: 14px;
            color: #777;
            border-radius: 8px;
            transition: 0.3s;
        }

        .auth-tabs a.active {
            background: white;
            color: #031d14;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #031d14;
            box-shadow: 0 0 0 3px rgba(3,29,20,0.06);
        }

        .form-group input::placeholder {
            color: #aaa;
        }

        .btn-primary {
            width: 100%;
            padding: 16px;
            margin-bottom: 5px;
            background: #031d14;
            color: white;
            border: none;
            border-radius: 10px;
            border: 2px solid #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #ffffff;
            color: #031d14;
            border: 2px solid #031d14;
        }

        .btn-secondary {
            width: 100%;
            padding: 16px;
            margin-bottom: 5px;
            background: #ffffff;
            color: white;
            border: none;
            border-radius: 10px;
            border: 2px solid #031d14;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-secondary:hover {
            background: #031d14;
            color: #ffffff;
        }

        .btn-secondary a {
            text-decoration: none;
            color: #031d14;
        }

        .btn-secondary a:hover {
            text-decoration: none;
            color: #ffffff;
            border: #031d14;
        }

        .auth-footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            line-height: 1.7;
        }

        .auth-right {
            background-image: url('./assets/img/background-tech.jpg');
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-logo">
                <i class="fa-solid fa-shield-cat"></i>
                <h3>ScoutWare IT</h3>
            </div>
            <div class="auth-content">
                <h2>Create Account</h2>
                <p class="subtitle">Buat akun untuk mulai menggunakan ScoutWare IT.</p>
                <div class="auth-tabs">
                    <a href="login.php">Sign In</a>
                    <a href="register.php" class="active">Sign Up</a>
                </div>
                <form method="POST" action="dashboard.php">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="nama"
                            required placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email"
                            placeholder="Masukkan email">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password"
                            placeholder="Buat password">
                    </div>
                    <button type="submit" class="btn-primary">
                        Create Account
                    </button>
                    <button class="btn-secondary">
                        <a href="./" >Back</a>
                    </button>
                </form>
            </div>
            <div class="auth-footer">
                <p>
                    Bergabunglah bersama ScoutWare IT untuk
                    mengelola perangkat dan jaringan dengan lebih praktis.
                </p>
            </div>
        </div>

        <div class="auth-right"></div>
    </div>

</body>
</html>