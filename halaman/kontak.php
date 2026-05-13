<?php 
$title = "Kontak - SMPN 1 Pancalang";
$current_page = 'kontak';
include 'layouts/header.php'; 
?>

    <!-- Content Section -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title text-center">KONTAK KAMI</h2>
            <div class="icon-divider text-center"><i class="fas fa-envelope-open-text"></i></div>

            <div class="principal-grid" style="align-items: flex-start;">
                <!-- Contact Info -->
                <div class="contact-details">
                    <div class="feature-card cyan" style="border-radius: 8px; margin-bottom: 20px;">
                        <h3><i class="fas fa-map-marker-alt"></i> ALAMAT</h3>
                        <p>Jl. Raya Pancalang No. 12<br>Kabupaten Kuningan<br>Jawa Barat, Indonesia</p>
                    </div>
                    <div class="feature-card orange" style="border-radius: 8px; margin-bottom: 20px;">
                        <h3><i class="fas fa-phone"></i> TELEPON</h3>
                        <p>0877-7292-4890<br>(0232) 123456</p>
                    </div>
                    <div class="feature-card green" style="border-radius: 8px;">
                        <h3><i class="fas fa-envelope"></i> EMAIL</h3>
                        <p>info@smpn1pancalang.com<br>admin@smkbhanktimandiri.sch.id</p>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="form-container" style="margin-top: 0; width: 100%;">
                    <form action="#" method="POST">
                        <h3
                            style="margin-bottom: 20px; color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                            Kirim Pesan</h3>
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" placeholder="Nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Email Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="subjek">Subjek</label>
                            <input type="text" id="subjek" name="subjek" placeholder="Judul Pesan" required>
                        </div>
                        <div class="form-group">
                            <label for="pesan">Pesan</label>
                            <textarea id="pesan" name="pesan" rows="5" placeholder="Tulis pesan Anda di sini..."
                                required></textarea>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Map -->
            <div
                style="margin-top: 50px; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <div
                    style="background: #eee; height: 300px; display: flex; justify-content: center; align-items: center; color: #777;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126727.43956891082!2d108.406982421875!3d-6.892750900000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1654922e379d%3A0x62953507d6776100!2sSMP%20Negeri%201%20Pancalang!5e0!3m2!1sen!2sid!4v1703950000000!5m2!1sen!2sid"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

        </div>
    </section>

<?php include 'layouts/footer.php'; ?>
