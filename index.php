<?php
include "koneksi.php"; 
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HSR KNOWLEDGE</title>
    <link rel="icon" href="img/download.jpg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>   
  <body>
    <!-- nav begin -->
        <nav class="navbar navbar-expand-lg bg-secondary-subtle sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">About Honkai Star Rails</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#article">Article</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#gallery">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#schedule">Schedule</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#profile">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php" target="_blank">Login</a>
                </li>
            </ul>
            <div>
                <button id="tombolterang" class="btn btn-outline-dark btn-sm">☀️</button>
                <button id="tombolgelap" class="btn btn-outline-dark btn-sm">🌙</button>
            </div>
            </div>
        </div>
        </nav>
    <!-- nav end -->
    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-body-tertiary text-sm-start">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center">
                <img src="img/Honkai-Star-Rail-Custom-Poster.avif" class="img-fluid" width="300">
                <div>
                    <h1 class="fw-bold display-4">
                        Embark on a Journey Beyond the Stars
                    </h1>
                    <h4 class="lead display-6">
                        Jelajahi galaksi bersama Astral Express dalam petualangan turn-based epik
                    </h4>
                    <h6>
                        <span id="tanggal"></span>
                        <span id="jam"></span>
                    </h6>
                </div>
            </div>
        </div>
    </section>
    <!-- hero end -->
    <!-- article begin -->
    <section id="article" class="text-center p-5">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){
        ?>
            <div class="col">
            <div class="card h-100">
                <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
                <div class="card-body">
                <h5 class="card-title"><?= $row["judul"]?></h5>
                <p class="card-text">
                    <?= $row["isi"]?>
                </p>
                </div>
                <div class="card-footer">
                <small class="text-body-secondary">
                    <?= $row["tanggal"]?>
                </small>
                </div>
            </div>
            </div>
            <?php
        }
        ?> 
        </div>
    </div>
    </section>
    <!-- article end -->
     
    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-body-tertiary">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Gallery</h1>
            <div>
                <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                    <img src="img/Screenshot_20250822_025555_HonkaiStarRail.jpg" class="d-block w-100" alt="Castorice.fren">
                    </div>
                    <div class="carousel-item">
                    <img src="img/Screenshot_20250815_022909_HonkaiStarRail.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="img/Screenshot_20250815_015906_HonkaiStarRail.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="img/image98.png" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="img/image67.png" class="d-block w-100" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                </div>
            </div>
        </div>
    </section>
    <!-- gallery end -->

    <!-- jadwal begin -->
    <section id="schedule" class="p-5 text-center bg-secondary">
    <div class="container">
        <h2>Jadwal Kuliah & Kegiatan Mahasiswa</h2>

        <div class="row row-cols-1 row-cols-md-4 g-3 justify-content-center">

        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-danger-subtle">
            <div class="card-body">
                <h5 class="fw-bold text-danger">Senin</h5>
                <p>09.30 - 12.00<br>Logika Informatika<br>Ruang H.5.12</p>
                <p>14.10 - 15.50<br>Basis Data<br>Ruang H.5.10</p>
            </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-success-subtle">
            <div class="card-body">
                <h5 class="fw-bold text-success">Selasa</h5>
                <p>12.30 - 15.00<br>Rekayasa Perangkat Lunak<br>Ruang H.5.10</p>
                <p>15.30 - 18.00<br>Sistem Operasi<br>Ruang D.3.2</p>
            </div>
            </div>
        </div>


        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-primary-subtle">
            <div class="card-body">
                <h5 class="fw-bold text-primary">Rabu</h5>
                <p>09.30 - 12.00<br>Kriptografi<br>Ruang H.5.13</p>
                <p>12.30 - 14.10<br>Pemograman Berbasis Web<br>Ruang D.2.J</p>
            </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-info-subtle">
            <div class="card-body">
                <h5 class="fw-bold text-info">Kamis</h5>
                <p>14.10 - 15.50<br>Basis Data<br>Ruang G.2.K</p>
            </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-warning-subtle">
            <div class="card-body">
                <h5 class="fw-bold text-warning">Jumat</h5>
                <p>09.30 - 12.00<br>Probabilitas dan Statistik<br>Ruang H.3.2</p>
                <p>12.20 - 15.00<br>Penambangan Data<br>Kulino</p>
            </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-secondary-subtle">
            <div class="card-body">
                <h5 class="fw-bold text-secondary">Sabtu</h5>
                 <p>Tidak Ada Jadwal</p>
            </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-dark-subtle">
            <div class="card-body">
                <h5 class="fw-bold text-dark">Minggu</h5>
                <p>Tidak Ada Jadwal</p>
            </div>
            </div>
        </div>

        </div>
    </div>
    </section>
    <!-- jadwal end -->

    <!-- profile begin -->
    <section id="profile" class="p-5 text-center bg-body-tertiary">
    <div class="container">
        <h2 class="fw-bold mb-4 text-uppercase">Profile Mahasiswa</h2>

        <div class="row justify-content-center align-items-center">

        <!-- Foto Profil -->
        <div class="col-md-4 mb-4 mb-md-0">
           <img src="img/APALAH.png" class="img-fluid rounded-circle" width="200" alt="Foto Profil">
        </div>

        <!-- Data Profil -->
        <div class="col-md-6 justify-content-center">
        <div class="card border-2 shadow-sm d-inline-block">
            <div class="card-body p-3">
            <table class="table table-borderless mb-0">
                <tr>
                <th class="border-end px-3 py-2"><i class="bi bi-person-fill"></i> Nama</th>
                <td class="px-3 py-2">Clarista Felisya Wijaya</td>
                </tr>
                <tr>
                <th class="border-end px-3 py-2"><i class="bi bi-card-text"></i> NIM</th>
                <td class="px-3 py-2">A11.2024.15557</td>
                </tr>
                <tr>
                <th class="border-end px-3 py-2"><i class="bi bi-journal-code"></i> Program Studi</th>
                <td class="px-3 py-2">Teknik Informatika</td>
                </tr>
                <tr>
                <th class="border-end px-3 py-2"><i class="bi bi-envelope-fill"></i> Email</th>
                <td class="px-3 py-2">a1124155557@students.dinus.ac.id</td>
                </tr>
                <tr>
                <th class="border-end px-3 py-2"><i class="bi bi-telephone-fill"></i> Telepon</th>
                <td class="px-3 py-2">081234567890</td>
                </tr>
                <tr>
                <th class="border-end px-3 py-2"><i class="bi bi-geo-alt-fill"></i> Alamat</th>
                <td class="px-3 py-2">Jalan Melati</td>
                </tr>
            </table>
            </div>
        </div>
        </div>
        </div>
    </div>
    </section>
    <!-- profile end -->


    <!-- footer begin -->
    <footer class="text-center p-5 bg-secondary">
        <div>

            <a href="https://www.instagram.com/honkaistarrail"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
            <a href="https://x.com/honkaistarrail"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
            <a href="https://www.tiktok.com/@honkaistarrail_official"><i class="bi bi-tiktok h2 p-2 text-dark"></i></a>
        </div>
        <div>Yuki &copy; 2025</div>
    </footer>
    <!-- footer end -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <!-- tanggal dan jam digital -->
    <script type="text/javascript">
        window.setTimeout("tampilWaktu()",1000);

        function tampilWaktu() {
            var waktu = new Date();
            var bulan = waktu.getMonth() + 1;

            setTimeout("tampilWaktu()",1000);
            document.getElementById("tanggal").innerHTML = waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
        document.getElementById("jam").innerHTML = waktu.getHours() + ":" + waktu.getMinutes() + ":" + waktu.getSeconds();
        }
    </script>

    <!-- dark mode -->
        <script>
            const tombolgelap = document.getElementById("tombolgelap");
            const tombolterang = document.getElementById("tombolterang");
            const body = document.body;

            tombolgelap.addEventListener("click", () => {
                body.setAttribute("data-bs-theme", "dark");
            });

            tombolterang.addEventListener("click", () => {
                body.setAttribute("data-bs-theme", "light");
            });
        </script>
    </body>
</html>