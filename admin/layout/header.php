<?php
include 'auth_check.php';
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Dashboard'; ?> - SMPN 1 Pancalang</title>
    <link rel="stylesheet" href="../assets/css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php echo $extra_css ?? ''; ?>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <?php if (isset($show_search) && $show_search): ?>
            <div class="search-box">
                <input type="text" placeholder="<?php echo $search_placeholder ?? 'Cari...'; ?>">
            </div>
            <?php else: ?>
            <span><?php echo $page_title ?? 'Dashboard'; ?></span>
            <?php endif; ?>
            
            <div class="user-profile">
                <span><?php echo $_SESSION['admin_nama'] ?? 'Admin Sekolah'; ?></span>
                <img src="https://placehold.co/100x100?text=AD" alt="Admin Profile">
            </div>
        </div>

        <!-- Content -->
        <div class="content">
