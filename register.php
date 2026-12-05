<?php
require_once "./includes/auth.php";

if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: " . getHomeByRole($_SESSION['role']));
    exit;
}

require_once "./config/connection.php";

$error = "";

if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $raw_password = $_POST['password'] ?? '';

    if ($full_name === '' || $email === '' || $raw_password === '') {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        if (!$checkStmt) {
            die("Query gagal: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($checkStmt, "s", $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $error = "Email sudah terdaftar. Silakan gunakan email lain atau masuk.";
            mysqli_stmt_close($checkStmt);
        } else {
            mysqli_stmt_close($checkStmt);

            $password = password_hash($raw_password, PASSWORD_DEFAULT);
            $role = 'user';
            $query = "INSERT INTO users (nama_panjang, email, password, role) VALUES (?, ?, ?, ?)";

            $statement = mysqli_prepare($conn, $query);

            if (!$statement) {
                die("Query gagal: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $statement,
                "ssss",
                $full_name,
                $email,
                $password,
                $role
            );

            if (mysqli_stmt_execute($statement)) {
                $user_id = mysqli_insert_id($conn);
                mysqli_stmt_close($statement);

                session_regenerate_id(true);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = $role;

                header("Location: " . getHomeByRole($role));
                exit;
            } else {
                $error = "Registrasi gagal: " . mysqli_stmt_error($statement);
            }

            mysqli_stmt_close($statement);
        }
    }
}
?>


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

        .page-header {
            display: flex;
            gap: 10px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            color: #000000;
            background: #ffffff;
            border: 2px solid #031d14;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            transition: 0.2s;
        }

        .btn-back:hover {
            background: #031d14;
            color: #ffffff;
        } 

        .auth-content h2 {
            font-size: 28px;
            color: #031d14;
            margin-top: 0;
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
            box-sizing: border-box;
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

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            color: #999;
            cursor: pointer;
            transition: 0.2s;
        }

        .toggle-password:hover {
            color: #031d14;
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
                <div class="page-header">
                    <a href="./" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>  
                    <div>
                        <h2>Create Account</h2>
                        <p class="subtitle">Buat akun untuk mulai menggunakan ScoutWare IT.</p>
                    </div>
                </div>
                <div class="auth-tabs">
                    <a href="login.php">Sign In</a>
                    <a href="register.php" class="active">Sign Up</a>
                </div>
                <?php if (!empty($error)) : ?>
                    <p style="color: red; font-size: 13px;">
                        <?= htmlspecialchars($error); ?>
                    </p>
                <?php endif; ?>
                <form method="POST" action="register.php">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name"
                            value="<?= htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                            required placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email"
                            value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>"
                            required placeholder="Masukkan email">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="password"
                                required placeholder="Buat password">

                            <i class="fa-solid fa-eye toggle-password"
                                id="togglePassword"></i>
                        </div>
                    </div>
                    <button type="submit" name="register" class="btn-primary">
                        Create Account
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

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function () {

            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';

            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');

        });
    </script>
</body>
</html>