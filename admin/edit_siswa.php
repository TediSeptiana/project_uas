<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: data_pendaftar.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM pendaftaran WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: data_pendaftar.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $status = $_POST['status_pendaftaran'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    
    $update_query = "UPDATE pendaftaran SET 
        nama_lengkap = '$nama', 
        nisn = '$nisn', 
        status_pendaftaran = '$status' 
        WHERE id = $id";
    
    if (mysqli_query($koneksi, $update_query)) {
        header("Location: detail_siswa.php?id=$id&msg=updated");
    } else {
        $error = "Error updating record: " . mysqli_error($koneksi);
    }
}

$page_title = "Edit Siswa";
$extra_css = '
    <style>
        .edit-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            max-width: 600px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
';
include 'layout/header.php';
?>

            <h2 class="page-title">Edit Pendaftaran</h2>

            <div class="edit-container">
                <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
                
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>NISN</label>
                        <input type="text" name="nisn" value="<?php echo htmlspecialchars($data['nisn']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Status Pendaftaran</label>
                        <select name="status_pendaftaran" required>
                            <option value="Menunggu" <?php if($data['status_pendaftaran'] == 'Menunggu') echo 'selected'; ?>>Menunggu</option>
                            <option value="Diterima" <?php if($data['status_pendaftaran'] == 'Diterima') echo 'selected'; ?>>Diterima</option>
                            <option value="Ditolak" <?php if($data['status_pendaftaran'] == 'Ditolak') echo 'selected'; ?>>Ditolak</option>
                            <option value="Cadangan" <?php if($data['status_pendaftaran'] == 'Cadangan') echo 'selected'; ?>>Cadangan</option>
                        </select>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <button type="submit" name="update" class="btn-sm">Update Data</button>
                        <a href="detail_siswa.php?id=<?php echo $id; ?>" class="btn-sm" style="background: #777; text-decoration: none;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
<?php include 'layout/footer.php'; ?>
