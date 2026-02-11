<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Kel-8</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url(himasi1.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100%;
        }
        .navbar {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .hero-img {
            height: 400px;
            object-fit: cover;
        }
        footer {
            background: linear-gradient(yellow, blue);
            color: white;
            margin-top: 50px;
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
    <a class="navbar-brand" ><marquee >KELOMPOK 8</marquee></a>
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
      <form class="d-flex">
        <a class="btn btn-danger" href="logout.php" role="button">Keluar</a>
      </form>
    </div>
  </div>
</nav>

    <div class="container mt-4">
        <div class="card mb-4">
            <img src="himasi.jpg" class="card-img-top hero-img">
            <div class="card-body">
                <span class="badge bg-danger mb-2"><marquee direction="up" scrollamount="2">BREAKING NEWS</marquee></span>
                <h2 class="card-title fw-bold">Mabim Himpunan Mahasiswa Sistem Informasi 2026</h2>
                <p class="card-text text-muted">Saat ini masa bimbingan (Mabim) Himasi, sedang berlangsung di Universitas Mathla'ul Anwar Banten. </p>
                <small class="text-muted">7 Februari 2026 • 2 jam yang lalu</small>
            </div>
        </div>

        <h3 class="mb-4" style="background: linear-gradient(blue, yellow); color: white;"><marquee>🔥Berita Terbaru🔥</marquee></h3>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="b1.jpeg" class="card-img-top">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><marquee direction="up" scrollamount="2">KEUANGAN</marquee></span>
                        <h5 class="card-title">Rupiah Melemah</h5>
                        <p class="card-text">Nilai tukar rupiah ditutup melemah sekitar 6 poin menjadi Rp16.811 per dolar AS. Pelemahan ini dipengaruhi situasi global, terutama meningkatnya ketegangan antara Amerika Serikat dan Iran yang membuat pasar keuangan tidak stabil.</p>
                        <small class="text-muted">4 jam yang lalu</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <img src="b2.jpeg" class="card-img-top">
                    <div class="card-body">
                        <span class="badge bg-success mb-2"><marquee direction="up" scrollamount="2">EMAS</marquee></span>
                        <h5 class="card-title">Harga Emas Masih Stabil</h5>
                        <p class="card-text">Harga emas pada perdagangan hari ini relatif stabil di berbagai platform seperti Pegadaian dan Lakuemas. Investor disarankan tetap memantau pergerakan harga karena bisa berubah sewaktu-waktu. </p>
                        <small class="text-muted">5 jam yang lalu</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <img src="b3.jpeg" class="card-img-top">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2"><marquee direction="up" scrollamount="2">INDONESIA</marquee></span>
                        <h5 class="card-title">Deputi Gubernur Baru Bank Indonesia</h5>
                        <p class="card-text">Thomas Djiwandono resmi dilantik sebagai Deputi Gubernur Bank Indonesia untuk periode 2026–2031. Pelantikan dilakukan di Mahkamah Agung berdasarkan Keputusan Presiden.</p>
                        <small class="text-muted">7 jam yang lalu</small>
                    </div>
                </div>
            </div>  
        </div>
    </div>

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 Mabim Himasi Kelompok 8</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const cards = document.querySelectorAll('.card');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });

        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 2.5s, transform 0.5s';
            observer.observe(card);
        });
    </script>

</body>
</html>