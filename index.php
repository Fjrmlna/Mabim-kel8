<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Kel-8</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
            --dark-color: #1e293b;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        .carousel {
            height: calc(100vh - 72px);        }

        .carousel-item {
            height: calc(100vh - 72px);
        }

        .carousel-item img {
            height: 100%;
            width: 100%;
            object-fit: cover;
        }
        
        .carousel-caption {
            bottom: 50%;
            transform: translateY(50%);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .carousel-caption h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            animation: fadeInUp 1s;
        }
        
        .carousel-caption p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            animation: fadeInUp 1.2s;
        }
        
        .btn-custom {
            background: linear-gradient(blue, yellow);
            border: none;
            padding: 12px 35px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
            animation: fadeInUp 1.4s;
        }
        
        .btn-custom:hover {
            background: linear-gradient(yellow, blue);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
        }
        
        .portfolio-section {
            padding: 95px;
            background: #0a0e27;
        }
        
        .portfolio-item {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            margin-bottom: 30px;
            cursor: pointer;
        }
        
        .portfolio-item img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            transition: all 0.5s;
        }
        
        .portfolio-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.9), rgba(123, 47, 247, 0.9));
            opacity: 0;
            transition: all 0.5s;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .portfolio-item:hover img {
            transform: scale(1.1);
        }
        
        .portfolio-item:hover .portfolio-overlay {
            opacity: 1;
        }
        
        .porto {
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 65px;
            background: linear-gradient(45deg, #00d4ff, #7b2ff7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        footer {
            color: white;
            margin: 0;
        }

        .navbar {
            background: linear-gradient(blue, yellow);
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand"><marquee>KELOMPOK 8</marquee></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">BERANDA</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page"  href="galeri.php">GALERI</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="berita.php">BERITA</a>
        </li>
      </ul>
      <form class="d-flex gap-2">
        <a class="btn btn-primary" href="daftar.php" role="button">Daftar</a>
        <a class="btn btn-success" href="login.php" role="button">Login</a>
      </form>
    </div>
  </div>
</nav>

    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="himasi.jpg" class="d-block w-100" alt="Slide 1">
                <div class="carousel-caption">
                    <h1>Selamat Datang di Website Kel-8</h1>
                    <p>Mabim Himpunan Mahasiswa Sistem Informasi 2026</p>
                    <a href="#portfolio" class="btn btn-custom btn-lg text-white">Pelajari Lebih Lanjut</a>
                </div>
            </div>
            
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1920&h=1080&fit=crop" class="d-block w-100" alt="Slide 2">
                <div class="carousel-caption">
                    <h1>Inovasi & Teknologi</h1>
                    <p>Menghadirkan solusi modern untuk masa depan</p>
                </div>
            </div>
            
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=1920&h=1080&fit=crop" class="d-block w-100" alt="Slide 3">
                <div class="carousel-caption">
                    <h1>Kesuksesan Adalah Tujuan Kami</h1>
                    <p>Wujudkan impian Anda bersama kelompok 8</p>
                </div>
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <section id="portfolio" class="portfolio-section">
        <div class="container">
            <h2 class="porto">TEAM MABIM KEL-8</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item">
                        <img src="fm.jpeg" alt="Project 1">
                        <div class="portfolio-overlay">
                         <video autoplay muted loop playsinline>
                        <source src="fj.mp4" type="video/mp4">
                        </video>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item">
                        <img src="fauzi.jpeg" alt="Project 2">
                        <div class="portfolio-overlay">
                            <video autoplay muted loop playsinline>
                            <source src="vfauzi.mp4" type="video/mp4">
                            </video>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item">
                        <img src="udin.jpeg" alt="Project 3">
                        <div class="portfolio-overlay">
                            <video autoplay muted loop playsinline>
                            <source src="vudin.mp4" type="video/mp4">
                            </video>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item">
                        <img src="tatu.jpeg" alt="Project 4">
                        <div class="portfolio-overlay">
                            <video autoplay muted loop playsinline>
                            <source src="vtatu.mp4" type="video/mp4">
                            </video>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item">
                        <img src="kita.jpeg" alt="Project 4">
                        <div class="portfolio-overlay">
                            <video autoplay muted loop playsinline>
                            <source src="vrahma.mp4" type="video/mp4">
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <footer class="py-4 " style="background: linear-gradient(yellow, blue);">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 Mabim Himasi Kelompok 8</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>