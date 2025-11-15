<?php include 'header.php'; ?>

<style>
    .container{
        margin-top: 5rem;
        margin-bottom: 2rem;
    }
/* Tinggi hero carousel */
.hero-carousel img {
    height: 90vh;
    object-fit: cover;
    filter: brightness(60%);
    border-radius: 15px;
}

/* Fade effect */
.carousel.carousel-fade .carousel-item {
    transition: opacity 1.2s ease-in-out;
}

.carousel-inner .carousel-item .carousel-caption h2
{
    color:#6B8E23;
}

.carousel-inner .carousel-item .carousel-caption p{
    color: white;
}
/* Animasi teks */
.fadeUp {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 1s forwards;
}

@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Button CTA */
.cta-btn {
    background: #6B8E23; /* olive green */
    color: white;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 18px;
    text-decoration: none;
    transition: 0.3s;
}

.cta-btn:hover {
    background: #2e4600;
    color: #fff;
}

.opened{
    background-color: #F5F5F5;
    padding-bottom: 1rem;
}

section{
    
    max-width: 1300px;
    margin-left: auto;
    margin-right: auto; 
    
}
/* Responsif */
@media (max-width: 768px) {
    .hero-carousel img {
        height: 280px;
    }
    .carousel-caption h2 {
        font-size: 28px;
    }
    .carousel-caption p {
        font-size: 14px;
    }
    .cta-btn {
        font-size: 14px;
        padding: 8px 18px;
    }

    section{
        width: 95%;
/*        max-width: 300px; */
        margin-left: auto;
        margin-right: auto;
       
        }
}
</style>

    <div class="container">
        <div id="carouselHero" class="carousel slide carousel-fade hero-carousel" 
         data-bs-ride="carousel" data-bs-interval="5000">

            <!-- Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselHero" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#carouselHero" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carouselHero" data-bs-slide-to="2"></button>
            </div>
            
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="carousel/slide1.jpeg" class="d-block w-100" alt="">
                    <div class="carousel-caption fadeUp">
                        <h2 class="fw-bold">Selamat Datang di Fakultas Benih</h2>
                        <p>Mengembangkan generasi unggul di bidang pertanian & teknologi perbenihan</p>
                        <a href="#" class="cta-btn mt-2 d-inline-block">Pelajari Program Studi</a>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="carousel/slide2.jpeg" class="d-block w-100" alt="">
                    <div class="carousel-caption fadeUp">
                        <h2 class="fw-bold">Riset & Inovasi Perbenihan</h2>
                        <p>Mendukung penelitian untuk menghasilkan varietas unggul dan berkelanjutan</p>
                        <a href="#" class="cta-btn mt-2 d-inline-block">Lihat Kegiatan Riset</a>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="carousel/slide1.jpeg" class="d-block w-100" alt="">
                    <div class="carousel-caption fadeUp">
                        <h2 class="fw-bold">Lingkungan Belajar Modern</h2>
                        <p>Fasilitas laboratorium lengkap untuk menunjang pembelajaran mahasiswa</p>
                        <a href="#" class="cta-btn mt-2 d-inline-block">Kunjungi Fakultas</a>
                    </div>
                </div>

            </div>

            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#carouselHero" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>


    <section class="py-0 mb-4">
        <h2 class="text-center mb-4">
            Selamat Datang Di Website Program Studi Ilmu dan Teknologi Benih<br>(Pascasarjana)
        </h2>

        <!-- Quote Section -->
        <div class="quote-section text-center p-5 rounded" style="background-color: rgba(46,125,50,0.1);">
            <p class="quote-text" style="font-size: 24px; color:#708090; font-style: italic; margin-bottom: 15px;">
                “Benih yang baik adalah awal dari pertanian yang sukses dan masa depan yang berkelanjutan.”
            </p>
            <p class="quote-author" style="font-size: 18px; font-weight: bold; color: #2E7D32;">
                – Fakultas Benih IPB University -
            </p>
        </div>
    </section>

    <section id="about-faculty" class="py-5">
            <h2 class="text-center mb-4">Tentang Fakultas Benih</h2>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p style="font-size:18px; line-height:1.6;">
                        Fakultas Benih IPB University berdiri untuk mengembangkan ilmu dan teknologi benih secara komprehensif. 
                        Kami berkomitmen untuk mencetak lulusan unggul yang mampu bersaing di tingkat nasional dan internasional, 
                        serta mendukung riset dan inovasi di bidang perbenihan.
                    </p>
                    <p style="font-size:18px; line-height:1.6;">
                        Fakultas ini memiliki sejarah panjang dalam penelitian benih, pendidikan, dan kerja sama dengan industri pertanian.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="carousel/slide1.jpeg" alt="Gedung Fakultas" class="img-fluid rounded shadow">
                </div>
            </div>
    </section>



    <section id="faculty-highlights" class="py-5" style="background-color: #F5F5F5;">
        <h2 class="text-center mb-5">Keunggulan Fakultas</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <i class="bi bi-flower1" style="font-size:50px; color:#2E7D32;"></i>
                <h5 class="mt-3">Laboratorium Modern</h5>
                <p>Mendukung riset dan praktik mahasiswa secara maksimal.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="bi bi-award" style="font-size:50px; color:#2E7D32;"></i>
                <h5 class="mt-3">Dosen Berpengalaman</h5>
                <p>Tim pengajar yang ahli di bidang ilmu dan teknologi benih.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="bi bi-globe" style="font-size:50px; color:#2E7D32;"></i>
                <h5 class="mt-3">Kerja Sama Internasional</h5>
                <p>Bekerja sama dengan institusi pertanian global.</p>
            </div>
        </div>
    </section>

    <section id="vision-mission" class="py-5">
            <h2 class="text-center mb-5">Visi & Misi</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h5 class="fw-bold">Visi</h5>
                    <p>Mencetak lulusan unggul di bidang ilmu dan teknologi benih yang kompetitif dan berintegritas.</p>
                </div>
                <div class="col-md-6 mb-4">
                    <h5 class="fw-bold">Misi</h5>
                    <ul>
                        <li>Menyelenggarakan pendidikan berkualitas dan berstandar internasional.</li>
                        <li>Mendorong penelitian dan inovasi di bidang perbenihan.</li>
                        <li>Membangun kerja sama dengan industri dan institusi pendidikan global.</li>
                    </ul>
                </div>
            </div>
    </section>

    <?php include 'footer.php'; ?>


