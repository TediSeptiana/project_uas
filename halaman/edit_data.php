<?php 
include '../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM pendaftaran WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $kewarganegaraan = mysqli_real_escape_string($koneksi, $_POST['kewarganegaraan']);
    
    $alamat_jalan = mysqli_real_escape_string($koneksi, $_POST['alamat_jalan']);
    $rt_rw = mysqli_real_escape_string($koneksi, $_POST['rt_rw']);
    $kelurahan = mysqli_real_escape_string($koneksi, $_POST['kelurahan']);
    $kecamatan = mysqli_real_escape_string($koneksi, $_POST['kecamatan']);
    $kabupaten = mysqli_real_escape_string($koneksi, $_POST['kabupaten']);
    $provinsi = mysqli_real_escape_string($koneksi, $_POST['provinsi']);
    $kode_pos = mysqli_real_escape_string($koneksi, $_POST['kode_pos']);
    
    $tempat_tinggal = $_POST['tempat_tinggal'];
    $transportasi = mysqli_real_escape_string($koneksi, $_POST['transportasi']);
    
    $nama_ayah = mysqli_real_escape_string($koneksi, $_POST['nama_ayah']);
    $pekerjaan_ayah = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_ayah']);
    $nama_ibu = mysqli_real_escape_string($koneksi, $_POST['nama_ibu']);
    $pekerjaan_ibu = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_ibu']);
    $no_hp_ortu = mysqli_real_escape_string($koneksi, $_POST['no_hp_ortu']);
    
    $nama_sekolah_asal = mysqli_real_escape_string($koneksi, $_POST['nama_sekolah_asal']);
    $npsn_asal = mysqli_real_escape_string($koneksi, $_POST['npsn_asal']);

    $update_query = "UPDATE pendaftaran SET 
        nama_lengkap = '$nama_lengkap',
        nisn = '$nisn',
        nik = '$nik',
        tempat_lahir = '$tempat_lahir',
        tanggal_lahir = '$tanggal_lahir',
        jenis_kelamin = '$jenis_kelamin',
        agama = '$agama',
        kewarganegaraan = '$kewarganegaraan',
        alamat_jalan = '$alamat_jalan',
        rt_rw = '$rt_rw',
        kelurahan = '$kelurahan',
        kecamatan = '$kecamatan',
        kabupaten = '$kabupaten',
        provinsi = '$provinsi',
        kode_pos = '$kode_pos',
        tempat_tinggal = '$tempat_tinggal',
        transportasi = '$transportasi',
        nama_ayah = '$nama_ayah',
        pekerjaan_ayah = '$pekerjaan_ayah',
        nama_ibu = '$nama_ibu',
        pekerjaan_ibu = '$pekerjaan_ibu',
        no_hp_ortu = '$no_hp_ortu',
        nama_sekolah_asal = '$nama_sekolah_asal',
        npsn_asal = '$npsn_asal'
        WHERE id = $id";

    if (mysqli_query($koneksi, $update_query)) {
        header("Location: index.php?msg=updated");
        exit;
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}

$title = "Edit Data Pendaftaran - SMPN 1 Pancalang";
$current_page = 'edit_data';
include 'layouts/header.php'; 
?>

    <!-- Content Section -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title text-center">Edit Data Pendaftaran</h2>
            <div class="icon-divider text-center"><i class="fas fa-user-edit"></i></div>

            <div class="form-container" style="max-width: 900px;">
                <?php if (isset($error)): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">

                    <!-- A. Data Calon Peserta Didik -->
                    <h3 style="margin-bottom: 20px; color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                        A. Data Calon Peserta Didik
                    </h3>

                    <div class="form-row">
                        <div class="form-col full">
                            <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap (Sesuai Akta Kelahiran)</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="nisn">NISN</label>
                                <input type="text" id="nisn" name="nisn" value="<?php echo htmlspecialchars($data['nisn']); ?>" required>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="nik">NIK / No. KK</label>
                                <input type="text" id="nik" name="nik" value="<?php echo htmlspecialchars($data['nik']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" value="<?php echo htmlspecialchars($data['tempat_lahir']); ?>" required>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo $data['tanggal_lahir']; ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <div class="radio-group">
                                    <label class="radio-label"><input type="radio" name="jenis_kelamin"
                                            value="Laki-laki" <?php echo ($data['jenis_kelamin'] == 'Laki-laki') ? 'checked' : ''; ?> required> Laki-laki</label>
                                    <label class="radio-label"><input type="radio" name="jenis_kelamin"
                                            value="Perempuan" <?php echo ($data['jenis_kelamin'] == 'Perempuan') ? 'checked' : ''; ?> required> Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="agama">Agama & Kepercayaan</label>
                                <select id="agama" name="agama"
                                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                    <option value="">Pilih Agama</option>
                                    <?php 
                                    $agamas = ["Islam", "Kristen", "Katolik", "Hindu", "Buddha", "Konghucu", "Lainnya"];
                                    foreach ($agamas as $a):
                                    ?>
                                    <option value="<?php echo $a; ?>" <?php echo ($data['agama'] == $a) ? 'selected' : ''; ?>><?php echo $a; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col full">
                            <div class="form-group">
                                <label for="kewarganegaraan">Kewarganegaraan</label>
                                <input type="text" id="kewarganegaraan" name="kewarganegaraan" value="<?php echo htmlspecialchars($data['kewarganegaraan']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="font-weight: bold; margin-bottom: 10px; display: block;">Alamat Lengkap (Sesuai KK)</label>
                        <div class="form-row">
                            <div class="form-col full">
                                <input type="text" name="alamat_jalan" value="<?php echo htmlspecialchars($data['alamat_jalan']); ?>" placeholder="Nama Jalan / Kampung" style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="rt_rw" value="<?php echo htmlspecialchars($data['rt_rw']); ?>" placeholder="RT / RW" style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="kelurahan" value="<?php echo htmlspecialchars($data['kelurahan']); ?>" placeholder="Kelurahan / Desa" style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="kecamatan" value="<?php echo htmlspecialchars($data['kecamatan']); ?>" placeholder="Kecamatan" style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="kabupaten" value="<?php echo htmlspecialchars($data['kabupaten']); ?>" placeholder="Kabupaten / Kota" style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="provinsi" value="<?php echo htmlspecialchars($data['provinsi']); ?>" placeholder="Provinsi" style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="kode_pos" value="<?php echo htmlspecialchars($data['kode_pos']); ?>" placeholder="Kode Pos">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Tempat Tinggal</label>
                                <div class="radio-group" style="display: flex; flex-direction: column; gap: 5px;">
                                    <?php 
                                    $tmpt = ["Orang Tua" => "Bersama Orang Tua", "Wali" => "Bersama Wali", "Kos" => "Kos", "Asrama" => "Asrama"];
                                    foreach ($tmpt as $val => $lbl):
                                    ?>
                                    <label class="radio-label"><input type="radio" name="tempat_tinggal" value="<?php echo $val; ?>" <?php echo ($data['tempat_tinggal'] == $val) ? 'checked' : ''; ?>> <?php echo $lbl; ?></label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="transportasi">Moda Transportasi</label>
                                <input type="text" id="transportasi" name="transportasi" value="<?php echo htmlspecialchars($data['transportasi']); ?>" placeholder="Misal: Jalan kaki, Angkot, Diantar">
                            </div>
                        </div>
                    </div>

                    <!-- B. Data Orang Tua/Wali -->
                    <h3 style="margin: 30px 0 20px; color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                        B. Data Orang Tua/Wali
                    </h3>

                    <div class="form-row">
                        <div class="form-col full">
                            <h4 style="margin-bottom: 10px; color: #555;">Ayah</h4>
                        </div>
                        <div class="form-col full">
                            <div class="form-group">
                                <label>Nama Ayah Lengkap</label>
                                <input type="text" name="nama_ayah" value="<?php echo htmlspecialchars($data['nama_ayah']); ?>" required>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Pekerjaan Ayah</label>
                                <input type="text" name="pekerjaan_ayah" value="<?php echo htmlspecialchars($data['pekerjaan_ayah']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-row" style="margin-top: 15px;">
                        <div class="form-col full">
                            <h4 style="margin-bottom: 10px; color: #555;">Ibu</h4>
                        </div>
                        <div class="form-col full">
                            <div class="form-group">
                                <label>Nama Ibu Lengkap</label>
                                <input type="text" name="nama_ibu" value="<?php echo htmlspecialchars($data['nama_ibu']); ?>" required>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Pekerjaan Ibu</label>
                                <input type="text" name="pekerjaan_ibu" value="<?php echo htmlspecialchars($data['pekerjaan_ibu']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-row" style="margin-top: 15px;">
                        <div class="form-col full">
                            <div class="form-group">
                                <label>Nomor HP/WA Orang Tua yang Aktif</label>
                                <input type="tel" name="no_hp_ortu" value="<?php echo htmlspecialchars($data['no_hp_ortu']); ?>" placeholder="08..." required>
                            </div>
                        </div>
                    </div>

                    <!-- C. Data Asal Sekolah -->
                    <h3 style="margin: 30px 0 20px; color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                        C. Data Asal Sekolah
                    </h3>

                    <div class="form-row">
                        <div class="form-col full">
                            <div class="form-group">
                                <label for="nama_sekolah_asal">Nama Sekolah Asal (SD/MI)</label>
                                <input type="text" id="nama_sekolah_asal" name="nama_sekolah_asal" value="<?php echo htmlspecialchars($data['nama_sekolah_asal']); ?>" required>
                            </div>
                        </div>
                        <div class="form-col full">
                            <div class="form-group">
                                <label for="npsn_asal">NPSN Sekolah Asal</label>
                                <input type="text" id="npsn_asal" name="npsn_asal" value="<?php echo htmlspecialchars($data['npsn_asal']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-group text-center" style="margin-top: 30px;">
                        <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1em;">Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-secondary" style="padding: 15px 40px; font-size: 1.1em; background: #777; margin-left:10px; text-decoration:none; color:white; border-radius:4px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

<?php include 'layouts/footer.php'; ?>
