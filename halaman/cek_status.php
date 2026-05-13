<?php
include '../koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? mysqli_real_escape_string($koneksi, $_POST['nama']) : '';
    $nisn = isset($_POST['nisn']) ? mysqli_real_escape_string($koneksi, $_POST['nisn']) : '';

    if (empty($nama) || empty($nisn)) {
        echo json_encode(['status' => 'error', 'message' => 'Nama dan NISN harus diisi.']);
        exit;
    }

    $query = "SELECT id, nama_lengkap, nisn, status_pendaftaran FROM pendaftaran WHERE LOWER(nama_lengkap) = LOWER('$nama') AND nisn = '$nisn'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        echo json_encode([
            'status' => 'success',
            'data' => [
                'id' => $data['id'],
                'nama' => $data['nama_lengkap'],
                'nisn' => $data['nisn'],
                'pendaftaran_status' => strtoupper($data['status_pendaftaran'])
            ]
        ]);
    } else {
        echo json_encode(['status' => 'not_found', 'message' => 'Data tidak ditemukan.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
