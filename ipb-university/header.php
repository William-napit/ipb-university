<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style-header.css">
    <title>IPB University | Benih</title>

    <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500&display=swap" rel="stylesheet">
    
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <!-- bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar-->
    <div class="sidebar">
        <ul class="navbar-nav"> 
            <li><a href="home.php"><i class="fa-solid fa-house"></i> Home</a></li>
            <li><a href="#penghargaan"><i class="fas fa-medal"></i> Profil</a></li>
            <li><a href="#skills"><i class="fas fa-brain"></i> Akademis</a></li>
            <li><a href="#portofolio"><i class="fas fa-paperclip"></i> Mahasiswa</a></li>
            <li><a href="#myproject"><i class="fas fa-cube"></i> Berita</a></li>
            <li><a href="#kontak"><i class="fas fa-address-book"></i> Kontak</a></li>
        </ul>
    </div>

    <!-- Header-->
    <header>
        <div class="bungkus">
            <h1><a href="#">IPB-University</a></h1>
            <ul>
                <li><a href="home.php">Home</a></li>

                <li>
                    <a href="#penghargaan">Profil <i class="fa-solid fa-caret-down"></i></a>
                    <ul class="dropdown">
                        <li><a href="#sejarah">Sejarah</a></li>
                        <li><a href="#visimisi">Visi & Misi</a></li>
                        <li><a href="#struktur">Struktur Organisasi</a></li>
                        <li><a href="#dosen">Dosen & Staff</a></li>
                    </ul>
                </li>

                <li><a href="#skills">Akademis</a></li>
                <li><a href="#portofolio">Mahasiswa</a></li>
                <li><a href="#myproject">Berita</a></li>
                <li><a href="#kontak">Kontak</a></li>   
            </ul>

            <!--menu mobile-->
            <div class="mobile-menu" id="menu-toggle"><i class="fas fa-bars"></i></div>
        </div>
    </header>
    <script src="js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>




</html>
