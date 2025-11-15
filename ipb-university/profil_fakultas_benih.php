<?php
$title = "Fakultas Benih - IPB University";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            color: #333;
            font-family: 'Segoe UI', sans-serif;
            scroll-behavior: smooth;
        }
        header {
            background: url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: white;
            padding: 120px 0;
            text-align: center;
            position: relative;
        }
        header::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 50, 0, 0.6);
        }
        header h1, header p {
            position: relative;
            z-index: 1;
        }
        .nav-tabs .nav-link {
            color: #006400;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .nav-tabs .nav-link.active {
            background-color: #006400;
            color: white;
        }
        .nav-tabs .nav-link:hover {
            color: #004d00;
        }
        .tab-content {
            margin-top: 30px;
            min-height: 200px;
        }
        footer {
            background-color: #004d00;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #006400;
            color: white;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            display: none;
            z-index: 1000;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #006400;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Fakultas Benih IPB</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="#visi">Visi & Misi</a></li>
        <li class="nav-item"><a class="nav-link" href="#program">Program Studi</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<header>
    <div class="container position-relative">
        <h1 class="display-4 fw-bold">Fakultas Benih IPB University</h1>
        <p class="lead">Unggul dalam pendidikan, riset, dan inovasi di bidang perbenihan tropika</p>
    </div>
</header>

<!-- Content -->
<div class="container my-5">
    <ul class="nav nav-tabs justify-content-center" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab">Profil</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="visi-tab" data-bs-toggle="tab" data-bs-target="#visi" type="button" role="tab">Visi & Misi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="program-tab" data-bs-toggle="tab" data-bs-target="#program" type="button" role="tab">Program Studi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="fasilitas-tab" data-bs-toggle="tab" data-bs-target="#fasilitas" type="button" role="tab">Fasilitas</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="dosen-tab" data-bs-toggle="tab" data-bs-target="#dosen" type="button" role="tab">Dosen & Staf</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="map-tab" data-bs-toggle="tab" data-bs-target="#map" type="button" role="tab">Peta & Kontak</button>
        </li>
    </ul>

    <div class="tab-content" id="profileTabsContent">
        <!-- PROFIL -->
        <div class="tab-pane fade show active" id="profil" role="tabpanel">
            <h3 class="fw-bold mt-3">Tentang Fakultas</h3>
            <p>
                Fakultas Benih IPB merupakan fakultas yang fokus pada pengembangan ilmu dan teknologi perbenihan tanaman tropika.
                Fakultas ini berperan penting dalam mendukung ketahanan pangan dan pertanian berkelanjutan melalui pendidikan, penelitian, dan inovasi teknologi.
            </p>
        </div>

        <!-- VISI & MISI -->
        <div class="tab-pane fade" id="visi" role="tabpanel">
            <h3 class="fw-bold mt-3">Visi</h3>
            <p>
                Menjadi fakultas unggulan dalam bidang perbenihan dan bioteknologi tanaman tropika yang berdaya saing global.
            </p>
            <h3 class="fw-bold mt-4">Misi</h3>
            <ul>
                <li>Menyelenggarakan pendidikan berkualitas di bidang perbenihan dan bioteknologi tanaman.</li>
                <li>Melakukan penelitian inovatif dan aplikatif di bidang benih dan bioteknologi.</li>
                <li>Melaksanakan pengabdian masyarakat untuk mendukung pembangunan pertanian nasional.</li>
                <li>Menjalin kolaborasi dengan industri dan lembaga riset internasional.</li>
            </ul>
        </div>

        <!-- PROGRAM STUDI -->
        <div class="tab-pane fade" id="program" role="tabpanel">
            <h3 class="fw-bold mt-3">Program Studi</h3>
            <ul>
                <li>Sarjana (S1) Ilmu dan Teknologi Benih</li>
                <li>Magister (S2) Bioteknologi Tanaman</li>
                <li>Doktor (S3) Ilmu Perbenihan Tropika</li>
            </ul>
        </div>

        <!-- FASILITAS -->
        <div class="tab-pane fade" id="fasilitas" role="tabpanel">
            <h3 class="fw-bold mt-3">Fasilitas</h3>
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <img src="https://images.unsplash.com/photo-1581090700227-1e37b190418e?auto=format&fit=crop&w=800&q=80" class="card-img-top rounded" alt="Greenhouse IPB">
                        <div class="card-body">
                            <h5 class="card-title">Greenhouse & Kebun Percobaan</h5>
                            <p class="card-text">Tempat praktikum dan penelitian tanaman tropika.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <div class="card-body">
                            <h5 class="card-title">Laboratorium Bioteknologi</h5>
                            <p class="card-text">Fasilitas canggih untuk penelitian kultur jaringan dan bioteknologi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <div class="card-body">
                            <h5 class="card-title">Perpustakaan & Ruang Diskusi</h5>
                            <p class="card-text">Sumber referensi ilmiah dan ruang kolaborasi mahasiswa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DOSEN -->
        <div class="tab-pane fade" id="dosen" role="tabpanel">
            <h3 class="fw-bold mt-3">Dosen & Staf</h3>
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <div class="card-body">
                            <h5 class="card-title">Dr. Ir. Suryana, M.Sc</h5>
                            <p class="card-text"><strong>Dekan</strong><br>Teknologi Benih</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <div class="card-body">
                            <h5 class="card-title">Dr. Lestari Dewi, M.Si</h5>
                            <p class="card-text"><strong>Wakil Dekan Akademik</strong><br>Genetika Tanaman</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <div class="card-body">
                            <h5 class="card-title">Ir. Andi Rahman, M.Agr</h5>
                            <p class="card-text"><strong>Dosen</strong><br>Manajemen Produksi Benih</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PETA -->
        <div class="tab-pane fade" id="map" role="tabpanel">
            <h3 class="fw-bold mt-3">Kontak & Lokasi</h3>
            <p>
                📍 Jalan Raya Dramaga, Kampus IPB Dramaga, Bogor, Jawa Barat 16680 <br>
                ☎️ (0251) 862-1234 <br>
                ✉️ fakultasbenih@ipb.ac.id
            </p>
            <div class="ratio ratio-16x9">
                <iframe src="https://www.google.com/maps?q=IPB+University+Dramaga+Bogor&output=embed" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> Fakultas Benih - IPB University
</footer>

<button class="scroll-top" id="scrollTopBtn">&#8679;</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Scroll to top button
    const scrollBtn = document.getElementById('scrollTopBtn');
    window.onscroll = () => {
        scrollBtn.style.display = (window.scrollY > 300) ? 'flex' : 'none';
    };
    scrollBtn.addEventListener('click', () => {
        window.scrollTo({top: 0, behavior: 'smooth'});
    });

    // Tab animation (fade + slide)
    const tabsEl = document.querySelectorAll('#profileTabs button');
    tabsEl.forEach(tab => {
        tab.addEventListener('shown.bs.tab', (e) => {
            const targetId = e.target.dataset.bsTarget;
            const tabContent = document.querySelector(targetId);
            tabContent.classList.add('animate__animated', 'animate__fadeInUp');
            setTimeout(() => tabContent.classList.remove('animate__animated', 'animate__fadeInUp'), 800);
        });
    });
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</body>
</html>
