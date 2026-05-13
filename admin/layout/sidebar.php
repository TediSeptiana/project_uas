<?php
// Function to check if a menu item is active
function isActive($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page) ? 'active' : '';
}
?>
<div class="sidebar">
    <div class="sidebar-header">
        <img src="../assets/img/logo.png" alt="Logo">
        <h2>SMPN 1<br>PANCALANG</h2>
    </div>
    <div class="sidebar-menu">
        <ul>
            <li><a href="index.php" class="<?php echo isActive('index.php'); ?>"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="data_pendaftar.php" class="<?php echo isActive('data_pendaftar.php') || isActive('tambah_siswa.php') || isActive('edit_siswa.php') || isActive('detail_siswa.php') ? 'active' : ''; ?>"><i class="fas fa-users"></i> Data Pendaftar</a></li>
            <li><a href="data_informasi.php" class="<?php echo isActive('data_informasi.php') || isActive('tambah_informasi.php') || isActive('edit_informasi.php') ? 'active' : ''; ?>"><i class="fas fa-newspaper"></i> Informasi</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
        </ul>
    </div>
    <div class="sidebar-footer">
        <a href="logout.php"
            style="color: rgba(255,255,255,0.7); text-decoration: none; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>
