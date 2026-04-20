<?php
require('../laporan/nyambung.php');
$title = 'MASTER PERMISSION';
require_once '../laporan/title.php';
include("cek_akses.php");
$query = "SELECT * FROM rssh_new_app.user_master_permission ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">
<?php include(__DIR__ . "/template/head.php"); ?>
<style>
    /* ============================= */
    /* TABLE MASTER MODUL ONLY       */
    /* ============================= */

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
                    <form id="formPermission">
                        <input type="hidden" id="id_permission">

                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" id="kode_permission"
                                    class="form-control" placeholder="Kode Permission" required>
                            </div>

                            <div class="col-md-4">
                                <input type="text" id="deskripsi"
                                    class="form-control" placeholder="Deskripsi Permission">
                            </div>
                        </div>

                        <br>

                        <button type="button" class="btn btn-success" id="btnSimpanPerm">Simpan</button>
                        <button type="button" class="btn btn-warning" id="btnUpdatePerm">Update</button>
                        <button type="button" class="btn btn-danger" id="btnDeletePerm">Delete</button>
                        <button type="reset" class="btn btn-secondary" id="btnResetPerm">Reset</button>
                    </form>


                    <hr>

                    <!-- TABLE DATA -->
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th width="50">ID</th>
                                <th>Kode Permission</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            while ($row = $result->fetch_assoc()) : 
                            ?>
                                <tr class="row-data-permission"
                                    data-id="<?= $row['id']; ?>"
                                    data-kode_permission="<?= htmlspecialchars($row['kode_permission'], ENT_QUOTES); ?>"
                                    data-deskripsi="<?= htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>">
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['kode_permission']); ?></td>
                                    <td><?= htmlspecialchars($row['deskripsi']); ?></td>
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