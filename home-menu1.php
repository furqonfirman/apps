<?php
include("session.php");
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

        #digital-clock {
            font-family: 'Consolas', monospace;
            font-weight: bold;
            font-size: clamp(1.1rem, 4vw, 2rem);
            background: rgba(0, 0, 0, 0.25);
            padding: 0.5rem 1.2rem;
            border-radius: 12px;
            white-space: nowrap;
            letter-spacing: 2px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-profile {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 50px;
            transition: background 0.3s;
        }

        .user-profile:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .user-name {
            font-weight: 700;
            font-size: clamp(0.85rem, 2.5vw, 1.3rem);
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .user-icon-circle {
            width: clamp(35px, 5vw, 45px);
            height: clamp(35px, 5vw, 45px);
            background: white;
            color: #2e7d32;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .logout-dropdown {
            position: absolute;
            top: 110%;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            display: none;
            min-width: 150px;
            z-index: 1000;
            overflow: hidden;
            animation: slideDown 0.3s ease;
        }

        .logout-dropdown.show {
            display: block;
        }

        .btn-logout-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #d32f2f;
            text-decoration: none !important;
            font-weight: bold;
            transition: background 0.2s;
        }

        .btn-logout-item:hover {
            background: #ffebee;
            color: #b71c1c;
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
    </style>
</head>

<body>

    <nav class="navbar navbar-expand navbar-custom mb-4">
        <div class="container-fluid header-container">
            <div id="digital-clock">00:00:00</div>

            <div class="user-profile" id="userToggle">
                <span class="user-name"><?= $_SESSION['USER_NAME']; ?></span>
                <div class="user-icon-circle">
                    <i class="fas fa-user"></i>
                </div>

                <div class="logout-dropdown" id="logoutMenu">
                    <a href="laporan/logout.php" class="btn-logout-item">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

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