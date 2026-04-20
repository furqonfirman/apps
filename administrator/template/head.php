<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <?php require_once __DIR__ . "/meta.php"; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <?php
    require_once '../laporan/title.php';
    include("alert.php");
    ?>
    <style>
        /* Styling agar mirip kolom chat WA */
        .emojionearea .emojionearea-editor {
            min-height: 100px !important;
            max-height: 200px !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .emojionearea {
            border-radius: 8px !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background: #ddd;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            margin-left: 260px;
            margin-top: 90px;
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
    <!-- <style>
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background: #ddd;
            color: #333;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #0c1117;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 10px;
            border-right: 1px solid #222;
        }

        .sidebar-title {
            padding: 15px;
            font-size: 18px;
            border-bottom: 1px solid #333;
            font-weight: bold;
        }

        .sidebar-item {
            border-bottom: 1px solid #1b1f24;
        }

        .sidebar-link {
            padding: 12px 18px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            background: #12171d;
            font-size: 15px;
        }

        .sidebar-link:hover {
            background: #228B22;
        }

        .arrow-icon {
            transition: 0.3s;
        }

        .submenu {
            list-style: none;
            padding-left: 25px;
            max-height: 0;
            margin: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }

        .submenu-item {
            padding: 0 !important;
            cursor: pointer;
            font-size: 14px;
            color: #ccc;
        }

        .submenu-item:hover {
            background: #55DD33 !important;
            color: #fff !important;
        }

        .content-wrapper {
            margin-left: 260px;
            margin-top: 70px;
            padding: 20px;
            padding-bottom: 60px;
        }

        .card .list-group .list-group-item:hover {
            background-color: #00FFBF !important;
            color: #fff !important;
        }

        .navbar-laporan {
            position: fixed;
            top: 0;
            left: 260px;
            width: calc(100% - 260px);
            height: 90px;
            line-height: 60px;
            padding: 15px;
            background: #004225;
            color: white;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            z-index: 999;
        }

        .sidebar-link.active {
            background: #1e8e36 !important;
            color: #fff !important;
        }

        .footer-laporan {
            position: fixed;
            bottom: 0;
            left: 260px;
            width: calc(100% - 260px);
            background: #2E8B57;
            color: #000000ff;
            padding: 12px 15px;
            text-align: center;
            font-size: 13px;
            border-top: 1px solid #222;
            z-index: 999;
        }

        .sidebar-logo {
            width: 50px;
            height: 50px;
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
            width: 60px;
            height: 60px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            color: #fff;
            line-height: 1.2;
        }

        .user-name {
            font-size: 16px;
            font-weight: bold;
            color: #00FFBF;
        }

        .user-unit {
            font-size: 13px;
            color: #ccc;
        }

        .sidebar-logout,
        .sidebar-portal {
            display: block;
            padding: 12px 18px;
            font-size: 15px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
        }

        .sidebar-logout {
            background: #8B0000;
            color: #ffffffff;
        }

        .sidebar-portal {
            background: #00FFBF;
            color: #000000ff;
        }

        .sidebar-logout:hover {
            color: #fff;
        }

        .sidebar.collapsed {
            width: 60px;
            overflow: hidden;
        }

        .content-wrapper.collapsed {
            margin-left: 60px;
        }

        .navbar-laporan.collapsed {
            left: 60px;
            width: calc(100% - 60px);
        }

        .footer-laporan.collapsed {
            left: 60px;
            width: calc(100% - 60px);
        }

        .sidebar.collapsed .sidebar-title span,
        .sidebar.collapsed .sidebar-link span,
        .sidebar.collapsed .user-info,
        .sidebar.collapsed .sidebar-item a {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
                left: -200px;
                transition: left 0.3s ease;
                z-index: 1000;
            }

            .sidebar.collapsed {
                left: 0;
            }

            .content-wrapper {
                margin-left: 0 !important;
                padding-top: 100px;
            }

            .navbar-laporan,
            .footer-laporan {
                left: 0 !important;
                width: 100% !important;
            }
        }
    </style> -->

</head>