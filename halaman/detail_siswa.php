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

$title = "Detail Pendaftaran - " . htmlspecialchars($data['nama_lengkap']);
$current_page = 'detail_siswa';
include 'layouts/header.php'; 
?>

    <style>
        .detail-page-container {
            padding: 60px 0;
            background-color: #f9f9f9;
        }
        .status-header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .status-badge {
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1em;
            text-transform: uppercase;
        }
        .status-badge.diterima { background: #d4edda; color: #155724; }
        .status-badge.ditolak { background: #f8d7da; color: #721c24; }
        .status-badge.menunggu { background: #fff3cd; color: #856404; }
        
        .info-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .info-section {
            margin-bottom: 40px;
        }
        .info-section:last-child { margin-bottom: 0; }
        .info-section h3 {
            color: var(--primary-blue);
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
        .info-item label {
            display: block;
            color: #777;
            font-size: 0.9em;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .info-item p {
            color: #333;
            font-size: 1.1em;
            font-weight: 600;
        }
        .actions-bar {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
        }
        @media (max-width: 768px) {
            .info-grid { grid-template-columns: 1fr; }
            .status-header { flex-direction: column; text-align: center; gap: 20px; }
        }
    </style>

    <div class="detail-page-container">
        <div class="container" style="max-width: 1000px;">
            <div class="status-header">
                <div>
                    <h2 style="margin: 0; color: #333;">Data Pendaftaran Siswa</h2>
                    <p style="color: #666; margin-top: 5px;">ID Pendaftaran: #PPDB-<?php echo str_pad($data['id'], 4, '0', STR_PAD_LEFT); ?></p>
                </div>
                <div class="status-badge <?php echo strtolower($data['status_pendaftaran']); ?>">
                    <?php echo $data['status_pendaftaran']; ?>
                </div>
            </div>

            <div class="info-card">
                <div class="info-section">
                    <h3><i class="fas fa-user"></i> Data Calon Peserta Didik</h3>
                    <div class="info-grid">
                        <div class="info-item"><label>Nama Lengkap</label><p><?php echo htmlspecialchars($data['nama_lengkap']); ?></p></div>
                        <div class="info-item"><label>NISN</label><p><?php echo htmlspecialchars($data['nisn']); ?></p></div>
                        <div class="info-item"><label>NIK</label><p><?php echo htmlspecialchars($data['nik']); ?></p></div>
                        <div class="info-item"><label>Tempat, Tanggal Lahir</label><p><?php echo htmlspecialchars($data['tempat_lahir']); ?>, <?php echo date('d F Y', strtotime($data['tanggal_lahir'])); ?></p></div>
                        <div class="info-item"><label>Jenis Kelamin</label><p><?php echo $data['jenis_kelamin']; ?></p></div>
                        <div class="info-item"><label>Agama</label><p><?php echo $data['agama']; ?></p></div>
                        <div class="info-item"><label>Kewarganegaraan</label><p><?php echo $data['kewarganegaraan']; ?></p></div>
                    </div>
                </div>

                <div class="info-section">
                    <h3><i class="fas fa-map-marker-alt"></i> Alamat & Tempat Tinggal</h3>
                    <div class="info-grid">
                        <div class="info-item" style="grid-column: span 2;">
                            <label>Alamat Lengkap</label>
                            <p><?php echo htmlspecialchars($data['alamat_jalan']); ?>, RT/RW <?php echo $data['rt_rw']; ?>, <?php echo $data['kelurahan']; ?>, <?php echo $data['kecamatan']; ?>, <?php echo $data['kabupaten']; ?>, <?php echo $data['provinsi']; ?> <?php echo $data['kode_pos']; ?></p>
                        </div>
                        <div class="info-item"><label>Tempat Tinggal</label><p><?php echo $data['tempat_tinggal']; ?></p></div>
                        <div class="info-item"><label>Transportasi</label><p><?php echo $data['transportasi']; ?></p></div>
                    </div>
                </div>

                <div class="info-section">
                    <h3><i class="fas fa-users"></i> Data Orang Tua</h3>
                    <div class="info-grid">
                        <div class="info-item"><label>Nama Ayah</label><p><?php echo htmlspecialchars($data['nama_ayah']); ?></p></div>
                        <div class="info-item"><label>Pekerjaan Ayah</label><p><?php echo $data['pekerjaan_ayah']; ?></p></div>
                        <div class="info-item"><label>Nama Ibu</label><p><?php echo htmlspecialchars($data['nama_ibu']); ?></p></div>
                        <div class="info-item"><label>Pekerjaan Ibu</label><p><?php echo $data['pekerjaan_ibu']; ?></p></div>
                        <div class="info-item"><label>No. HP Orang Tua</label><p><?php echo $data['no_hp_ortu']; ?></p></div>
                    </div>
                </div>

                <div class="info-section">
                    <h3><i class="fas fa-school"></i> Data Asal Sekolah</h3>
                    <div class="info-grid">
                        <div class="info-item"><label>Nama Sekolah Asal</label><p><?php echo htmlspecialchars($data['nama_sekolah_asal']); ?></p></div>
                        <div class="info-item"><label>NPSN Asal</label><p><?php echo $data['npsn_asal']; ?></p></div>
                    </div>
                </div>

                <div class="actions-bar">
                    <a href="index.php" class="btn btn-secondary" style="background: #777; text-decoration: none; color: white; padding: 12px 30px; border-radius: 4px;">Kembali ke Beranda</a>
                    <a href="edit_data.php?id=<?php echo $data['id']; ?>" class="btn btn-primary" style="text-decoration: none; color: white; padding: 12px 30px; border-radius: 4px;">Edit Data Pendaftaran</a>
                </div>
            </div>
        </div>
    </div>

<?php include 'layouts/footer.php'; ?>
