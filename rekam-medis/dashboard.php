<!DOCTYPE html>
<html lang="en">
<?php
require_once '../session.php';
include('template/head.php');
require('../laporan/nyambung.php');

$title = 'HOME';
$lottiePath = '/apps/laporan/assets/img/Female.json';
if (isset($_SESSION['LP'])) {
    if ($_SESSION['LP'] === 'L') {
        $lottiePath = '/apps/laporan/assets/img/Male.json';
    } else if ($_SESSION['LP'] === 'P') {
        $lottiePath = '/apps/laporan/assets/img/Female.json';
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
<style>
    .main-panel {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .content-wrapper {
        flex-grow: 1;
    }

    #containerFilter {
        transition: all 0.3s ease-in-out;
    }
</style>

<body>
    <div class="container-scroller">
        <!-- ===========
                    SIDEBAR
                =========== -->
        <?php
        include('template/sidebar.php');
        ?>
        <!-- ===========
                    END SIDEBAR
                =========== -->
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- ===========
                    NAVBAR
                =========== -->
            <?php
            include('template/navbar.php');
            ?>
            <!-- ===========
                    END NAVBAR
                =========== -->
            <div class="main-panel">
                <!-- ===========
                    KONTEN
                =========== -->
                <div class="content-wrapper">
                    <div class="alert text-center mt-0" style="background:#40E0D0; color:#000; font-weight:bold;">
                        Silahkan pilih laporan dan filter...!!!
                    </div>

                    <div class="row">
                        <div id="containerFilter" class="col-12 grid-margin stretch-card d-none">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4 id="displayNamaLaporan" class="card-title text-info mb-0">Filter Laporan</h4>
                                    </div>
                                    <form class="forms-sample" id="filterForm" method="get">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group mb-2">
                                                    <label for="filter_tanggal">Rentang Waktu</label>
                                                    <select class="form-control text-white" id="filter_tanggal" name="filter" style="background-color: #2a3038; border: 1px solid #2c2e33;">
                                                        <option value="harian">Harian</option>
                                                        <option value="bulanan">Bulanan</option>
                                                        <option value="rentang">Rentang Waktu</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-12" id="form-harian">
                                                <div class="form-group mb-2">
                                                    <label>Pilih Tanggal</label>
                                                    <input type="date" class="form-control text-white" id="tanggalsingle" name="tanggalsingle" value="<?= $tglsingle ?>" style="background-color: #2a3038; border: 1px solid #2c2e33;">
                                                </div>
                                            </div>

                                            <div class="col-md-12 d-none" id="form-bulanan">
                                                <div class="form-group mb-2">
                                                    <label>Pilih Bulan</label>
                                                    <input type="month" class="form-control text-white" id="bulan" name="bulan" value="<?= date('Y-m') ?>" style="background-color: #2a3038; border: 1px solid #2c2e33;">
                                                </div>
                                            </div>

                                            <div class="col-md-12 d-none" id="form-rentang">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-group mb-2">
                                                            <label>Mulai</label>
                                                            <input type="date" class="form-control text-white" id="tanggal1" name="tanggal1" value="<?= $tgl1 ?>" style="background-color: #2a3038; border: 1px solid #2c2e33;">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group mb-2">
                                                            <label>Sampai</label>
                                                            <input type="date" class="form-control text-white" id="tanggal2" name="tanggal2" value="<?= $tgl2 ?>" style="background-color: #2a3038; border: 1px solid #2c2e33;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group mb-2">
                                                    <label for="penjamin">Penjamin</label>
                                                    <select class="form-control text-white" id="penjamin" name="penjamin" style="background-color: #2a3038; border: 1px solid #2c2e33;">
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

                                            <div class="col-md-4">
                                                <div class="form-group mb-2">
                                                    <label for="JnsLayanan">Jenis Layanan</label>
                                                    <select class="form-control text-white" id="JnsLayanan" name="JnsLayanan" style="background-color: #2a3038; border: 1px solid #2c2e33;">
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

                                            <div class="col-md-4">
                                                <div class="form-group mb-2">
                                                    <label for="TmpLayanan">Tempat Layanan</label>
                                                    <select class="form-control text-white" id="TmpLayanan" name="TmpLayanan" style="background-color: #2a3038; border: 1px solid #2c2e33;">
                                                        <option value="<?= $TmpLayanan ?>"><?= $isi ?></option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group mb-2">
                                                    <label for="statusSelect">Status Pasien</label>
                                                    <select class="form-control text-white" id="statusSelect" name="statusSelect" style="background-color: #2a3038; border: 1px solid #2c2e33;">
                                                        <option value="all"><?= $isi ?></option>
                                                        <option value="1">PASIEN BARU</option>
                                                        <option value="0">PASIEN LAMA</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="submit" name="show" class="btn btn-primary btn-icon-text btn-block">
                                            <i class="mdi mdi-printer btn-icon-prepend"></i> Tampilkan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ===========
                   END KONTEN
                =========== -->
                <!-- ===========
                    FOOTER
                =========== -->
                <?php
                include('template/footer.php');
                ?>
                <!-- END FOOTER -->
            </div>
        </div>
    </div>
    <?php
    include('template/sekerip.php');
    ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.10.2/lottie.min.js"></script>

    <script>
        document.getElementById("filter_tanggal").addEventListener("change", function() {
            let val = this.value;
            document.getElementById("form-harian").classList.add("d-none");
            document.getElementById("form-bulanan").classList.add("d-none");
            document.getElementById("form-rentang").classList.add("d-none");

            if (val === "harian") document.getElementById("form-harian").classList.remove("d-none");
            else if (val === "bulanan") document.getElementById("form-bulanan").classList.remove("d-none");
            else if (val === "rentang") document.getElementById("form-rentang").classList.remove("d-none");
        });

        // Jalankan trigger change sekali saat load
        document.getElementById("filter_tanggal").dispatchEvent(new Event("change"));
        let selectedReport = "";
        let selectedReportName = "";

        // Logika ketika menu laporan diklik
        document.querySelectorAll('.submenu-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();

                // Ambil URL laporan dari data-target
                selectedReport = this.getAttribute('data-target');

                if (selectedReport === "#" || !selectedReport) {
                    // Gunakan SweetAlert jika ada
                    if (typeof showSwal === 'function') {
                        showSwal('info', 'Mohon Maaf', 'Menu ini masih dalam pengembangan..!!!');
                    } else {
                        alert('Menu ini masih dalam pengembangan..!!!');
                    }
                    return;
                }

                selectedReportName = this.innerText.trim();
                document.getElementById('displayNamaLaporan').innerHTML =
                    `Filter Laporan: <span class="text-info text-uppercase">${selectedReportName}</span>`;

                // Munculkan container filter yang tadinya d-none
                let containerFilter = document.getElementById("containerFilter");
                if (containerFilter) {
                    $(containerFilter).hide().removeClass("d-none").fadeIn(400);
                    containerFilter.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }

                const infoAlert = document.querySelector('.alert.text-center');
                document.querySelectorAll('.submenu-item').forEach(i => i.classList.remove('text-primary'));
                this.classList.add('text-primary');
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
            path: '/apps/laporan/assets/img/meditation.json'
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
                showSwal('warning', 'Peringatan', 'Silahkan pilih jenis laporan di sidebar terlebih dahulu!');
                return;
            }

            let filterTipe = document.getElementById("filter_tanggal").value;
            let isValid = true;
            let pesanError = "";

            if (filterTipe === "harian") {
                let tgl = document.getElementById("tanggalsingle").value;
                if (!tgl) {
                    isValid = false;
                    pesanError = "Silahkan pilih tanggal terlebih dahulu!";
                }
            } else if (filterTipe === "bulanan") {
                let bln = document.getElementById("bulan").value;
                if (!bln) {
                    isValid = false;
                    pesanError = "Silahkan pilih bulan terlebih dahulu!";
                }
            } else if (filterTipe === "rentang") {
                let tgl1 = document.getElementById("tanggal1").value;
                let tgl2 = document.getElementById("tanggal2").value;
                if (!tgl1 || !tgl2) {
                    isValid = false;
                    pesanError = "Rentang waktu (Mulai & Sampai) harus diisi!";
                }
            }

            if (!isValid) {
                showSwal('warning', 'oops', 'lengkapi dulu filternya!');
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