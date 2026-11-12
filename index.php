<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>ScoutWare IT</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            width: 100%;
            height: 100%;
            margin: 0;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #031d14;
            padding: 20px 50px;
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
        }
        nav .menu {
            display: flex;
            gap:10px;
            align-items: center;    
        }
        nav .menu a {
            text-decoration: none;
            background-color: white;
            color: black;
            border-radius: 10px;
            padding: 10px;
        }
        nav .menu a:hover {
            background-color: #a8ff00;
        }

        /* .container {
            padding: 40px;
        }
        .hero-section {
            display: grid;
            pengen grid layout untuk 2 bagian, cta untuk 8, cta img untuk 4
            grid-template-columns: 8fr 4fr; 
            padding: 40px;
        }
        .cta {
            textnya rapat ke kiri bawah
            
        }
        .cta-img {
            width: 300px;
            height: 300px;
        } */
        .container {
            padding: 40px;
        }
        .hero-section {
            display: grid;
            grid-template-columns: 7fr 5fr;
            align-items: center;
            gap: 30px;
            padding: 40px;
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
            <a href="">Features</a>
            <a href="./dashboard.php">Dashboard</a>
            <a href="./login.php">Login</a>
            <a href="./register.php">Register</a>
        </div>
    </nav>
    
    <div class="container">
        <section class="hero-section">
            <div class="cta">
                <h3>Selamat datang di Website Kami</h3>
                <p>Lacak peminjaman perangkat fisik, kelola inventaris, dan temukan aset tersembunyi 
                    di jaringan Anda secara instan menggunakan teknologi SNMP Auto-Discovery.
                </p>
                <span>Show more fatures with login</span>
                <a href="" class="">Login</a>
            </div>
            <div class="cta-image">
                <img src="./assets/img/maintenance-image.jpg" class="maintenance-image">
            </div>
        </section>

        <section class="features-section">
            <div class="header">
                <h3>Features</h3>
                <p>Kami menyediakan banyak fitur untuk anda.</p>
            </div>
            <div class="body">
                <div class="card1">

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