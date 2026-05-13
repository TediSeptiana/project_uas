<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SMPN 1 Pancalang'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container flex justify-between">
            <div class="contact-info">
                <span><i class="fas fa-phone-alt"></i> 0877-7292-4890</span>
                <span><i class="fas fa-envelope"></i> info@smpn1pancalang.com</span>
            </div>
            <div class="social-links flex gap-20">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="daftar.php" class="btn btn-outline" style="margin-left: 10px;">DAFTAR</a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <header>
        <div class="container flex justify-between">
            <div class="logo">
                <div class="flex gap-10">
                    <img src="../assets/img/logo.png" alt="Logo SMK">
                    <div>
                        <h2 style="color: var(--primary-blue); font-size: 1.2em; line-height: 1.1;">SMPN 1
                            PANCALANG<br><small style="font-size: 0.6em; color: #777;">UNGGUL, BERPRESTASI, DAN BERDAYA
                                SAING</small></h2>
                    </div>
                </div>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php" <?php echo ($current_page == 'home') ? 'style="color: var(--card-orange);"' : ''; ?>>Beranda</a></li>
                    <li><a href="#">Profil <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i></a></li>
                    <li><a href="fasilitas.php" <?php echo ($current_page == 'fasilitas') ? 'style="color: var(--card-orange);"' : ''; ?>>Fasilitas</a></li>
                    <li><a href="ekstrakurikuler.php" <?php echo ($current_page == 'ekskul') ? 'style="color: var(--card-orange);"' : ''; ?>>Ekstrakurikuler</a></li>
                    <li><a href="informasi.php" <?php echo ($current_page == 'informasi') ? 'style="color: var(--card-orange);"' : ''; ?>>Informasi</a></li>
                    <li><a href="galeri.php" <?php echo ($current_page == 'galeri') ? 'style="color: var(--card-orange);"' : ''; ?>>Galeri</a></li>
                    <li><a href="kontak.php" <?php echo ($current_page == 'kontak') ? 'style="color: var(--card-orange);"' : ''; ?>>Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>
