<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $status = $_POST['status'];
    
    // Handle File Upload
    $gambar = "https://placehold.co/600x400"; // Default
    if (isset($_FILES['gambar_file']) && $_FILES['gambar_file']['error'] == 0) {
        $target_dir = "../assets/img_informasi/";
        $file_extension = pathinfo($_FILES["gambar_file"]["name"], PATHINFO_EXTENSION);
        $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["gambar_file"]["tmp_name"], $target_file)) {
            $gambar = "../assets/img_informasi/" . $new_filename;
        }
    }

    $query = "INSERT INTO informasi (judul, kategori, isi, gambar, status) 
              VALUES ('$judul', '$kategori', '$isi', '$gambar', '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: data_informasi.php?msg=added");
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

$page_title = "Tambah Berita";
$extra_css = '
    <style>
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            max-width: 800px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }
        .form-group textarea {
            height: 200px;
            resize: vertical;
        }
    </style>
';
include 'layout/header.php';
?>

            <h2 class="page-title">Tambah Berita</h2>

            <div class="form-container">
                <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul Berita</label>
                        <input type="text" name="judul" required placeholder="Contoh: Pembelajaran Tatap Muka Dimulai">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori">
                            <option value="PENDIDIKAN">Pendidikan</option>
                            <option value="PENGUMUMAN">Pengumuman</option>
                            <option value="KEGIATAN">Kegiatan</option>
                            <option value="PRESTASI">Prestasi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Upload Gambar Berita</label>
                        <input type="file" name="gambar_file" accept="image/*">
                        <small style="color: #777;">Format: JPG, PNG, WEBP (Max 2MB)</small>
                    </div>
                    <div class="form-group">
                        <label>Isi Berita</label>
                        <textarea name="isi" required placeholder="Tuliskan detail berita di sini..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="Publikasi">Publikasi</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <button type="submit" name="simpan" class="btn-sm">Simpan Berita</button>
                        <a href="data_informasi.php" class="btn-sm" style="background: #777; text-decoration: none;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
<?php include 'layout/footer.php'; ?>
