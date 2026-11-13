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
            gap: 60px;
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
        .features {
            display: block;
            align-items: center;
            margin: 40px 0;
            padding: 40px 40px;
            min-height: 350px;
        }
        .header {
            display: block;
            text-align: center;
            margin-bottom: 50px;
        }
        .header h3 {
            font-size: 40px;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .header p {
            font-size: large;
        }
        .header span {
            font-family: 'Roboto';
            letter-spacing: 3px;
            font-weight: 400;
            font-size: small;
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            box-shadow: 0 2px 10px rgba(3, 29, 20, 0.2);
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
            background-color: white;
            padding: 10px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .card:hover {
            transition: all 0.3s ease-in-out;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        }
        .how-it-works {
            display: block;
            margin: 40px 0;
            padding: 40px 40px;
            min-height: 350px;
        }
        .step {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 60px;
            margin-bottom: 30px;
        }
        .step.reverse .step-img {
            order: 2;
        }
        .step.reverse .text {
            order: 1;
        }
        .step-img {
            width: 100%;
            height: 225px;
            background-color: #dce9ff;
            border-radius: 22px;
            overflow: hidden;
        }
        .step-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .dashboard-preview {
            display: block;
            margin: 40px 0;
            padding: 40px 40px;
            min-height: 350px;
        }
        .dashboard-img {
            display: flex;
            flex-direction: column;
            gap: 22px;
            width: 100%;
            padding: 15px;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        .dashboard-img .row1 {
            display: grid;
            grid-template-columns: 5fr 7fr;
            gap: 22px;
        }
        .dashboard-img .row2 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }
        .dashboard-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 10px;
        }
        .dashboard-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 40px;
        }
        .dashboard-btn a {
            text-decoration: none;
            color: black;
            background-color: white;
            border-radius: 8px;
            padding: 15px 40px;
            border: 2px solid #031d14;
        }
        .dashboard-btn a:hover {
            color: white;
            border: 2px solid white;
            background-color: #031d14;
        }
        .about {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 40px 0;
            min-height: 350px;
        }
        .right-content {
            padding: 20px;
            width: 50%;
        }
        .right-content h3 {
            font-family: 'Extended';
            text-decoration: underline;
            letter-spacing: 4px;
            font-size: x-large;
        }
        .vertikal-line {
            border: 2px solid #031d14;
            height: 360px;
        }
        .left-content {
            display: block;
            padding: 20px;
        }
        .left-content .card {
            width: 180px;
            padding: 10px 40px;
            margin-bottom: 10px ;
            border-radius: 10px;
            border: 2px solid #031d143a;
        }

        /* FOOTER */
        footer {
            background-color: #031d14;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
        }
        .footer-brand {
            padding-left: 40px;
            display: flex;
            align-items: center;
        }
        .footer span {
            color: white;
            font-weight: 600;
            padding-left: 6px;
            padding-right: 40px;
        }
        .footer p {
            color: white;
        }
        .footer .contact a {
            text-decoration: none;
            color: white;
            padding: 10px;
            font-weight: 600;
            cursor: pointer;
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
            <a href="#how-it-works">How It Works</a>
            <a href="#dashboard-preview">Dashboard</a>
            <a href="./login.php" class="login">Login</a>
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

        <section class="features" id="features">
            <div class="header">
                <span>/features</span>
                <h3>Features For YOU</h3>
                <p>Kebutuhan pengelolaan inventaris dan monitoring jaringan dalam satu platform.</p>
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

        <section class="how-it-works" id="how-it-works">
            <div class="header">
                <span>/how it works</span>
                <h3>Simple Steps, Powerfull Result</h3>
                <p>Kelola inventaris perangkat IT dan pantau sistem jaringan Anda dengan mudah <br>melalui sistem yang terintegrasi</p>
            </div>
            <div class="body-how-it-works">
                <div class="step">
                    <div class="step-img">
                        <img src="./assets/img/gambar1.jpg" alt="gambar 1">
                    </div>
                    <div class="text">
                        <span><b>1. Network Scanning & Auto-Discovery</b></span>
                        <p>Admin memasukkan rentang IP dan konfigurasi SNMP. Sistem kemudian mendeteksi perangkat jaringan secara otomatis dan mengambil informasi teknisnya.</p>
                    </div>
                </div>
                <div class="step reverse">
                    <div class="step-img">
                        <img src="./assets/img/gambar2.jpg" alt="gambar 2">
                    </div>
                    <div class="text">
                        <span><b>2. Draft Asset Detection</b></span>
                        <p>Perangkat baru yang ditemukan akan disimpan sebagai draf aset. Sistem juga memberikan penanda anomali apabila ditemukan ketidaksesuaian status perangkat.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-img">
                        <img src="./assets/img/gambar3.jpg" alt="gambar 3">
                    </div>
                    <div class="text">
                        <span><b>3. Asset Verification</b></span>
                        <p>Admin melengkapi informasi perangkat seperti asset tag, lokasi, tanggal pengadaan, harga beli, dan masa garansi sebelum menjadi aset resmi.</p>
                    </div>
                </div>
                <div class="step reverse">
                    <div class="step-img">
                        <img src="./assets/img/gambar4.jpg" alt="gambar 4">
                    </div>
                    <div class="text">
                        <span><b>4. Asset Management</b></span>
                        <p>Perangkat yang telah terverifikasi dapat dikelola melalui peminjaman, pemeliharaan, pencatatan biaya servis, dan pembaruan status aset.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="dashboard-preview" id="dashboard-preview">
            <div class="header">
                <span>/dashboard preview</span>
                <h3>Manage With Dashboard</h3>
                <p>Pantau perangkat IT dan sistem jaringan dengan lebih cepat menggunakan Dashboard yang telah kami sediakan.</p>
            </div>
            <div class="body-dahsboard-preview">
                <div class="dashboard-img">
                    <div class="row1">
                        <img src="./assets/img/dashboard.png" alt="gambar preview dashboard 1">
                        <img src="./assets/img/dashboard.png" alt="gambar preview dashboard 1">
                    </div>
                    <div class="row2">
                        <img src="./assets/img/dashboard.png" alt="gambar preview dashboard 3">
                        <img src="./assets/img/dashboard.png" alt="gambar preview dashboard 4">
                        <img src="./assets/img/dashboard.png" alt="gambar preview dashboard 5">
                    </div>
                </div>
                <div class="dashboard-btn">
                    <a href="./dashboard.php">Dashboard <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <hr>
        <section class="about" id="about">
            <!-- <div class="header">
                <span>/about</span>
                <h3>Why Choose ScoutWare IT?</h3>
                <p>Kenapa sih kita harus memilih <b>ScoutWare IT</b> untuk maintenance Perangkat IT kita?</p>
            </div> -->
            <div class="right-content">
                <h3>About Us</h3>
                <p>
                    ScoutWare IT merupakan sistem informasi yang
                    dirancang untuk membantu pengelolaan inventaris
                    perangkat teknologi informasi dan pemantauan
                    jaringan secara terintegrasi.
                </p>
                <p>
                    Dengan memanfaatkan teknologi SNMP Auto-Discovery,
                    ScoutWare IT membantu proses identifikasi perangkat,
                    monitoring jaringan, serta pengelolaan aset agar
                    lebih mudah, terstruktur, dan efisien.
                </p>
            </div>
            <div class="vertikal-line"></div>
            <div class="left-content">
                <div class="card">
                    <h3>01</h3>
                    <span>Start</span>
                </div>
                <div class="card">
                    <h3>02</h3>
                    <span>Execute</span>
                </div>
                <div class="card">
                    <h3>03</h3>
                    <span>Finish</span>
                </div>
            </div>
        </section>
    </div>

    <footer>
        <div class="footer">
            <div class="footer-brand">
                <i class="fa fa-shield-cat"></i>
                <span> ScoutWare IT</span>
                <p>&copy; ScoutWare IT official, IT infrastructure by <b>Xiao Think</b>;</p>
            </div>
            <div class="contact">
                <a href="https://github.com/Itsution/">Github</a>
                <a href="https://www.linkedin.com/in/syafiq-mughni-324901351/">LinkedIn</a>
            </div>
        </div>
    </footer>
</body>
</html>