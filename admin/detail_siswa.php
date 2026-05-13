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

$page_title = "Detail Siswa: " . htmlspecialchars($data['nama_lengkap']);
$extra_css = '
    <style>
        .detail-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .detail-section {
            margin-bottom: 30px;
        }
        .detail-section h3 {
            color: var(--primary-blue);
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .detail-item label {
            display: block;
            font-weight: bold;
            color: #777;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        .detail-item p {
            font-size: 1.1em;
            color: #333;
        }
        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
';
include 'layout/header.php';
?>

            <div class="status-header">
                <h2 class="page-title">Detail Pendaftaran: <?php echo htmlspecialchars($data['nama_lengkap']); ?></h2>
                <span class="status-badge <?php echo strtolower($data['status_pendaftaran']); ?>" style="font-size: 1.1em;"><?php echo $data['status_pendaftaran']; ?></span>
            </div>


            <div class="detail-container">
                <div class="detail-section">
                    <h3>A. Data Calon Peserta Didik</h3>
                    <div class="detail-grid">
                        <div class="detail-item"><label>Nama Lengkap</label><p><?php echo htmlspecialchars($data['nama_lengkap']); ?></p></div>
                        <div class="detail-item"><label>NISN</label><p><?php echo htmlspecialchars($data['nisn']); ?></p></div>
                        <div class="detail-item"><label>NIK</label><p><?php echo htmlspecialchars($data['nik']); ?></p></div>
                        <div class="detail-item"><label>Tempat, Tanggal Lahir</label><p><?php echo htmlspecialchars($data['tempat_lahir']); ?>, <?php echo date('d F Y', strtotime($data['tanggal_lahir'])); ?></p></div>
                        <div class="detail-item"><label>Jenis Kelamin</label><p><?php echo $data['jenis_kelamin']; ?></p></div>
                        <div class="detail-item"><label>Agama</label><p><?php echo $data['agama']; ?></p></div>
                        <div class="detail-item"><label>Kewarganegaraan</label><p><?php echo $data['kewarganegaraan']; ?></p></div>
                    </div>
                </div>

                <div class="detail-section">
                    <h3>Alamat & Kontak</h3>
                    <div class="detail-grid">
                        <div class="detail-item"><label>Alamat</label><p><?php echo htmlspecialchars($data['alamat_jalan']); ?>, RT/RW <?php echo $data['rt_rw']; ?>, <?php echo $data['kelurahan']; ?>, <?php echo $data['kecamatan']; ?>, <?php echo $data['kabupaten']; ?>, <?php echo $data['provinsi']; ?> <?php echo $data['kode_pos']; ?></p></div>
                        <div class="detail-item"><label>Tempat Tinggal</label><p><?php echo $data['tempat_tinggal']; ?></p></div>
                        <div class="detail-item"><label>Transportasi</label><p><?php echo $data['transportasi']; ?></p></div>
                        <div class="detail-item"><label>No. HP Orang Tua</label><p><?php echo $data['no_hp_ortu']; ?></p></div>
                    </div>
                </div>

                <div class="detail-section">
                    <h3>B. Data Orang Tua</h3>
                    <div class="detail-grid">
                        <div class="detail-item"><label>Nama Ayah</label><p><?php echo htmlspecialchars($data['nama_ayah']); ?></p></div>
                        <div class="detail-item"><label>Pekerjaan Ayah</label><p><?php echo $data['pekerjaan_ayah']; ?></p></div>
                        <div class="detail-item"><label>Nama Ibu</label><p><?php echo htmlspecialchars($data['nama_ibu']); ?></p></div>
                        <div class="detail-item"><label>Pekerjaan Ibu</label><p><?php echo $data['pekerjaan_ibu']; ?></p></div>
                    </div>
                </div>

                <div class="detail-section">
                    <h3>C. Data Sekolah & Nilai</h3>
                    <div class="detail-grid">
                        <div class="detail-item"><label>Sekolah Asal</label><p><?php echo htmlspecialchars($data['nama_sekolah_asal']); ?></p></div>
                        <div class="detail-item"><label>NPSN Asal</label><p><?php echo $data['npsn_asal']; ?></p></div>
                        <div class="detail-item">
                            <label>Nilai Rapor (Smt 1-5)</label>
                            <p><?php echo $data['nilai_smt_1']; ?> | <?php echo $data['nilai_smt_2']; ?> | <?php echo $data['nilai_smt_3']; ?> | <?php echo $data['nilai_smt_4']; ?> | <?php echo $data['nilai_smt_5']; ?></p>
                        </div>
                        <div class="detail-item">
                            <?php $avg = ($data['nilai_smt_1'] + $data['nilai_smt_2'] + $data['nilai_smt_3'] + $data['nilai_smt_4'] + $data['nilai_smt_5']) / 5; ?>
                            <label>Rata-rata Nilai</label><p><strong><?php echo number_format($avg, 1); ?></strong></p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 30px;">
                    <a href="data_pendaftar.php" class="btn-sm" style="background: #777; text-decoration: none;">Kembali</a>
                    <a href="edit_siswa.php?id=<?php echo $data['id']; ?>" class="btn-sm" style="text-decoration: none;">Edit Data</a>
                </div>
            </div>
        </div>
<?php include 'layout/footer.php'; ?>
