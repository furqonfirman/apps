<?php
require('../laporan/nyambung.php');
$title = 'MASTER MODUL';
require_once '../laporan/title.php';
include("cek_akses.php");
$qm = "SELECT * FROM rssh_new_app.user_master_module ORDER BY id ASC";
$rm = mysqli_query($koneksi, $qm);
?>
<!DOCTYPE html>
<html lang="en">
<?php include(__DIR__ . "/template/head.php"); ?>
<style>
    .table {
        background: #ffffff;
        color: #222;
        font-size: 14px;
    }

    .table thead th {
        background: #004225 !important;
        color: #ffffff;
        text-align: center;
        vertical-align: middle;
        border-color: #00351c;
    }

    .table tbody td {
        vertical-align: middle;
        color: #222;
    }

    .table tbody tr:nth-child(even) {
        background: #f8f9fa;
    }

    .table tbody tr:hover {
        background: #e6f5ee;
    }

    .table .badge-success {
        background-color: #28a745;
    }

    .table .badge-danger {
        background-color: #dc3545;
    }

    .table td:last-child {
        text-align: center;
    }

    .table .btn-sm {
        padding: 4px 10px;
        font-size: 13px;
    }

    .table tbody tr:hover:not(.table-active) {
        background-color: #00FFBF;
    }

    .table-active {
        background-color: #55DD33 !important;
    }
</style>

<body>
    <?php
    include(__DIR__ . "/template/sidebar.php");
    include(__DIR__ . "/template/navbar.php");
    ?>
    <div class="content-wrapper">
        <div id="dynamic-content">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <strong>FORM ADD MODUL</strong>
                </div>

                <div class="card-body">

                    <!-- FORM MASTER MODUL -->
                    <form id="formModul">
                        <input type="hidden" id="id_modul">

                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" id="nama_module"
                                    class="form-control" placeholder="Nama Modul" required>
                            </div>

                            <div class="col-md-4">
                                <input type="text" id="deskripsi"
                                    class="form-control" placeholder="Deskripsi Modul">
                            </div>

                            <div class="col-md-2 d-flex align-items-center">
                                <label>
                                    <input type="checkbox" id="aktif" checked> Aktif
                                </label>
                            </div>
                        </div>

                        <br>

                        <button type="button" class="btn btn-success" id="btnSimpan">Simpan</button>
                        <button type="button" class="btn btn-warning" id="btnUpdate">Update</button>
                        <button type="button" class="btn btn-danger" id="btnDelete">Delete</button>
                        <button type="reset" class="btn btn-secondary" id="btnReset">Reset</button>
                    </form>


                    <hr>

                    <!-- TABLE DATA -->
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Modul</th>
                                <th>Deskripsi</th>
                                <th width="80">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            while ($row = $rm->fetch_assoc()) : 
                            ?>
                                <tr class="row-data"
                                    data-id="<?= $row['id']; ?>"
                                    data-nama="<?= htmlspecialchars($row['nama_module'], ENT_QUOTES); ?>"
                                    data-deskripsi="<?= htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>"
                                    data-aktif="<?= $row['aktif']; ?>">
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama_module']); ?></td>
                                    <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                    <td>
                                        <?= $row['aktif'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>'; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <?php
    include(__DIR__ . "/template/footer.php");
    include("sekerip.php");
    ?>
</body>

</html>