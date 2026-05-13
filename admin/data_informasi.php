<?php
include '../koneksi.php';

// Fetch all news
$query = "SELECT * FROM informasi ORDER BY tanggal_posting DESC";
$result = mysqli_query($koneksi, $query);

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM informasi WHERE id = $id");
    header("Location: data_informasi.php");
    exit;
}

$page_title = "Data Informasi";
include 'layout/header.php';
?>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 class="page-title" style="margin-bottom: 0;">Data Informasi</h2>
                <a href="tambah_informasi.php" class="btn-sm" style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah Berita</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_posting'])); ?></td>
                            <td><span class="status-badge <?php echo ($row['status'] == 'Publikasi') ? 'diterima' : 'menunggu'; ?>"><?php echo $row['status']; ?></span></td>
                            <td>
                                <a href="edit_informasi.php?id=<?php echo $row['id']; ?>"><i class="fas fa-edit action-btn" title="Edit"></i></a>
                                <a href="data_informasi.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Hapus berita ini?')"><i class="fas fa-trash action-btn delete" title="Hapus"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
<?php include 'layout/footer.php'; ?>
