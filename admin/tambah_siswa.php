<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah_asal = mysqli_real_escape_string($koneksi, $_POST['nama_sekolah_asal']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp_ortu']);
    $status = $_POST['status_pendaftaran'];

    $query = "INSERT INTO pendaftaran (nama_lengkap, nisn, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, nama_sekolah_asal, no_hp_ortu, status_pendaftaran) 
              VALUES ('$nama', '$nisn', '$nik', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$agama', '$sekolah_asal', '$no_hp', '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: data_pendaftar.php?msg=added");
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

$page_title = "Tambah Siswa";
$extra_css = '
    <style>
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            max-width: 800px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group.full {
            grid-column: span 2;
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

            <h2 class="page-title">Tambah Siswa Baru</h2>

            <div class="form-container">
                <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
                
                <form action="" method="POST">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" required>
                        </div>
                        <div class="form-group">
                            <label>NISN</label>
                            <input type="text" name="nisn" required>
                        </div>
                        <div class="form-group">
                            <label>NIK</label>
                            <input type="text" name="nik" required>
                        </div>
                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" required>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Agama</label>
                            <select name="agama">
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Sekolah Asal</label>
                            <input type="text" name="nama_sekolah_asal" required>
                        </div>
                        <div class="form-group">
                            <label>No. HP Orang Tua</label>
                            <input type="text" name="no_hp_ortu" required>
                        </div>
                        <div class="form-group full">
                            <label>Status Awal</label>
                            <select name="status_pendaftaran">
                                <option value="Menunggu">Menunggu</option>
                                <option value="Diterima">Diterima</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <button type="submit" name="simpan" class="btn-sm">Simpan Data</button>
                        <a href="data_pendaftar.php" class="btn-sm" style="background: #777; text-decoration: none;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
<?php include 'layout/footer.php'; ?>
