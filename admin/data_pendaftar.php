<?php
include '../koneksi.php';

// Fetch all registrations
$query = "SELECT * FROM pendaftaran ORDER BY tanggal_daftar DESC";
$result = mysqli_query($koneksi, $query);

$page_title = "Data Pendaftar";
$show_search = true;
$search_placeholder = "Cari nama, nisn, atau asal sekolah...";
include 'layout/header.php';
?>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 class="page-title" style="margin-bottom: 0;">Data Pendaftar</h2>
                <div>
                    <button class="btn-sm" style="background-color: var(--card-green); margin-right: 10px;"><i
                            class="fas fa-file-excel"></i> Export Excel</button>
                    <a href="tambah_siswa.php" class="btn-sm" style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah Manual</a>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NISN</th>
                            <th>Asal Sekolah</th>
                            <th>Nilai Rata-rata</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)): 
                            // Calculate average score if needed, or just use one of them
                            $avg_score = ($row['nilai_smt_1'] + $row['nilai_smt_2'] + $row['nilai_smt_3'] + $row['nilai_smt_4'] + $row['nilai_smt_5']) / 5;
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($row['nisn']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_sekolah_asal']); ?></td>
                            <td><?php echo number_format($avg_score, 1); ?></td>
                            <td><span class="status-badge <?php echo strtolower($row['status_pendaftaran']); ?>"><?php echo $row['status_pendaftaran']; ?></span></td>
                            <td>
                                <a href="detail_siswa.php?id=<?php echo $row['id']; ?>"><i class="fas fa-eye action-btn" title="Lihat Detail"></i></a>
                                <a href="edit_siswa.php?id=<?php echo $row['id']; ?>"><i class="fas fa-edit action-btn" title="Edit"></i></a>
                                <a href="hapus_siswa.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fas fa-trash action-btn delete" title="Hapus"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                    <button class="btn-sm" style="background-color: #eee; color: #333;">Previous</button>
                    <button class="btn-sm">1</button>
                    <button class="btn-sm" style="background-color: #eee; color: #333;">Next</button>
                </div>
            </div>

        </div>
<?php include 'layout/footer.php'; ?>