let selectedReport = "";
let selectedReportName = "";

document.querySelectorAll('.submenu-item').forEach(item => {
    item.addEventListener('click', function () {

        selectedReport = this.getAttribute('data-target');

        selectedReportName = this.innerText.replace("➤", "").trim();

        document.querySelectorAll('.submenu-item').forEach(i => {
            i.style.background = "none";
            i.style.color = "#ccc";
        });

        this.style.background = "#66FF00";
        this.style.color = "#fff";

        document.getElementById("navbar-menu-title").innerHTML =
            `<strong>${selectedReportName}</strong>`;

        // Simpan URL di hash
        if (selectedReport && selectedReport !== '#') {
            window.location.hash = selectedReport;
        }

    });
});

function loadPage(url) {
    const contentWrapper = document.getElementById('dynamic-content');
    const alertWrapper = document.getElementById('alert-wrapper');

    // Sembunyikan alert JIKA ADA
    if (alertWrapper) {
        alertWrapper.style.display = 'none';
    }

    // Tampilkan loading
    if (contentWrapper) {
        contentWrapper.innerHTML =
            '<p style="text-align:center; padding:30px;">Loading...</p>';
    }

    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error('HTTP Error ' + response.status);
            }
            return response.text();
        })
        .then(html => {
            if (contentWrapper) {
                contentWrapper.innerHTML = html;
            }
        })
        .catch(error => {
            if (contentWrapper) {
                contentWrapper.innerHTML =
                    '<p style="color:red; text-align:center;">Gagal memuat halaman.</p>';
            }
            console.error(error);
        });
}

document.querySelectorAll('.select-report').forEach(item => {
    item.addEventListener('click', function () {
        const targetFile = this.getAttribute('data-target');
        if (!targetFile || targetFile === '#') {
            Swal.fire('Warning', 'menu ini masih dalam pengembangan', 'warning');
            return;
        }

        loadPage(targetFile);

        // Simpan URL di hash
        window.location.hash = targetFile;
    });
});

// === Bagian baru: load halaman dari hash saat refresh ===
window.addEventListener('load', () => {
    if (window.location.hash) {
        const hashUrl = window.location.hash.substring(1); // hapus #
        if (hashUrl && hashUrl !== '#') {
            loadPage(hashUrl);

            // Highlight menu sesuai hash
            const menuItem = document.querySelector(`.submenu-item[data-target="${hashUrl}"]`);
            if (menuItem) {
                menuItem.style.background = "#66FF00";
                menuItem.style.color = "#fff";
                selectedReportName = menuItem.innerText.replace("➤", "").trim();
                document.getElementById("navbar-menu-title").innerHTML =
                    `<strong>${selectedReportName}</strong>`;
            }
        }
    }
});

const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.querySelector('.sidebar');
const content = document.querySelector('.content-wrapper');
const navbar = document.querySelector('.navbar-laporan');
const footer = document.querySelector('.footer-laporan');

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    content.classList.toggle('collapsed');
    navbar.classList.toggle('collapsed');
    footer.classList.toggle('collapsed');
});

document.querySelectorAll('.menu-toggle').forEach(btn => {
    btn.addEventListener('click', function () {

        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.classList.remove('active');
        });

        this.classList.add('active');

        let submenu = this.nextElementSibling;
        let arrow = this.querySelector('.arrow-icon');

        if (submenu.style.maxHeight && submenu.style.maxHeight !== "0px") {
            submenu.style.maxHeight = "0";
            arrow.textContent = "❯";
        } else {
            submenu.style.maxHeight = submenu.scrollHeight + "px";
            arrow.textContent = "∨";
        }
    });
});

// Modal open
let targetPage = "";
document.querySelectorAll('.open-modal').forEach(item => {
    item.addEventListener('click', function () {

        targetPage = this.getAttribute('data-target');

        let jenis = $("#JnsLayanan").val();
        let selectedTmp = $("#TmpLayanan").val();

        loadTempatLayanan(jenis, selectedTmp);

        $('#filterModal').modal('show');
    });
});