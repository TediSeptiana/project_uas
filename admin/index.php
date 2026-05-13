<?php
include '../koneksi.php';

// Fetch stats
$total_pendaftar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftaran"))['total'];
$total_diterima = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftaran WHERE status_pendaftaran = 'Diterima'"))['total'];
$total_ditolak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftaran WHERE status_pendaftaran = 'Ditolak'"))['total'];
$total_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftaran WHERE status_pendaftaran = 'Menunggu'"))['total'];

// Fetch recent registrations
$recent_query = "SELECT * FROM pendaftaran ORDER BY tanggal_daftar DESC LIMIT 5";
$recent_result = mysqli_query($koneksi, $recent_query);

$page_title = "Dashboard Overview";
$show_search = true;
$search_placeholder = "Cari data siswa...";
include 'layout/header.php';
?>

            <h2 class="page-title">Dashboard Overview</h2>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="card blue">
                    <div class="card-info">
                        <h3><?php echo number_format($total_pendaftar); ?></h3>
                        <p>Total Pendaftar</p>
                    </div>
                    <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                </div>
                <div class="card green">
                    <div class="card-info">
                        <h3><?php echo number_format($total_diterima); ?></h3>
                        <p>Diterima</p>
                    </div>
                    <div class="card-icon"><i class="fas fa-check"></i></div>
                </div>
                <div class="card orange">
                    <div class="card-info">
                        <h3><?php echo number_format($total_ditolak); ?></h3>
                        <p>Ditolak</p>
                    </div>
                    <div class="card-icon"><i class="fas fa-times"></i></div>
                </div>
                <div class="card cyan">
                    <div class="card-info">
                        <h3><?php echo number_format($total_menunggu); ?></h3>
                        <p>Menunggu Review</p>
                    </div>
                    <div class="card-icon"><i class="fas fa-clock"></i></div>
                </div>
            </div>

            <!-- Recent Registrations Table -->
            <div class="table-container">
                <div class="table-header">
                    <h3>Pendaftaran Terbaru</h3>
                    <a href="data_pendaftar.php" class="btn-sm">Lihat Semua</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Asal Sekolah</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($recent_result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($row['nisn']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_sekolah_asal']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                            <td><span class="status-badge <?php echo strtolower($row['status_pendaftaran']); ?>"><?php echo $row['status_pendaftaran']; ?></span></td>
                            <td>
                                <a href="detail_siswa.php?id=<?php echo $row['id']; ?>"><i class="fas fa-eye action-btn"></i></a>
                                <a href="edit_siswa.php?id=<?php echo $row['id']; ?>"><i class="fas fa-edit action-btn"></i></a>
                                <a href="hapus_siswa.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fas fa-trash action-btn delete"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
<?php include 'layout/footer.php'; ?>