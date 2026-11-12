<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ScoutWare IT</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            width: 100%;
            height: 100%;
            margin: 0;
        }

        /* atur ya mau ada ini atau ngga */
        /* .login-page {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        } */

        .login-card {
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .login-card h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background-color: #031d14;
            border: 2px solid #031d14;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-primary:hover {
            transition: all 0.2s ease-in-out;
            border: 2px solid #031d14;
            background-color: #ffffff;
            color: #031d14;
        }

        .text-center {
            text-align: center;
        }

        .text-center a {
            color: #1b63bc;
            text-decoration: none;
        }

        .text-center a:hover {
            text-decoration: underline;
        }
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
            <button type="submit" class="btn-primary">Login</button>
        </form>
        <p class="text-center">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>

</html>