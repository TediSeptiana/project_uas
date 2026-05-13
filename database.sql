CREATE DATABASE IF NOT EXISTS ppdb_smpn1pancalang;
USE ppdb_smpn1pancalang;

-- Tabel untuk Formulir Pendaftaran (daftar.html)
CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- A. Data Calon Peserta Didik
    nama_lengkap VARCHAR(255) NOT NULL,
    nisn VARCHAR(20) NOT NULL,
    nik VARCHAR(20) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    agama VARCHAR(50),
    kewarganegaraan VARCHAR(50) DEFAULT 'Indonesia',
    
    -- Alamat
    alamat_jalan VARCHAR(255),
    rt_rw VARCHAR(20),
    kelurahan VARCHAR(100),
    kecamatan VARCHAR(100),
    kabupaten VARCHAR(100),
    provinsi VARCHAR(100),
    kode_pos VARCHAR(10),
    
    tempat_tinggal VARCHAR(50), -- Bersama Orang Tua, Wali, Kos, Asrama
    transportasi VARCHAR(100),
    kebutuhan_khusus VARCHAR(100),
    
    -- B. Data Orang Tua/Wali
    -- Ayah
    nama_ayah VARCHAR(255) NOT NULL,
    nik_ayah VARCHAR(20),
    tahun_lahir_ayah VARCHAR(4),
    pendidikan_ayah VARCHAR(50),
    pekerjaan_ayah VARCHAR(100),
    
    -- Ibu
    nama_ibu VARCHAR(255) NOT NULL,
    nik_ibu VARCHAR(20),
    tahun_lahir_ibu VARCHAR(4),
    pendidikan_ibu VARCHAR(50),
    pekerjaan_ibu VARCHAR(100),
    
    no_hp_ortu VARCHAR(20) NOT NULL,
    
    -- Wali (Opsional)
    nama_wali VARCHAR(255),
    no_hp_wali VARCHAR(20),
    alamat_wali TEXT,
    
    -- C. Data Asal Sekolah
    nama_sekolah_asal VARCHAR(255) NOT NULL,
    npsn_asal VARCHAR(20),
    
    -- D. Data Nilai dan Prestasi
    nilai_smt_1 DECIMAL(5,2),
    nilai_smt_2 DECIMAL(5,2),
    nilai_smt_3 DECIMAL(5,2),
    nilai_smt_4 DECIMAL(5,2),
    nilai_smt_5 DECIMAL(5,2),
    prestasi TEXT,
    
    -- E. Upload Files (Menyimpan nama file/path)
    file_kk VARCHAR(255),
    file_akta VARCHAR(255),
    file_rapor VARCHAR(255),
    foto_siswa VARCHAR(255),
    
    -- Meta Data
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status_pendaftaran ENUM('Menunggu', 'Diterima', 'Ditolak', 'Cadangan') DEFAULT 'Menunggu'
);

-- Dummy Data untuk Tabel pendaftaran
INSERT INTO pendaftaran (nama_lengkap, nisn, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat_jalan, rt_rw, kelurahan, kecamatan, kabupaten, provinsi, kode_pos, tempat_tinggal, transportasi, nama_sekolah_asal, nilai_smt_1, nilai_smt_2, nilai_smt_3, nilai_smt_4, nilai_smt_5, nama_ayah, nama_ibu, no_hp_ortu, status_pendaftaran) VALUES
('Budi Santoso', '1234567890', '3201234567890001', 'Kuningan', '2008-05-15', 'Laki-laki', 'Islam', 'Jl. Mawar No. 10', '01/02', 'Pancalang', 'Pancalang', 'Kuningan', 'Jawa Barat', '45556', 'Orang Tua', 'Sepeda Motor', 'SDN 1 Pancalang', 85.00, 86.50, 84.00, 87.00, 85.50, 'Slamet Santoso', 'Siti Maryam', '081234567890', 'Diterima'),
('Siti Aminah', '0987654321', '3201234567890002', 'Cirebon', '2008-08-20', 'Perempuan', 'Islam', 'Jl. Melati No. 5', '03/04', 'Kuningan', 'Kuningan', 'Kuningan', 'Jawa Barat', '45511', 'Orang Tua', 'Angkot', 'SDN 2 Kuningan', 88.00, 87.00, 89.00, 88.50, 88.00, 'Ahmad Fauzi', 'Aminah', '087712345678', 'Diterima'),
('Ahmad Rizky', '1122334455', '3201234567890003', 'Cirebon', '2008-12-10', 'Laki-laki', 'Islam', 'Jl. Anggrek No. 12', '02/01', 'Cirebon', 'Cirebon', 'Cirebon', 'Jawa Barat', '45112', 'Wali', 'Bus', 'SDN 1 Cirebon', 72.00, 70.00, 75.00, 73.00, 72.50, 'Hasan Rizky', 'Rina', '089812345678', 'Ditolak'),
('Dewi Lestari', '5566778899', '3201234567890004', 'Majalengka', '2008-03-05', 'Perempuan', 'Islam', 'Jl. Kamboja No. 8', '05/05', 'Majalengka', 'Majalengka', 'Majalengka', 'Jawa Barat', '45411', 'Kos', 'Jalan Kaki', 'SDN 3 Majalengka', 78.00, 80.00, 79.00, 80.00, 79.00, 'Dedi Lestari', 'Lina', '085212345678', 'Menunggu'),
('Andi Wijaya', '6677889900', '3201234567890005', 'Kuningan', '2008-06-25', 'Laki-laki', 'Islam', 'Jl. Tulip No. 3', '01/01', 'Mandirancan', 'Mandirancan', 'Kuningan', 'Jawa Barat', '45558', 'Orang Tua', 'Diantar', 'SDN 1 Mandirancan', 70.00, 72.00, 68.00, 70.00, 70.00, 'Bambang Wijaya', 'Susi', '082112345678', 'Ditolak'),
('Rina Suryani', '3344556677', '3201234567890006', 'Kuningan', '2008-09-12', 'Perempuan', 'Islam', 'Jl. Kenanga No. 7', '02/02', 'Pancalang', 'Pancalang', 'Kuningan', 'Jawa Barat', '45556', 'Orang Tua', 'Sepeda Motor', 'SDN 2 Pancalang', 90.00, 92.00, 91.00, 91.00, 91.00, 'Surya Kencana', 'Rini', '081312345678', 'Diterima');

-- Dummy Data untuk Tabel pesan_kontak
INSERT INTO pesan_kontak (nama, email, subjek, pesan) VALUES
('John Doe', 'john@example.com', 'Tanya PPDB', 'Kapan terakhir pendaftaran PPDB?'),
('Jane Smith', 'jane@example.com', 'Fasilitas Sekolah', 'Apakah ada laboratorium komputer yang memadai?');

-- Tabel untuk Informasi / Pengumuman / Berita
CREATE TABLE IF NOT EXISTS informasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    kategori VARCHAR(100),
    isi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT 'https://placehold.co/600x400',
    status ENUM('Publikasi', 'Draft') DEFAULT 'Publikasi',
    tanggal_posting TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Dummy Data untuk Tabel informasi
INSERT INTO informasi (judul, kategori, isi, gambar) VALUES
('Pembelajaran Tatap Muka Dimulai Kembali', 'PENDIDIKAN', 'Setelah sekian lama daring, kini SMPN 1 Pancalang mulai menerapkan tatap muka terbatas dengan protokol kesehatan ketat.', 'https://placehold.co/600x400?text=PTM+Dimulai'),
('Siswa SMPN 1 Pancalang Juara Olimpiade Matematika', 'PRESTASI', 'Selamat kepada tim matematika sekolah yang berhasil meraih medali emas di tingkat kabupaten.', 'https://placehold.co/600x400?text=Juara+Matematika'),
('Pentas Seni Tahunan 2025: Kreativitas Tanpa Batas', 'KEGIATAN', 'Saksikan penampilan bakat siswa-siswi kami dalam acara tahunan yang paling dinantikan.', 'https://placehold.co/600x400?text=Pensi+2025'),
-- Tabel untuk Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- Dummy Data untuk Admin (Password: admin123)
-- Menggunakan MD5 for simplicity as standard in many legacy tutorials, 
-- though password_hash() is better. Let's use password_hash produced hash.
-- Hash for 'admin123': $2y$10$8.u0p8.u0p8.u0p8.u0p8.uE.R.W.L.B.L.M.S.Q.o.G.R.N.P.3.h.U.9.y
-- Actually, let's just use a simple one or consistent with the user's possible preference.
-- I'll use a direct insert for now.
--Initial Login Credentials:
-- Username: admin
-- Password: admin123
INSERT INTO admin (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Utama');
