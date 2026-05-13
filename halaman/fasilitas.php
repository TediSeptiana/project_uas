<?php 
$title = "Fasilitas - SMPN 1 Pancalang";
$current_page = 'fasilitas';
include 'layouts/header.php'; 
?>

    <!-- Page Header -->
    <section class="page-header"
        style="background: url('../assets/img/hero_bg.png'); background-size: cover; background-position: center; padding: 60px 0; color: white; text-align: center; position: relative;">
        <!-- Overlay -->
        <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.6);"></div>

        <div class="container" style="position: relative; z-index: 1;">
            <h1 style="font-size: 2.5em; font-weight: bold;">FASILITAS SEKOLAH</h1>
            <div class="breadcrumb" style="margin-top: 10px; color: #ddd;">
                <a href="index.php" style="color: #fff;">Beranda</a> / <span>Fasilitas</span>
            </div>
        </div>
    </section>

    <!-- Facilities Content -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title text-center">Fasilitas Penunjang Belajar</h2>
            <div class="icon-divider text-center"><i class="far fa-building"></i></div>

            <p class="text-center" style="max-width: 800px; margin: 0 auto 50px; color: #666;">
                SMPN 1 Pancalang menyediakan berbagai fasilitas lengkap untuk menunjang kegiatan belajar mengajar
                dan pengembangan bakat siswa. Kami berkomitmen memberikan lingkungan terbaik bagi para siswa.
            </p>

            <div class="facilities-grid">
                <div class="facility-card">
                    <img src="https://placehold.co/600x400/004085/FFF?text=Ruang+Kelas" alt="Ruang Kelas">
                    <div class="f-content">
                        <h4>Ruang Kelas Nyaman</h4>
                        <p>Ruang kelas yang bersih, nyaman, dan dilengkapi dengan ventilasi udara yang baik serta
                            pencahayaan yang cukup.</p>
                    </div>
                </div>

                <div class="facility-card">
                    <img src="../assets/img/fasilitas/lab_komputer.jpg" alt="Laboratorium Komputer">
                    <div class="f-content">
                        <h4>Laboratorium Komputer</h4>
                        <p>Fasilitas laboratorium komputer modern dengan spesifikasi PC terbaru dan koneksi internet
                            berkecepatan tinggi.</p>
                    </div>
                </div>

                <div class="facility-card">
                    <img src="https://placehold.co/600x400/ff6b00/FFF?text=Perpustakaan" alt="Perpustakaan">
                    <div class="f-content">
                        <h4>Perpustakaan Lengkap</h4>
                        <p>Koleksi buku lengkap mulai dari buku pelajaran, buku fiksi, hingga referensi digital untuk
                            menambah wawasan siswa.</p>
                    </div>
                </div>

                <div class="facility-card">
                    <img src="https://placehold.co/600x400/00b4eb/FFF?text=Lapangan+Olahraga" alt="Lapangan Olahraga">
                    <div class="f-content">
                        <h4>Sarana Olahraga</h4>
                        <p>Lapangan serbaguna yang luas untuk kegiatan olahraga seperti futsal, basket, voli, dan
                            upacara bendera.</p>
                    </div>
                </div>

                <div class="facility-card">
                    <img src="https://placehold.co/600x400/555/FFF?text=Masjid" alt="Masjid Sekolah">
                    <div class="f-content">
                        <h4>Masjid Sekolah</h4>
                        <p>Sarana ibadah yang luas dan nyaman untuk kegiatan sholat berjamaah dan kegiatan keagamaan
                            lainnya.</p>
                    </div>
                </div>

                <div class="facility-card">
                    <img src="https://placehold.co/600x400/333/FFF?text=Kantin" alt="Kantin Sehat">
                    <div class="f-content">
                        <h4>Kantin Sehat</h4>
                        <p>Kantin yang menyediakan makanan dan minuman sehat, higienis, dan terjangkau bagi siswa dan
                            guru.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'layouts/footer.php'; ?>
