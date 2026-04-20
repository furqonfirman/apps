<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <?php
    require_once 'title.php';
    require 'meta.php';
    include("alert.php");
    ?>
    <style>
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background: #ddd;
            color: #ddd;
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
            padding: 7px 0;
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

        .sidebar-logout {
            display: block;
            padding: 12px 18px;
            background: #8B0000;
            color: #ffffffff;
            font-size: 15px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
        }

        .sidebar-portal {
            display: block;
            padding: 12px 18px;
            background: #55DD33;
            color: #000000ff;
            font-size: 15px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
        }

        .sidebar-admin {
            display: block;
            padding: 12px 18px;
            background: #00FFBF;
            color: #000000ff;
            font-size: 15px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
        }

        .sidebar-logout:hover {
            background: #8B0000;
            color: #fff;
        }
    </style>

</head>