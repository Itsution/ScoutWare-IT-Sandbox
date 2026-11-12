<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>ScoutWare IT</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            width: 100%;
            height: 100%;
            margin: 0;
        }

        /* HEADER */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #031d14;
            padding: 10px 50px;
        }
        nav .logo {
            display: flex;
            gap: 10px;
        }
        .fa-shield-cat {
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            font-size: x-large;
        }
        nav .logo h3 {
            color: white;
            font-size: x-large;
        }
        nav .menu {
            display: flex;
            gap: 80px;
            align-items: center;    
        }
        nav .menu a {
            text-decoration: none;
            color: white;
            padding: 10px;
            font-weight: 600;
        }
        nav .menu .login {
            text-decoration: none;
            color: black;
            background-color: white;
            border-radius: 8px;
            padding: 10px 40px;
            border: 2px solid #031d14;
        }
        nav .menu .login:hover {
            color: white;
            border: 2px solid white;
            background-color: #031d14;
        }

        /* CONTENT */
        .container {
            padding: 40px;
        }
        .hero-section {
            display: grid;
            grid-template-columns: 7fr 5fr;
            align-items: center;
            gap: 30px;
            padding: 0 40px;
            min-height: 350px;
        }
        .cta {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: flex-start;
            height: 100%;
        }
        .cta-img {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .cta-img img {
            width: 300px;
            height: 300px;
            object-fit: contain;
        }
        .maintenance-image {
            width: 100%;
        }
        .cta h3 {
            font-size: 60px;
            font-weight: 600;
            font-family: 'Manrope';
        }
        .cta p {
            font-size: larger;
        }
        .tombol-cta {
            background-color: #031d14;
            color: white;
            text-decoration: none;
            padding: 15px 50px;
            margin-top: 10px;
            border-radius: 5px 15px;
            border: 3px solid #031d14;
        }
        .tombol-cta:hover {
            transition: all 0.3s ease-in-out;
            background-color: #ffffff;
            color: black;
            border: 3px solid #031d14;
        }
        .features-section {
            display: block;
            align-items: center;
            padding: 40px 40px;
            min-height: 350px;
        }
        .header-feature {
            display: block;
            text-align: center;
        }
        .header-feature h3 {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .header-feature p {
            font-size: large;
        }
        .body-feature {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }
        .card {
            display: block;
            justify-content: center;
            box-shadow: inset;
            border-radius: 10px;
            border: 1px solid #031d14;
            background-color: white;
            padding: 10px 20px;
        }
 
        /* FOOTER */
        footer {
            background-color: #031d14;
        }
        .footer {
            display: flex;
            align-items: center;
            padding: 20px 30px;
            
        }
        .footer span {
            color: white;
            font-weight: 600;
            padding-right: 40px;
        }
        .footer p {
            color: white;
        }
        
    </style>
</head>
<body>
    <nav>
        <div class="logo">
            <i class="fa-solid fa-shield-cat"></i>
            <h3 class="">ScoutWare IT</h3>
        </div>
        <div class="menu">
            <a href="">Home</a>
            <a href="#features">Features</a>
            <a href="./dashboard.php">Dashboard</a>
            <a href="./login.php" class="login">Login</a>
            <a href="./register.php" class="daftar">Register</a>
            
        </div>
    </nav>
    
    <div class="container">
        <section class="hero-section">
            <div class="cta">
                <h3>Selamat datang di <br>ScoutWare IT</h3>
                <p>Lacak peminjaman perangkat fisik, kelola inventaris, dan temukan aset tersembunyi 
                    di jaringan anda secara instan menggunakan teknologi SNMP Auto-Discovery.
                </p>
                <span>Show more fatures with login <i class="fa-solid fa-circle-arrow-down"></i></span>
                <a href="" class="tombol-cta">Login</a>
            </div>
            <div class="cta-image">
                <img src="./assets/img/maintenance-image.jpg" class="maintenance-image">
            </div>
        </section>

        <section class="features-section" id="features">
            <div class="header-feature">
                <h3>Features</h3>
                <p>Kami menyediakan banyak fitur untuk anda</p>
            </div>
            <div class="body-feature">
                <div class="card">
                    <h4>Fitur Unggulan Sistem Kami</h4>
                    <p>Otomatisasi pencatatan inventaris dan kemudahan peminjaman aset TI dalam satu platform terpusat.</p>
                </div>
                <div class="card">
                    <h4>SNMP Auto-Discovery</h4>
                    <p>Bekerja layaknya radar. Pindai rentang IP jaringan dan temukan perangkat (MAC Address, Spesifikasi) secara otomatis tanpa input manual.</p>
                </div>
                <div class="card">
                    <h4>Katalog Self-Service</h4>
                    <p>Karyawan dapat melihat daftar aset TI yang tersedia secara transparan dan mengajukan peminjaman langsung melalui portal interaktif.</p>
                </div>
                <div class="card">
                    <h4>Manajemen Perbaikan</h4>
                    <p>Lacak riwayat kerusakan, biaya servis, serta pantau status kelayakan pakai dari setiap perangkat fisik dengan rapi dan terstruktur.</p>
                </div>
                <div class="card">
                    <h4>Deteksi Anomali</h4>
                    <p>Dapatkan peringatan di <b>dashboard</b> admin ketika ada perangkat yang tiba-tiba <b>offline</b> atau perubahan identitas jaringan yang mencurigakan.</p>
                </div>
            </div>
        </section>

        <section class="">

        </section>

        <section class="">

        </section>

        <section class="">

        </section>
    </div>

    <footer>
        <div class="footer">
            <span><i class="fa fa-box"></i> ScoutWare IT</span>
            <p>&copy; ScoutWare IT official, no fake fake;</p>
        </div>
    </footer>
</body>
</html>