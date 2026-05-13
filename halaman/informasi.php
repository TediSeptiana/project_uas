<?php 
$title = "Informasi - SMPN 1 Pancalang";
$current_page = 'informasi';
include 'layouts/header.php'; 
include '../koneksi.php';

$query = "SELECT * FROM informasi WHERE status = 'Publikasi' ORDER BY tanggal_posting DESC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    // Graceful error handling if table doesn't exist yet
    $error_msg = mysqli_error($koneksi);
    $result = []; // Set as empty array to avoid loop error
}
?>

    <!-- Page Header -->
    <section class="page-header"
        style="background: url('../assets/img/hero_bg.png'); background-size: cover; background-position: center; padding: 60px 0; color: white; text-align: center; position: relative;">
        <!-- Overlay -->
        <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.6);"></div>

        <div class="container" style="position: relative; z-index: 1;">
            <h1 style="font-size: 2.5em; font-weight: bold;">INFORMASI & BERITA</h1>
            <div class="breadcrumb" style="margin-top: 10px; color: #ddd;">
                <a href="index.php" style="color: #fff;">Beranda</a> / <span>Informasi</span>
            </div>
        </div>
    </section>

    <!-- Information Section -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title text-center">Berita Terkini</h2>
            <div class="icon-divider text-center"><i class="fas fa-newspaper"></i></div>

            <div class="news-custom-grid">
                <?php if (isset($error_msg)): ?>
                    <div style="grid-column: 1/-1; background: #fff3cd; color: #856404; padding: 20px; border-radius: 8px; border: 1px solid #ffeeba; text-align: center;">
                        <i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan saat memuat data. <br>
                        <small>Pastikan Anda telah mengimpor <strong>database.sql</strong> terbaru ke database Anda.</small>
                    </div>
                <?php else: ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="n-card">
                    <div class="n-img">
                        <img src="<?php echo $row['gambar']; ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>">
                    </div>
                    <div class="n-content">
                        <span class="n-category"><?php echo htmlspecialchars($row['kategori']); ?></span>
                        <span style="font-size: 0.8em; color: #777; display: block; margin-bottom: 5px;"><?php echo date('d M Y', strtotime($row['tanggal_posting'])); ?></span>
                        <h3><?php echo htmlspecialchars($row['judul']); ?></h3>
                        <p style="font-size: 0.9em; color: #666; margin-top: 10px;"><?php echo substr(htmlspecialchars($row['isi']), 0, 100); ?>...</p>
                        <a href="detail_informasi.php?id=<?php echo $row['id']; ?>" style="color: var(--primary-blue); text-decoration: none; font-weight: bold; font-size: 0.9em; margin-top: 10px; display: inline-block;">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php include 'layouts/footer.php'; ?>
