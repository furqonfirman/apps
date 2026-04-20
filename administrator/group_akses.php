<?php
require('../laporan/nyambung.php');
$title = 'MASTER GROUP AKSES';
require_once '../laporan/title.php';
include("cek_akses.php");

$query = "SELECT * FROM rssh_new_app.user_master_role ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);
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

    .table tbody tr:hover:not(.table-active) {
        background-color: #00FFBF;
    }

    .table-active {
        background-color: #55DD33 !important;
    }

    .badge-success {
        background-color: #28a745;
    }

    .badge-danger {
        background-color: #dc3545;
    }

    .table td:last-child {
        text-align: center;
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
                <div class="card-header bg-success text-white">
                    <strong>FORM ADD GROUP AKSES (ROLE)</strong>
                </div>

                <div class="card-body">

                    <form id="formRole">
                        <input type="hidden" id="id_role">

                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" id="nama_role"
                                    class="form-control"
                                    placeholder="Nama Role / Group"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <input type="text" id="deskripsi"
                                    class="form-control"
                                    placeholder="Deskripsi Role">
                            </div>

                            <div class="col-md-2 d-flex align-items-center">
                                <label>
                                    <input type="checkbox" id="aktif" checked>
                                    Aktif
                                </label>
                            </div>
                        </div>

                        <br>

                        <button type="button" class="btn btn-success" id="btnSimpanRole">Simpan</button>
                        <button type="button" class="btn btn-warning" id="btnUpdateRole">Update</button>
                        <button type="button" class="btn btn-danger" id="btnDeleteRole">Delete</button>
                        <button type="reset" class="btn btn-secondary" id="btnResetRole">Reset</button>
                    </form>

                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th width="50">ID</th>
                                <th>Nama Role</th>
                                <th>Deskripsi</th>
                                <th width="80">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) :
                            ?>
                                <tr class="row-data-role"
                                    data-id="<?= $row['id']; ?>"
                                    data-nama="<?= htmlspecialchars($row['nama_role'], ENT_QUOTES); ?>"
                                    data-deskripsi="<?= htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>"
                                    data-aktif="<?= $row['aktif']; ?>">

                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama_role']); ?></td>
                                    <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                    <td>
                                        <span class="badge <?= $row['aktif'] ? 'badge-success' : 'badge-danger'; ?>">
                                            <?= $row['aktif'] ? 'Aktif' : 'Nonaktif'; ?>
                                        </span>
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