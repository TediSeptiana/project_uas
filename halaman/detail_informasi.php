<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: informasi.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM informasi WHERE id = $id AND status = 'Publikasi'";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: informasi.php");
    exit;
}

$news = mysqli_fetch_assoc($result);

$title = htmlspecialchars($news['judul']) . " - SMPN 1 Pancalang";
$current_page = 'informasi';
include 'layouts/header.php';
?>

    <div class="container">
        <article class="news-detail-container">
            <div class="news-detail-header">
                <span><?php echo htmlspecialchars($news['kategori']); ?></span>
                <h1><?php echo htmlspecialchars($news['judul']); ?></h1>
                <div class="news-detail-meta">
                    <i class="far fa-calendar-alt"></i> <?php echo date('d F Y', strtotime($news['tanggal_posting'])); ?> | 
                    <i class="far fa-user"></i> Admin Sekolah
                </div>
            </div>

            <img src="<?php echo $news['gambar']; ?>" alt="<?php echo htmlspecialchars($news['judul']); ?>" class="featured-image">

            <div class="news-detail-content">
                <?php echo nl2br(htmlspecialchars($news['isi'])); ?>
            </div>

            <a href="informasi.php" class="back-btn">&larr; Kembali ke Informasi</a>
        </article>
    </div>

<?php include 'layouts/footer.php'; ?>
