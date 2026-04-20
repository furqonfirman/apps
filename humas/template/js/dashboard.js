// Handler untuk Klik Sub-Menu dengan Full Page Load
document.querySelectorAll('.submenu-item').forEach(item => {
        item.addEventListener('click', function(e) {
            // Ambil URL dari atribut data-target
            const targetUrl = this.getAttribute('data-target');

            // Validasi URL
            if (!targetUrl || targetUrl === "#" || targetUrl === "javascript:void(0);") {
                e.preventDefault();
                alert('Halaman belum tersedia.');
                return;
            }

            // PINDAH HALAMAN SECARA NORMAL
            window.location.href = targetUrl;
        });
    });