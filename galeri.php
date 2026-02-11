<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <title>Galeri Kel-8</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url(himasi1.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100%;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
            padding: 20px;
        }

        .photo-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .photo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .photo-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .photo-info {
            padding: 20px;
        }

        .photo-info h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 1.3em;
        }

        .photo-info p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .photo-date {
            color: #999;
            font-size: 0.85em;
            font-style: italic;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9em;
            transition: all 0.3s;
        }

        .btn-delete {
            background-color: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background: green;
            color: white;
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
        <div class="gallery">
            <!-- Foto 1 -->
            <div class="photo-card" id="card1">
                <img src="fjrmlna.jpg">
                <div class="photo-info">
                    <h3>Fajar Maulana</h3>
                    <p>Asal Sekolah : SMK Babunnajah</p>
                    <p>Alamat : Kp. Kadu Kolecer</p>
                    <p>No Telp : 0831-6591-7297</p>
                    <p>Status : Mahasiswa</p>
                    <div class="photo-date">
                        📅 05 Februari 2026, 08:30
                    </div>
                    <div class="actions">
                        <button class="hapus btn btn-delete" onclick="hapusCard('card1')">Hapus</button>
                    </div>
                </div>
            </div>

            <!-- Foto 2 -->
            <div class="photo-card" id="card2">
                <img src="fauzi.jpeg" alt="Pantai Sunset">
                <div class="photo-info">
                    <h3>Ahmad Fauzi Hidayat</h3>
                    <p>Asal Sekolah : SMK Mathla'ul Anwar Cibuah</p>
                    <p>Alamat : Kp. Wudulan Ds. Pasirbuyut Kec. Jawilan Kab. Serang-Banten</p>
                    <p>No Telp : 0831-4062-1729</p>
                    <p>Status : Mahasiswa</p>
                    <div class="photo-date">
                        📅 04 Februari 2026, 18:15
                    </div>
                    <div class="actions">
                        <button class="hapus btn btn-delete" onclick="hapusCard('card2')">Hapus</button>
                    </div>
                </div>
            </div>

            <!-- Foto 3 -->
            <div class="photo-card" id="card3">
                <img src="kita.jpeg">
                <div class="photo-info">
                    <h3>Siti Rahmawati</h3>
                    <p>Asal Sekolah : SMK 8 Pandeglang</p>
                    <p>Alamat : Kp. Tanjungsari</p>
                    <p>No Telp : 0812-1815-4067</p>
                    <p>Status : Mahasiswa</p>
                    <div class="photo-date">
                        📅 03 Februari 2026, 21:00
                    </div>
                    <div class="actions">
                        <button class="hapus btn btn-delete" onclick="hapusCard('card3')">Hapus</button>
                    </div>
                </div>
            </div>

            <!-- Foto 4 -->
            <div class="photo-card" id="card4">
                <img src="tatu.jpeg" alt="Sawah Hijau">
                <div class="photo-info">
                    <h3>Tatu nuralfida</h3>
                    <p>Asal Sekolah : Sma al-fatih</p>
                    <p>Alamat : Kp cangkeuteuken</p>
                    <p>No Telp : 083894826748</p>
                    <p>Status : Mahasiswa</p>
                    <div class="photo-date">
                        📅 02 Februari 2026, 10:45
                    </div>
                    <div class="actions">
                        <button class="hapus btn btn-delete" onclick="hapusCard('card4')">Hapus</button>
                    </div>
                </div>
            </div>

             <!-- Foto 5 -->
            <div class="photo-card" id="card3">
                <img src="udin.jpeg">
                <div class="photo-info">
                    <h3>Ahmad Saepudin</h3>
                    <p>Asal Sekolah : MA Darul Irfan</p>
                    <p>Alamat : Kp. Tenjolahang</p>
                    <p>No Telp : 083891741079</p>
                    <p>Status : Mahasiswa</p>
                    <div class="photo-date">
                        📅 11 Februari 2026, 21:00
                    </div>
                    <div class="actions">
                        <button class="hapus btn btn-delete" onclick="hapusCard('card3')">Hapus</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const cards = document.querySelectorAll('.photo-card');
        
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

 
    function hapusCard(id) {
     if (confirm("Yakin ingin menghapus foto dan deskripsi ini?")) {
     document.getElementById(id).remove();
  }
}

    </script>
</body>
</html>