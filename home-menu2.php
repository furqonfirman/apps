<?php
include("session.php");
$_SESSION['nama'];
$_SESSION['unitId'];
$_SESSION['LP'];
$pegawaiId = $_SESSION['pegawai_id'];
$title = 'HOME';
$lottiePath = '/apps/laporan/assets/img/Female.json';
if (isset($_SESSION['LP'])) {
    if ($_SESSION['LP'] === 'L') {
        $lottiePath = '/apps/laporan/assets/img/Male.json';
    } else if ($_SESSION['LP'] === 'P') {
        $lottiePath = '/apps/laporan/assets/img/Female.json';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME-MENU</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f0f7f0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .navbar-custom {
            background-color: #2e7d32;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 1rem 1.5rem;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: nowrap;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-content {
            padding: 2rem 5%;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
        }

        .module-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 20px;
            padding: 2rem 1rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            text-decoration: none !important;
            color: #333;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .module-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
            border-color: #2e7d32;
        }

        .icon-box-mini {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 12px;
            color: white;
        }

        .bg-setting {
            background: linear-gradient(135deg, #636e72, #2d3436);
        }

        .bg-print {
            background: linear-gradient(135deg, #2d3436, #000000);
        }

        .module-title-mini {
            font-weight: 700;
            color: #2d3436;
            font-size: 0.9rem;
            margin-top: 5px;
            text-transform: uppercase;
        }

        @media (max-width: 1024px) {
            .grid-container {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 768px) {
            .grid-container {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 576px) {
            .header-container {
                gap: 5px;
            }

            .grid-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .user-name {
                display: none;
            }
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #0c1117;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1100;
            transition: all 0.3s ease;
        }

        .sidebar-title {
            padding: 15px;
            font-size: 18px;
            border-bottom: 1px solid #333;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-item {
            border-bottom: 1px solid #1b1f24;
        }

        .sidebar-link {
            padding: 12px 18px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #12171d;
            font-size: 15px;
            color: #fff;
            text-decoration: none;
        }

        .sidebar-link:hover {
            background: #228B22;
        }

        .arrow-icon {
            transition: transform 0.3s;
            font-size: 12px;
        }

        .submenu {
            list-style: none;
            padding-left: 0;
            max-height: 0;
            margin: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
            background: #0d1117;
        }

        .submenu-item {
            padding: 0 !important;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.2s;
        }

        .submenu-item a {
            display: block;
            padding: 10px 15px 10px 45px;
            text-decoration: none !important;
            color: #ffffff !important;
            width: 100%;
        }

        .submenu-item:hover {
            background: #55DD33 !important;
        }

        .submenu-item.active {
            background-color: #66FF00 !important;
        }

        .submenu-item.active a {
            color: #ffffff !important;
            font-weight: bold;
        }

        .content-wrapper {
            margin-left: 200px;
            margin-top: 25px;
            padding: 20px;
            padding-bottom: 80px;
            transition: margin-left 0.3s ease;
        }

        .navbar-laporan {
            position: fixed;
            top: 0;
            left: 260px;
            width: calc(100% - 260px);
            height: 70px;
            background: #004225;
            color: white;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-laporan {
            position: fixed;
            bottom: 0;
            left: 260px;
            width: calc(100% - 260px);
            background: #2E8B57;
            color: #000;
            padding: 15px;
            text-align: center;
            font-size: 13px;
            border-top: 1px solid #222;
            z-index: 999;
            transition: left 0.3s ease, width 0.3s ease;
        }

        .sidebar-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .user-section {
            padding: 15px;
            border-bottom: 1px solid #1b1f24;
            background: #11161d;
        }

        .user-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-lottie {
            width: 50px;
            height: 50px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            color: #fff;
            line-height: 1.2;
            overflow: hidden;
        }

        .user-name {
            font-size: 14px;
            font-weight: bold;
            color: #00FFBF;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .user-unit {
            font-size: 12px;
            color: #ccc;
        }

        .sidebar-logout,
        .sidebar-portal {
            display: block;
            padding: 12px 18px;
            font-size: 15px;
            text-decoration: none !important;
            font-weight: bold;
            text-align: center;
            transition: filter 0.2s;
        }

        .sidebar-logout {
            background: #8B0000;
            color: #fff !important;
        }

        .sidebar-portal {
            background: #00FFBF;
            color: #000 !important;
        }

        .sidebar-portal:hover,
        .sidebar-logout:hover {
            filter: brightness(1.2);
        }

        /* COLLAPSED STATE */
        .sidebar.collapsed {
            width: 60px;
        }

        .sidebar.collapsed .sidebar-title span,
        .sidebar.collapsed .sidebar-link span,
        .sidebar.collapsed .user-info,
        .sidebar.collapsed .arrow-icon,
        .sidebar.collapsed .sidebar-portal,
        .sidebar.collapsed .sidebar-logout,
        .sidebar.collapsed .submenu {
            display: none !important;
        }

        .content-wrapper.collapsed,
        .navbar-laporan.collapsed,
        .footer-laporan.collapsed {
            margin-left: 60px;
            left: 60px;
            width: calc(100% - 60px);
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .sidebar {
                width: 260px;
                left: -260px;
            }

            .sidebar.collapsed {
                left: 0;
                width: 260px;
            }

            .sidebar.collapsed .sidebar-title span,
            .sidebar.collapsed .sidebar-link span,
            .sidebar.collapsed .user-info,
            .sidebar.collapsed .arrow-icon,
            .sidebar.collapsed .sidebar-portal,
            .sidebar.collapsed .sidebar-logout {
                display: flex !important;
            }

            .content-wrapper {
                margin-left: 0 !important;
            }

            .navbar-laporan,
            .footer-laporan {
                left: 0 !important;
                width: 100% !important;
            }

            .content-wrapper.collapsed,
            .navbar-laporan.collapsed,
            .footer-laporan.collapsed {
                margin-left: 0;
                left: 0;
                width: 100%;
            }
        }

        .btn-toggle-custom {
            position: fixed;
            left: 15px;
            top: 20px;
            font-size: 28px;
            background: #004225;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            color: #fff;
            cursor: pointer;
            z-index: 1200;
            width: 45px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-toggle-custom:hover {
            color: #00FFBF;
        }

        /* Penyesuaian teks judul di navbar */
        #page-title-text {
            width: 100%;
            text-align: center;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -260px;
                /* Sembunyi secara default */
            }

            /* Saat sidebar aktif di mobile */
            .sidebar.active-mobile {
                left: 0;
                width: 260px;
            }

            .navbar-laporan {
                left: 0;
                width: 100%;
            }

            /* Geser tombol saat sidebar menutupi layar agar tidak tertindih (Opsional) */
            .sidebar.active-mobile~.navbar-laporan .btn-toggle-custom {
                left: 270px;
                /* Geser ke kanan sedikit jika ingin tombol tetap terlihat di samping sidebar */
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="sidebar-title">
            <img src="/apps/laporan/assets/img/logo1.png" class="sidebar-logo" alt="Logo">
            <span>ADMINISTRATOR</span>
        </div>

        <div class="user-section">

            <div class="user-container">
                <div id="lottie-user" class="user-lottie"></div>

                <div class="user-info">
                    <div class="user-name">
                        <?= $_SESSION['nama']; ?>
                    </div>

                    <div class="user-unit">
                        <?= $_SESSION['user_id']; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="sidebar-content" style="flex: 1; overflow-y: auto;">
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-item">
                <a href="/apps/home-menu.php" class="sidebar-portal">
                    <i class="fa-solid fa-house-chimney mr-2"></i> Portal
                </a>
            </div>

            <div class="sidebar-item">
                <a href="../laporan/logout.php" class="sidebar-logout">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
                </a>
            </div>
        </div>

    </div>
    <div id="navbar-menu-title" class="navbar-laporan">
        <button id="toggleSidebar" class="btn-toggle-custom">☰</button>
    </div>
    <div class="content-wrapper">
        <div class="main-content">
            <div class="row mb-4">
                <div class="col-12 text-center text-sm-left">
                    <h5 class="font-weight-bold text-success text-uppercase" style="letter-spacing: 1px;">
                        <i class="fas fa-th-large mr-2"></i>Modul
                    </h5>
                    <hr style="border-top: 3px solid #2e7d32; width: 50px; margin-left: 0;">
                </div>
            </div>

            <div class="grid-container">
                <?php
                require('laporan/nyambung.php');
                $pegawaiId = $_SESSION['pegawai_id'];

                $qhomemenu = "SELECT DISTINCT
                            ur.pegawai_id,
                            um.nama_module
                        FROM rssh_new_app.user_role ur
                        JOIN rssh_new_app.user_role_access ura 
                            ON ur.master_role_id = ura.master_role_id
                        JOIN rssh_new_app.user_module_sub ums 
                            ON ura.module_sub_id = ums.id
                        JOIN rssh_new_app.user_master_module um 
                            ON ums.master_module_id = um.id
                        WHERE ur.pegawai_id = $pegawaiId 
                        AND ums.aktif = 1 
                        AND um.aktif = 1;";
                $resulthomemenu = mysqli_query($koneksi, $qhomemenu);

                if (mysqli_num_rows($resulthomemenu) > 0) {
                    while ($row = mysqli_fetch_assoc($resulthomemenu)) {

                        $folder_name = strtolower(str_replace(' ', '_', $row['nama_module']));
                        $target_url = $folder_name . "/index.php";

                        $icon_class = !empty($row['icon']) ? $row['icon'] : 'fas fa-cube';
                        $bg_class = !empty($row['warna_bg']) ? $row['warna_bg'] : 'bg-success';
                ?>
                        <a href="<?php echo $target_url; ?>" class="module-card">
                            <div class="icon-box-mini <?php echo $bg_class; ?>">
                                <i class="<?php echo $icon_class; ?>"></i>
                            </div>
                            <p class="module-title-mini">
                                <?php echo strtoupper($row['nama_module']); ?>
                            </p>
                        </a>
                <?php
                    }
                } else {
                    echo "<div class='col-12'><p class='alert alert-info shadow-sm'>Tidak ada akses</p></div>";
                }
                ?>
            </div>
        </div>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.9.6/lottie.min.js"></script>
        <script>
            var animation = lottie.loadAnimation({
                container: document.getElementById('lottie-user'),
                renderer: 'svg',
                loop: true,
                autoplay: true,
                path: '<?= $lottiePath; ?>'
            });
        </script>

        <script>
            function updateClock() {
                const now = new Date();
                const clockElement = document.getElementById('digital-clock');
                if (clockElement) {
                    clockElement.textContent = now.toLocaleTimeString('id-ID', {
                        hour12: false
                    }).replace(/\./g, ':');
                }
            }
            setInterval(updateClock, 1000);
            updateClock();

            const userToggle = document.getElementById('userToggle');
            const logoutMenu = document.getElementById('logoutMenu');

            userToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                logoutMenu.classList.toggle('show');
            });

            window.addEventListener('click', function() {
                if (logoutMenu.classList.contains('show')) {
                    logoutMenu.classList.remove('show');
                }
            });
        </script>

</body>

</html>