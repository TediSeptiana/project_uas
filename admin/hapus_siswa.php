<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM pendaftaran WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: data_pendaftar.php");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: data_pendaftar.php");
}
?>
