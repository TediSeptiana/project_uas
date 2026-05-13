<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: data_informasi.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM informasi WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: data_informasi.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $status = $_POST['status'];
    
    $gambar = $data['gambar']; // Default to current image
    
    // Handle File Upload
    if (isset($_FILES['gambar_file']) && $_FILES['gambar_file']['error'] == 0) {
        $target_dir = "../assets/img_informasi/";
        $file_extension = pathinfo($_FILES["gambar_file"]["name"], PATHINFO_EXTENSION);
        $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["gambar_file"]["tmp_name"], $target_file)) {
            $gambar = "../assets/img_informasi/" . $new_filename;
        }
    }

    $update_query = "UPDATE informasi SET 
        judul = '$judul', 
        kategori = '$kategori', 
        isi = '$isi', 
        gambar = '$gambar', 
        status = '$status' 
        WHERE id = $id";
    
    if (mysqli_query($koneksi, $update_query)) {
        header("Location: data_informasi.php?msg=updated");
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

$page_title = "Edit Berita";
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

            <h2 class="page-title">Edit Berita</h2>

            <div class="form-container">
                <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul Berita</label>
                        <input type="text" name="judul" value="<?php echo htmlspecialchars($data['judul']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori">
                            <option value="PENDIDIKAN" <?php if($data['kategori'] == 'PENDIDIKAN') echo 'selected'; ?>>Pendidikan</option>
                            <option value="PENGUMUMAN" <?php if($data['kategori'] == 'PENGUMUMAN') echo 'selected'; ?>>Pengumuman</option>
                            <option value="KEGIATAN" <?php if($data['kategori'] == 'KEGIATAN') echo 'selected'; ?>>Kegiatan</option>
                            <option value="PRESTASI" <?php if($data['kategori'] == 'PRESTASI') echo 'selected'; ?>>Prestasi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ganti Gambar Berita</label>
                        <div style="margin-bottom: 10px;">
                            <small>Gambar saat ini:</small><br>
                            <img src="<?php echo $data['gambar']; ?>" alt="Current Image" style="max-width: 200px; border-radius: 5px; margin-top: 5px;">
                        </div>
                        <input type="file" name="gambar_file" accept="image/*">
                        <small style="color: #777;">Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>
                    <div class="form-group">
                        <label>Isi Berita</label>
                        <textarea name="isi" required><?php echo htmlspecialchars($data['isi']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="Publikasi" <?php if($data['status'] == 'Publikasi') echo 'selected'; ?>>Publikasi</option>
                            <option value="Draft" <?php if($data['status'] == 'Draft') echo 'selected'; ?>>Draft</option>
                        </select>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <button type="submit" name="update" class="btn-sm">Update Berita</button>
                        <a href="data_informasi.php" class="btn-sm" style="background: #777; text-decoration: none;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
<?php include 'layout/footer.php'; ?>
