<?php 
$title = "Beranda - SMPN 1 Pancalang";
$current_page = 'home';
include 'layouts/header.php'; 
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>INFORMASI PPDB SMPN 1 Pancalang TAHUN 2020/2021</h1>
                <a href="daftar.php" class="btn btn-primary">LIHAT SELENGKAPNYA</a>
            </div>
        </div>
        <div
            style="position: absolute; width: 100%; display: flex; justify-content: space-between; padding: 0 40px; pointer-events: none;">
            <div
                style="background: rgba(255,255,255,0.5); width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; pointer-events: auto; cursor: pointer;">
                <i class="fas fa-chevron-left"></i>
            </div>
            <div
                style="background: rgba(255,255,255,0.5); width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; pointer-events: auto; cursor: pointer;">
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>
    </section>

    <!-- Acceptance Check Section -->
    <section class="check-status">
        <div class="container">
            <div class="check-status-container">
                <h3><i class="fas fa-user-check" style="margin-right: 10px;"></i> CEK STATUS PENERIMAAN</h3>
                <form action="#" method="POST" class="check-status-form">
                    <input type="text" name="nama" placeholder="Masukan Nama Lengkap" required>
                    <input type="text" name="nisn" placeholder="Masukan NISN" required>
                    <button type="submit">CEK STATUS</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Info Cards -->
    <section class="features">
        <div class="feature-card green">
            <h3>SEKOLAH BERBASIS KOMUNITAS</h3>
            <p>SMPN 1 Pancalang merupakan salah satu sekolah berbasis komunitas yang ada di Kabupaten Lebak. Tentang
                Pendidikan Berbasis KOMUNITAS adalah sebagai konsep dimana pendidikan dikelola oleh komunitas.</p>
        </div>
        <div class="feature-card orange">
            <h3>BERPRESTASI</h3>
            <p>SMPN 1 Pancalang selalu ingin menciptakan SDM atau lulusan yang berprestasi dalam berbagai bidang. Baik
                itu dibidang keahlian yang diampu oleh peserta didik maupun minat perorang seperti olahraga, kesenian
                dan lainnya.</p>
        </div>
        <div class="feature-card cyan">
            <h3>BERDAYA SAING</h3>
            <p>Perkembangan zaman yang sangat maju ini membuat setiap orang harus memiliki daya saing yang tinggi untuk
                mencapai pekerjaan impiannya. Maka dengan itu SMPN 1 Pancalang ingin menciptakan SDM yang berdaya
                saing tinggi.</p>
        </div>
    </section>

    <!-- Principal Section -->
    <section class="principal-section">
        <div class="container">
            <div class="principal-grid">
                <div class="principal-img">
                    <img src="../assets/img/principal.png" alt="Kepala Sekolah">
                </div>
                <div class="principal-content">
                    <h2>PRAKATA KEPALA SEKOLAH</h2>
                    <div class="icon-divider"><i class="fas fa-graduation-cap"></i></div>
                    <p>Bismillahirrahmanirrahim Assalamualaikum Warahmatullahi Wabarakatuh Kami mengucapkan selamat
                        datang di Website kami SMPN 1 PANCALANG yang saya tujukan untuk
                        seluruh unsur pimpinan, guru, karyawan dan siswa masyarakat guna dapat mengakses seluruh
                        informasi tentang segala profil, aktifitas/kegiatan serta fasilitas sekolah kami. Kami selaku
                        pimpinan sekolah mengucapkan terima kasih kepada tim pembuat Website ini yang telah berusaha
                        untuk dapat lebih memperkenalkan...</p>
                    <a href="#" class="btn btn-primary">View More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section class="facilities">
        <div class="container">
            <h2 class="section-title">FASILITAS</h2>
            <div class="icon-divider"><i class="fas fa-graduation-cap"></i></div>

            <div class="facilities-grid">
                <div class="facility-item">
                    <div class="icon-circle">
                        <i class="far fa-building"></i>
                    </div>
                    <h4>GEDUNG MILIK SENDIRI</h4>
                    <p>Kami memiliki gedung sendiri dengan lahan yang luas, sehingga membuat kegiatan belajar dan
                        mengajar nyaman.</p>
                </div>
                <div class="facility-item">
                    <div class="icon-circle">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4>TENAGA PENDIDIK BERKOMPETEN</h4>
                    <p>Setiap tenaga pendidik yang ada di SMPN 1 Pancalang mengajar sesuai dengan bidang tenaga
                        pendidik saat kuliah.</p>
                </div>
                <div class="facility-item">
                    <div class="icon-circle">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h4>BEBAS BIAYA SPP</h4>
                    <p>Tidak ada lagi alasan biaya untuk melanjutkan sekolah ke jenjang SMP. Karena di SMPN 1 Pancalang kami membebaskan biaya SPP bulanan.</p>
                </div>
                <div class="facility-item">
                    <div class="icon-circle">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <h4>FASILITAS LENGKAP</h4>
                    <p>Tersedia sarana olahraga dan praktek yang cukup lengkap, termasuk akses wifi gratis untuk
                        menunjang pembelajaran siswa.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Informasi Section -->
    <section class="news-section">
        <div class="container">
            <h2 class="section-title text-center" style="margin-bottom: 40px;">INFORMASI</h2>

            <div class="news-custom-grid">
                <?php
                include '../koneksi.php';
                $news_query = "SELECT * FROM informasi WHERE status = 'Publikasi' ORDER BY tanggal_posting DESC LIMIT 3";
                $news_result = mysqli_query($koneksi, $news_query);
                
                if (!$news_result):
                ?>
                    <div style="grid-column: 1/-1; background: #fff3cd; color: #856404; padding: 20px; border-radius: 8px; border: 1px solid #ffeeba; text-align: center;">
                        <i class="fas fa-exclamation-triangle"></i> Data Informasi belum tersedia. <br>
                        <small>Silakan impor <strong>database.sql</strong> untuk mengaktifkan fitur ini.</small>
                    </div>
                <?php else:
                    $i = 1;
                    while($news = mysqli_fetch_assoc($news_result)):
                        $is_featured = ($i == 3) ? 'featured' : '';
                    ?>
                    
                    <?php if ($is_featured): ?>
                    <!-- Card 3: Featured -->
                    <a href="detail_informasi.php?id=<?php echo $news['id']; ?>" class="n-card featured" style="text-decoration: none; color: inherit;">
                        <img src="<?php echo $news['gambar']; ?>" alt="<?php echo htmlspecialchars($news['judul']); ?>" class="n-bg-img">
                        <div class="n-overlay">
                            <span class="n-category-light"><?php echo htmlspecialchars($news['kategori']); ?></span>
                            <h3><?php echo htmlspecialchars($news['judul']); ?></h3>
                        </div>
                    </a>
                    <?php else: ?>
                    <!-- Card Standard -->
                    <a href="detail_informasi.php?id=<?php echo $news['id']; ?>" class="n-card" style="text-decoration: none; color: inherit;">
                        <div class="n-img">
                            <img src="<?php echo $news['gambar']; ?>" alt="<?php echo htmlspecialchars($news['judul']); ?>">
                        </div>
                        <div class="n-content">
                            <span class="n-category"><?php echo htmlspecialchars($news['kategori']); ?></span>
                            <h3><?php echo htmlspecialchars($news['judul']); ?></h3>
                        </div>
                    </a>
                    <?php endif; ?>

                    <?php 
                    $i++;
                    endwhile; 
                endif;
                ?>
            </div>

            <div class="text-center" style="margin-top: 40px;">
                <a href="informasi.php" class="btn-news">LIHAT BERITA LAINNYA</a>
            </div>
        </div>
    </section>

<?php include 'layouts/footer.php'; ?>