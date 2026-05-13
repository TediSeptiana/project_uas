// Dummy Data Siswa
const students = [
    { nama: "Budi Santoso", nisn: "1234567890", status: "DITERIMA" },
    { nama: "Siti Aminah", nisn: "0987654321", status: "DITERIMA" },
    { nama: "Ahmad Rizky", nisn: "1122334455", status: "TIDAK DITERIMA" },
    { nama: "Dewi Lestari", nisn: "5566778899", status: "DITERIMA" },
    { nama: "Andi Wijaya", nisn: "6677889900", status: "TIDAK DITERIMA" }
];

document.addEventListener('DOMContentLoaded', () => {
    const checkForm = document.querySelector('.check-status-form');

    if (checkForm) {
        checkForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const formData = new FormData(checkForm);

            fetch('cek_status.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        const student = data.data;
                        // Redirect to the dedicated detail page
                        window.location.href = `detail_siswa.php?id=${student.id}`;
                    } else if (data.status === "not_found") {
                        alert("Maaf, data Nama dan NISN yang Anda masukkan tidak pelu ditemukan dalam sistem kami. Silakan cek kembali input Anda.");
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Terjadi kesalahan saat mengecek status.");
                });
        });
    }
});
