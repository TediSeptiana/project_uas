<?php 
$title = "Pendaftaran - SMPN 1 Pancalang";
$current_page = 'daftar';
include 'layouts/header.php'; 
?>

    <!-- Content Section -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title text-center">Formulir Pendaftaran Siswa Baru</h2>
            <div class="icon-divider text-center"><i class="fas fa-user-edit"></i></div>

            <div class="form-container" style="max-width: 900px;">
                <form action="#" method="POST" enctype="multipart/form-data">

                    <!-- A. Data Calon Peserta Didik -->
                    <h3
                        style="margin-bottom: 20px; color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                        A. Data Calon Peserta Didik
                    </h3>

                    <div class="form-row">
                        <div class="form-col full">
                            <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap (Sesuai Akta Kelahiran)</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="nisn">NISN</label>
                                <input type="text" id="nisn" name="nisn" required>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="nik">NIK / No. KK</label>
                                <input type="text" id="nik" name="nik" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" required>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <div class="radio-group">
                                    <label class="radio-label"><input type="radio" name="jenis_kelamin"
                                            value="Laki-laki" required> Laki-laki</label>
                                    <label class="radio-label"><input type="radio" name="jenis_kelamin"
                                            value="Perempuan" required> Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="agama">Agama & Kepercayaan</label>
                                <select id="agama" name="agama"
                                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col full">
                            <div class="form-group">
                                <label for="kewarganegaraan">Kewarganegaraan</label>
                                <input type="text" id="kewarganegaraan" name="kewarganegaraan" value="Indonesia"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="font-weight: bold; margin-bottom: 10px; display: block;">Alamat Lengkap (Sesuai
                            KK)</label>
                        <div class="form-row">
                            <div class="form-col full">
                                <input type="text" name="alamat_jalan" placeholder="Nama Jalan / Kampung"
                                    style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="rt_rw" placeholder="RT / RW" style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="kelurahan" placeholder="Kelurahan / Desa"
                                    style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="kecamatan" placeholder="Kecamatan"
                                    style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="kabupaten" placeholder="Kabupaten / Kota"
                                    style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="provinsi" placeholder="Provinsi" style="margin-bottom: 10px;">
                            </div>
                            <div class="form-col half">
                                <input type="text" name="kode_pos" placeholder="Kode Pos">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Tempat Tinggal</label>
                                <div class="radio-group" style="display: flex; flex-direction: column; gap: 5px;">
                                    <label class="radio-label"><input type="radio" name="tempat_tinggal"
                                            value="Orang Tua"> Bersama Orang Tua</label>
                                    <label class="radio-label"><input type="radio" name="tempat_tinggal" value="Wali">
                                        Bersama Wali</label>
                                    <label class="radio-label"><input type="radio" name="tempat_tinggal" value="Kos">
                                        Kos</label>
                                    <label class="radio-label"><input type="radio" name="tempat_tinggal" value="Asrama">
                                        Asrama</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label for="transportasi">Moda Transportasi</label>
                                <input type="text" id="transportasi" name="transportasi"
                                    placeholder="Misal: Jalan kaki, Angkot, Diantar">
                            </div>
                            <div class="form-group">
                                <label for="kebutuhan_khusus">Berkebutuhan Khusus (Jika ada)</label>
                                <input type="text" id="kebutuhan_khusus" name="kebutuhan_khusus"
                                    placeholder="Tulis '-' jika tidak ada">
                            </div>
                        </div>
                    </div>

                    <!-- B. Data Orang Tua/Wali -->
                    <h3
                        style="margin: 30px 0 20px; color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                        B. Data Orang Tua/Wali
                    </h3>

                    <div class="form-row">
                        <div class="form-col full">
                            <h4 style="margin-bottom: 10px; color: #555;">Ayah</h4>
                        </div>
                        <div class="form-col full">
                            <div class="form-group">
                                <label>Nama Ayah Lengkap</label>
                                <input type="text" name="nama_ayah" required>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>NIK Ayah</label>
                                <input type="text" name="nik_ayah">
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Tahun Lahir</label>
                                <input type="text" name="tahun_lahir_ayah">
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Pendidikan Terakhir</label>
                                <input type="text" name="pendidikan_ayah">
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan_ayah">
                            </div>
                        </div>
                    </div>

                    <div class="form-row" style="margin-top: 15px;">
                        <div class="form-col full">
                            <h4 style="margin-bottom: 10px; color: #555;">Ibu</h4>
                        </div>
                        <div class="form-col full">
                            <div class="form-group">
                                <label>Nama Ibu Lengkap</label>
                                <input type="text" name="nama_ibu" required>
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>NIK Ibu</label>
                                <input type="text" name="nik_ibu">
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Tahun Lahir</label>
                                <input type="text" name="tahun_lahir_ibu">
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Pendidikan Terakhir</label>
                                <input type="text" name="pendidikan_ibu">
                            </div>
                        </div>
                        <div class="form-col half">
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan_ibu">
                            </div>
                        </div>
                    </div>

                    <div class="form-row" style="margin-top: 15px;">
                        <div class="form-col full">
                            <div class="form-group">
                                <label>Nomor HP/WA Orang Tua yang Aktif</label>
                                <input type="tel" name="no_hp_ortu" placeholder="08..." required>
                            </div>
                        </div>
                    </div>

                    <!-- C. Data Asal Sekolah -->
                    <h3
                        style="margin: 30px 0 20px; color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                        C. Data Asal Sekolah
                    </h3>

                    <div class="form-row">
                        <div class="form-col full">
                            <div class="form-group">
                                <label for="nama_sekolah_asal">Nama Sekolah Asal (SD/MI)</label>
                                <input type="text" id="nama_sekolah_asal" name="nama_sekolah_asal" required>
                            </div>
                        </div>
                        <div class="form-col full">
                            <div class="form-group">
                                <label for="npsn_asal">NPSN Sekolah Asal</label>
                                <input type="text" id="npsn_asal" name="npsn_asal">
                            </div>
                        </div>
                    </div>

                    <div class="form-group text-center" style="margin-top: 30px;">
                        <button type="submit" class="btn btn-primary"
                            style="padding: 15px 40px; font-size: 1.1em;">Kirim Formulir Pendaftaran</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

<?php include 'layouts/footer.php'; ?>
