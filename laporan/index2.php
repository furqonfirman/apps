<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login") {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION['expire_time']) && time() > $_SESSION['expire_time']) {

    session_unset();

    echo "
    <html>
    <head>
        <script src='../css/js/sweetalert2.all.min.js'></script>
        " . file_get_contents("alert.php") . "
    </head>
    <body>
        <script>
            showSwal(
                'warning',
                'Session Expired',
                'Silakan login kembali!',
                'login.php'
            );
        </script>
    </body>
    </html>";

    exit;
}

$required_sessions = ['nama', 'unitId', 'LP'];
foreach ($required_sessions as $sess) {
    if (!isset($_SESSION[$sess]) || empty($_SESSION[$sess])) {
        echo "<script>
            alert('Anda tidak mempunyai hak akses!');
            window.location.href='login.php';
        </script>";
        exit;
    }
}

require('../nyambung.php');
require('../meta.php');


$_SESSION['nama'];
$_SESSION['unitId'];
$_SESSION['LP'];

$lottiePath = '../img/Female.json';
if (isset($_SESSION['LP'])) {
    if ($_SESSION['LP'] === 'L') {
        $lottiePath = '../img/Male.json';
    } else if ($_SESSION['LP'] === 'P') {
        $lottiePath = '../img/Female.json';
    }
}

$tgl_now = date('Y-m-d');
$tgl1 = $tgl2 = $tgl_now;
$tglsingle = $tgl_now;

$penjamin = "all";
$JnsLayanan = "all";
$TmpLayanan = "all";
$isi = "Semua";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LAPORAN</title>
    <link rel="icon" type="image/png" href="../img/logo1.png">
    <?php include("alert.php"); ?>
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
            color: #fff;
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

<body>

    <!-- ===================== -->
    <!--       SIDEBAR         -->
    <!-- ===================== -->
    <!-- <div class="sidebar">

        <div class="sidebar-title">
            <img src="../img/logo1.png" class="sidebar-logo">
            <span> Dashboard Laporan</span>
        </div>

        <div class="user-section">

            <div class="user-container">
                <div id="lottie-user" class="user-lottie"></div>

                <div class="user-info">
                    <div class="user-name">
                        <?= $_SESSION['nama']; ?>
                    </div>

                    <div class="user-unit">
                        <?= $_SESSION['unitId']; ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="sidebar-item">
            <div class="sidebar-link menu-toggle">
                <span>📄 Laporan Rekam Medis</span>
                <span class="arrow-icon">❯</span>
            </div>
            <ul class="submenu">
                <li class="submenu-item select-report" data-target="laporan_diagnosis_pasien.php">
                    ➤ Laporan Diagnosa Pasien
                </li>
            </ul>
        </div>

        <div class="sidebar-item">
            <div class="sidebar-link menu-toggle">
                <span>📄 Laporan 2</span>
                <span class="arrow-icon">❯</span>
            </div>

            <ul class="submenu">
                <li class="submenu-item" data-target="#">➤ Laporan</li>
            </ul>
        </div>
        <div class="sidebar-item">
            <a href="logout.php" class="sidebar-logout">
                Logout
            </a>
        </div>

    </div> -->

    <div class="sidebar">

    <div class="sidebar-title">
        <img src="../img/logo1.png" class="sidebar-logo">
        <span> Dashboard Laporan</span>
    </div>

    <div class="user-section">
        <div class="user-container">
            <div id="lottie-user" class="user-lottie"></div>

            <div class="user-info">
                <div class="user-name">
                    <?= htmlspecialchars($_SESSION['nama']); ?>
                </div>

                <div class="user-unit">
                    <?= htmlspecialchars($_SESSION['unitId']); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU DINAMIS -->
    <?php
    $menus = getUserMenus($pdo, $_SESSION['pegawai_id']);
    ?>

    <?php foreach ($menus as $moduleName => $subMenus): ?>
        <div class="sidebar-item">

            <div class="sidebar-link menu-toggle">
                <span>📄 <?= htmlspecialchars($moduleName); ?></span>
                <span class="arrow-icon">❯</span>
            </div>

            <ul class="submenu">
                <?php foreach ($subMenus as $menu): ?>
                    <li class="submenu-item select-report"
                        data-target="<?= htmlspecialchars($menu['url']); ?>">
                        ➤ <?= htmlspecialchars($menu['nama_sub_module']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        </div>
    <?php endforeach; ?>

    <!-- LOGOUT -->
    <div class="sidebar-item">
        <a href="logout.php" class="sidebar-logout">
            Logout
        </a>
    </div>

</div>


    <div id="info-laporan" class="navbar-laporan">
        BLANK
    </div>

    <!-- ===================== -->
    <!--     KONTEN KANAN      -->
    <!-- ===================== -->
    <div class="content-wrapper">

        <div
            class="alert text-center mt-3"
            style="background:#40E0D0; color:#000; font-weight:bold;">
            Silahkan pilih laporan dan filter...!!!
        </div>

        <form class="form-inline" id="filterForm" method="get">

            <div class="col">

                <!-- FILTER TANGGAL -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <label class="input-group-text">Filter :</label>
                    </div>
                    <select class="custom-select" id="filter_tanggal" name="filter">
                        <option value="harian">Harian</option>
                        <option value="bulanan">Bulanan</option>
                        <option value="rentang">Rentang Waktu</option>
                    </select>
                </div>

                <div class="input-group mb-3" id="form-harian">
                    <div class="input-group-prepend">
                        <label class="input-group-text">Tanggal :</label>
                    </div>
                    <input type="date" class="form-control" id="tanggalsingle" name="tanggalsingle" value="<?= $tglsingle ?>">
                </div>

                <div class="input-group mb-3 d-none" id="form-bulanan">
                    <div class="input-group-prepend">
                        <label class="input-group-text">Bulan :</label>
                    </div>
                    <input type="month" class="form-control" id="bulan" name="bulan" value="<?= date('Y-m') ?>">
                </div>

                <div class="input-group mb-3 d-none" id="form-rentang">
                    <div class="input-group-prepend">
                        <label class="input-group-text">Tanggal :</label>
                    </div>
                    <input type="date" class="form-control" id="tanggal1" name="tanggal1" value="<?= $tgl1 ?>">
                    <label class="mx-2 mt-2">s/d</label>
                    <input type="date" class="form-control" id="tanggal2" name="tanggal2" value="<?= $tgl2 ?>">
                </div>

                <div class="row">
                    <div class="col-sm-4">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <label class="input-group-text">Penjamin :</label>
                            </div>
                            <select class="custom-select" id="penjamin" name="penjamin">
                                <option value="<?= $penjamin ?>"><?= $isi ?></option>
                                <?php
                                $qpenjamin = "SELECT id, nama FROM b_ms_kso u where aktif=1 ORDER BY nama";
                                $rspenjamin = mysqli_query($koneksi, $qpenjamin);

                                while ($row = mysqli_fetch_assoc($rspenjamin)) {
                                    $id = $row['id'];
                                    $selected = ($id == $_REQUEST['penjamin']) ? 'selected' : '';
                                    echo "<option value='$id' $selected>{$row['nama']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <label class="input-group-text">Jenis Layanan :</label>
                            </div>
                            <select class="custom-select" id="JnsLayanan" name="JnsLayanan">
                                <option value="<?= $JnsLayanan ?>"><?= $isi ?></option>
                                <?php
                                $qjenislayanan = "SELECT id, nama FROM b_ms_unit u where aktif=1 and kategori = 2 and level=1 ORDER BY nama";
                                $rsjenislayanan = mysqli_query($koneksi, $qjenislayanan);

                                while ($row = mysqli_fetch_assoc($rsjenislayanan)) {
                                    $id = $row['id'];
                                    $selected = ($id == $_REQUEST['JnsLayanan']) ? 'selected' : '';
                                    echo "<option value='$id' $selected>{$row['nama']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <label class="input-group-text">Tempat Layanan :</label>
                            </div>
                            <select class="custom-select" id="TmpLayanan" name="TmpLayanan">
                                <option value="<?= $TmpLayanan ?>"><?= $isi ?></option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3" id="statusDiv">
                    <div class="input-group-prepend">
                        <label class="input-group-text">Status :</label>
                    </div>
                    <select class="custom-select" id="statusSelect" name="statusSelect">
                        <option value="all"><?= $isi ?></option>
                        <option value="1">PASIEN BARU</option>
                        <option value="0">PASIEN LAMA</option>
                    </select>
                </div>

                <button type="submit" name="show" class="btn btn-info btn-block">Tampilkan</button>

            </div>

        </form>

        <div id="lottie-container" style="width: 300px; height: 300px; margin: 30px auto;"></div>

    </div>

    <!-- ===================== -->
    <!--        MODAL          -->
    <!-- ===================== -->

    <div class="modal fade" id="filterModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Filter Laporan</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <form class="form-inline" id="filterForm" method="get">

                        <div class="col">

                            <!-- FILTER TANGGAL -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <label class="input-group-text">Filter :</label>
                                </div>
                                <select class="custom-select" id="filter_tanggal" name="filter">
                                    <option value="harian">Harian</option>
                                    <option value="bulanan">Bulanan</option>
                                    <option value="rentang">Rentang Waktu</option>
                                </select>
                            </div>

                            <div class="input-group mb-3" id="form-harian">
                                <div class="input-group-prepend">
                                    <label class="input-group-text">Tanggal :</label>
                                </div>
                                <input type="date" class="form-control" id="tanggalsingle" name="tanggalsingle" value="<?= $tglsingle ?>">
                            </div>

                            <div class="input-group mb-3 d-none" id="form-bulanan">
                                <div class="input-group-prepend">
                                    <label class="input-group-text">Bulan :</label>
                                </div>
                                <input type="month" class="form-control" id="bulan" name="bulan" value="<?= date('Y-m') ?>">
                            </div>

                            <div class="input-group mb-3 d-none" id="form-rentang">
                                <div class="input-group-prepend">
                                    <label class="input-group-text">Tanggal :</label>
                                </div>
                                <input type="date" class="form-control" id="tanggal1" name="tanggal1" value="<?= $tgl1 ?>">
                                <label class="mx-2 mt-2">s/d</label>
                                <input type="date" class="form-control" id="tanggal2" name="tanggal2" value="<?= $tgl2 ?>">
                            </div>

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text">Penjamin :</label>
                                        </div>
                                        <select class="custom-select" id="penjamin" name="penjamin">
                                            <option value="<?= $penjamin ?>"><?= $isi ?></option>
                                            <?php
                                            $qpenjamin = "SELECT id, nama FROM b_ms_kso u where aktif=1 ORDER BY nama";
                                            $rspenjamin = mysqli_query($koneksi, $qpenjamin);

                                            while ($row = mysqli_fetch_assoc($rspenjamin)) {
                                                $id = $row['id'];
                                                $selected = ($id == $_REQUEST['penjamin']) ? 'selected' : '';
                                                echo "<option value='$id' $selected>{$row['nama']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text">Jenis Layanan :</label>
                                        </div>
                                        <select class="custom-select" id="JnsLayanan" name="JnsLayanan">
                                            <option value="<?= $JnsLayanan ?>"><?= $isi ?></option>
                                            <?php
                                            $qjenislayanan = "SELECT id, nama FROM b_ms_unit u where aktif=1 and kategori = 2 and level=1 ORDER BY nama";
                                            $rsjenislayanan = mysqli_query($koneksi, $qjenislayanan);

                                            while ($row = mysqli_fetch_assoc($rsjenislayanan)) {
                                                $id = $row['id'];
                                                $selected = ($id == $_REQUEST['JnsLayanan']) ? 'selected' : '';
                                                echo "<option value='$id' $selected>{$row['nama']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text">Tempat Layanan :</label>
                                        </div>
                                        <select class="custom-select" id="TmpLayanan" name="TmpLayanan">
                                            <option value="<?= $TmpLayanan ?>"><?= $isi ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="input-group mb-3" id="statusDiv">
                                <div class="input-group-prepend">
                                    <label class="input-group-text">Status :</label>
                                </div>
                                <select class="custom-select" id="statusSelect" name="statusSelect">
                                    <option value="all"><?= $isi ?></option>
                                    <option value="1">PASIEN BARU</option>
                                    <option value="0">PASIEN LAMA</option>
                                </select>
                            </div>

                            <button type="submit" name="show" class="btn btn-info btn-block">Tampilkan</button>

                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>

    <div class="footer-laporan">
        <span>&copy;</span> <?= date('Y'); ?> <span>S</span>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.10.2/lottie.min.js"></script>

    <script>
        document.getElementById("filter_tanggal").addEventListener("change", function() {
            let val = this.value;

            document.getElementById("form-harian").classList.add("d-none");
            document.getElementById("form-bulanan").classList.add("d-none");
            document.getElementById("form-rentang").classList.add("d-none");

            if (val === "harian") {
                document.getElementById("form-harian").classList.remove("d-none");
            } else if (val === "bulanan") {
                document.getElementById("form-bulanan").classList.remove("d-none");
            } else if (val === "rentang") {
                document.getElementById("form-rentang").classList.remove("d-none");
            }
        });

        document.getElementById("filter_tanggal").dispatchEvent(new Event("change"));
        let selectedReport = "";
        let selectedReportName = "";

        document.querySelectorAll('.submenu-item').forEach(item => {
            item.addEventListener('click', function() {

                selectedReport = this.getAttribute('data-target');

                selectedReportName = this.innerText.replace("➤", "").trim();

                document.querySelectorAll('.submenu-item').forEach(i => {
                    i.style.background = "none";
                    i.style.color = "#ccc";
                });

                this.style.background = "#66FF00";
                this.style.color = "#fff";

                document.getElementById("info-laporan").innerHTML =
                    `<strong>${selectedReportName}</strong> selected`;
            });
        });

        var userLottie = lottie.loadAnimation({
            container: document.getElementById('lottie-user'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: '<?= $lottiePath; ?>'
        });

        var animation = lottie.loadAnimation({
            container: document.getElementById('lottie-container'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: '../img/meditation.json'
        });

        document.querySelectorAll('.menu-toggle').forEach(btn => {
            btn.addEventListener('click', function() {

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
            item.addEventListener('click', function() {

                targetPage = this.getAttribute('data-target');

                let jenis = $("#JnsLayanan").val();
                let selectedTmp = $("#TmpLayanan").val();

                loadTempatLayanan(jenis, selectedTmp);

                $('#filterModal').modal('show');
            });
        });

        document.querySelector('button[name="show"]').addEventListener('click', function(e) {
            e.preventDefault();

            if (selectedReport === "" || selectedReport === "#") {
                showSwal('warning', 'oops', 'Silahkan pilih laporan terlebih dahulu!');
                return;
            }

            let form = document.getElementById('filterForm');

            form.action = selectedReport;
            form.target = "_blank";
            form.submit();
        });

        function loadTempatLayanan(jenis, selectedTmp = "all") {
            if (jenis == 0) {
                $("#TmpLayanan").html('<option value="all">Semua</option>');
                return;
            }

            $("#TmpLayanan").html('<option value="all">Memuat...</option>');

            $.ajax({
                url: "get_tempat_layanan.php",
                type: "GET",
                data: {
                    jenis: jenis
                },
                dataType: "json",
                success: function(res) {
                    let html = '<option value="all">Semua</option>';
                    res.forEach(function(row) {
                        let selected = (row.id == selectedTmp) ? 'selected' : '';
                        html += `<option value="${row.id}" ${selected}>${row.nama}</option>`;
                    });
                    $("#TmpLayanan").html(html);
                },
                error: function() {
                    $("#TmpLayanan").html('<option value="all">Gagal memuat</option>');
                }
            });
        }

        $("#JnsLayanan").change(function() {
            loadTempatLayanan($(this).val());
        });
    </script>

</body>

</html>