<?php 
$title = "Ekstrakurikuler - SMPN 1 Pancalang";
$current_page = 'ekskul';
include 'layouts/header.php'; 
?>

    <!-- Page Header -->
    <section class="page-header"
        style="background: url('../assets/img/hero_bg.png'); background-size: cover; background-position: center; padding: 60px 0; color: white; text-align: center; position: relative;">
        <!-- Overlay -->
        <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.6);"></div>

        <div class="container" style="position: relative; z-index: 1;">
            <h1 style="font-size: 2.5em; font-weight: bold;">EKSTRAKURIKULER</h1>
            <div class="breadcrumb" style="margin-top: 10px; color: #ddd;">
                <a href="index.php" style="color: #fff;">Beranda</a> / <span>Ekstrakurikuler</span>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title text-center">Wadah Kreativitas Siswa</h2>
            <div class="icon-divider text-center"><i class="fas fa-futbol"></i></div>

            <p class="text-center" style="max-width: 800px; margin: 0 auto 50px; color: #666;">
                SMPN 1 Pancalang memfasilitasi minat dan bakat siswa melalui berbagai kegiatan ekstrakurikuler.
                Siswa dapat memilih kegiatan yang sesuai dengan passion mereka untuk mengembangkan soft skill dan
                prestasi.
            </p>

            <div class="facilities-grid">
                <div class="ekskul-card">
                    <div class="ekskul-img">
                        <img src="https://placehold.co/400x400/5c3a21/FFF?text=PRAMUKA" alt="Pramuka">
                    </div>
                    <div class="ekskul-content">
                        <h4>PRAMUKA</h4>
                        <p>Membentuk karakter kepemimpinan, kedisiplinan, dan kemandirian siswa.</p>
                    </div>
                </div>

                <div class="ekskul-card">
                    <div class="ekskul-img">
                        <img src="https://placehold.co/400x400/b00/FFF?text=PMR" alt="PMR">
                    </div>
                    <div class="ekskul-content">
                        <h4>Palang Merah Remaja</h4>
                        <p>Melatih keterampilan pertolongan pertama dan kepedulian sosial.</p>
                    </div>
                </div>

                <div class="ekskul-card">
                    <div class="ekskul-img">
                        <img src="https://placehold.co/400x400/004085/FFF?text=PASKIBRA" alt="Paskibra">
                    </div>
                    <div class="ekskul-content">
                        <h4>PASKIBRA</h4>
                        <p>Menanamkan jiwa nasionalisme dan kedisiplinan baris-berbaris.</p>
                    </div>
                </div>

                <div class="ekskul-card">
                    <div class="ekskul-img">
                        <img src="https://placehold.co/400x400/2da4f0/FFF?text=FUTSAL" alt="Futsal">
                    </div>
                    <div class="ekskul-content">
                        <h4>Futsal</h4>
                        <p>Mengembangkan bakat olahraga sepak bola, kerjasama tim, dan sportivitas.</p>
                    </div>
                </div>

                <div class="ekskul-card">
                    <div class="ekskul-img">
                        <img src="https://placehold.co/400x400/0a0/FFF?text=ROHIS" alt="ROHIS">
                    </div>
                    <div class="ekskul-content">
                        <h4>ROHIS</h4>
                        <p>Memperdalam ilmu agama Islam dan mempererat ukhuwah islamiyah antar siswa.</p>
                    </div>
                </div>

                <div class="ekskul-card">
                    <div class="ekskul-img">
                        <img src="https://placehold.co/400x400/e67e22/FFF?text=BASKET" alt="Basket">
                    </div>
                    <div class="ekskul-content">
                        <h4>Bola Basket</h4>
                        <p>Melatih fisik, strategi permainan, dan kerjasama tim dalam olahraga basket.</p>
                    </div>
                </div>

                <div class="ekskul-card">
                    <div class="ekskul-img">
                        <img src="https://placehold.co/400x400/800080/FFF?text=SENI" alt="Seni Tari">
                    </div>
                    <div class="ekskul-content">
                        <h4>Seni Tari & Musik</h4>
                        <p>Mengembangkan bakat seni tradisional maupun modern.</p>
                    </div>
                </div>

                <div class="ekskul-card">
                    <div class="ekskul-img">
                        <img src="https://placehold.co/400x400/333/FFF?text=ENGLISH" alt="English Club">
                    </div>
                    <div class="ekskul-content">
                        <h4>English Club</h4>
                        <p>Meningkatkan kemampuan berbahasa Inggris melalui diskusi dan storytelling.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'layouts/footer.php'; ?>
