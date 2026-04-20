document.addEventListener("DOMContentLoaded", function () {
    const currentPath = window.location.pathname.split('/').pop();
    const pageTitleElement = document.getElementById('page-title-text');
    const iconRight = '<i class="fa-solid fa-angle-right"></i>';
    const iconDown = '<i class="fa-solid fa-angle-down"></i>';

    document.querySelectorAll('.submenu-item a').forEach(link => {
        const href = link.getAttribute('href');

        if (href === currentPath && href !== '#' && href !== '') {
            const parentLi = link.parentElement;

            parentLi.style.backgroundColor = "#66FF00";
            link.style.color = "#ffffff";
            link.style.fontWeight = "bold";

            if (pageTitleElement) {
                pageTitleElement.textContent = link.textContent.trim();
            }

            const submenu = parentLi.closest('.submenu');
            if (submenu) {
                submenu.style.maxHeight = submenu.scrollHeight + "px";
                const toggleBtn = submenu.previousElementSibling;
                if (toggleBtn && toggleBtn.querySelector('.arrow-icon')) {
                    toggleBtn.querySelector('.arrow-icon').innerHTML = iconDown;
                }
            }
        }
    });

    document.querySelectorAll('.submenu-item').forEach(li => {
        li.style.cursor = 'pointer';
        li.addEventListener('click', function (e) {
            const link = this.querySelector('a');
            if (link) {
                const url = link.getAttribute('href');
                if (url !== '#' && url !== '') {
                    window.location.href = url;
                } else {
                    alert('Halaman dalam tahap pengembangan');
                }
            }
        });
    });

    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.querySelector('.sidebar');
    const navbar = document.querySelector('.navbar-laporan');
    const content = document.querySelector('.content-wrapper');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();

            if (window.innerWidth > 768) {
                sidebar.classList.toggle('collapsed');
                if (navbar) navbar.classList.toggle('collapsed');
                if (content) content.classList.toggle('collapsed');
            } else {
                sidebar.classList.toggle('active-mobile');
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('active-mobile');
            }
        }
    });

    document.querySelectorAll('.menu-toggle').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const submenu = this.nextElementSibling;
            if (!submenu) return;

            const iconElement = this.querySelector('.arrow-icon');

            if (submenu.style.maxHeight && submenu.style.maxHeight !== "0px") {
                submenu.style.maxHeight = "0";
                if (iconElement) iconElement.innerHTML = iconRight;
            } else {
                submenu.style.maxHeight = submenu.scrollHeight + "px";
                if (iconElement) iconElement.innerHTML = iconDown;
            }
        });
    });
});