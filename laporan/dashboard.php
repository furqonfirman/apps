<?php
require('nyambung.php');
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
<?php
include(__DIR__ . "/template/head.php");
?>

<body>
    <?php
    include(__DIR__ . "/template/sidebar.php");
    include(__DIR__ . "/template/navbar.php");
    ?>
    <!-- ===================== -->
    <!--     KONTEN KANAN      -->
    <!-- ===================== -->
    <div class="content-wrapper">

        <div
            class="alert text-center mt-3"
            style="background:#40E0D0; color:#000; font-weight:bold;">
            Silahkan pilih laporan dan filter...!!!
        </div>
        <div id="containerFilter" class="card card-body m-3 d-none">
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

</body>
<?php
include(__DIR__ . "/template/footer.php");
include(__DIR__ . "/template/ndisor.php");
?>

</html>