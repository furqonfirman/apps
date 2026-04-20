<?php
require('../laporan/nyambung.php');
$title = 'CATEGORY MESSAGE';
require_once '../laporan/title.php';
include("cek_akses.php");
$qm = "SELECT * FROM rssh_new_app.wa_category ORDER BY id ASC";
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
                    <strong>FORM ADD CATEGORY MESSAGE</strong>
                </div>

                <div class="card-body">
                    <form id="formCategory">
                        <input type="hidden" id="id_category"> <div class="row">
                            <div class="col-md-4">
                                <label for="category_name">Nama Kategori</label>
                                <input type="text" id="category_name" class="form-control" placeholder="Nama Kategori" required>
                            </div>

                            <div class="col-md-4">
                                <label for="description">Deskripsi</label>
                                <input type="text" id="description" class="form-control" placeholder="Deskripsi">
                            </div>
                        </div>

                        <br>

                        <button type="button" class="btn btn-success" id="btnSimpanCategory">Simpan</button>
                        <button type="button" class="btn btn-warning" id="btnUpdateCategory">Update</button>
                        <button type="button" class="btn btn-danger" id="btnDeleteCategory">Delete</button>
                        <button type="reset" class="btn btn-secondary" id="btnResetCategory">Reset</button>
                    </form>

                    <hr>

                    <table class="table table-bordered table-striped table-hover" id="tableCategory">
                        <thead class="thead-dark">
                            <tr>
                                <th width="50">ID</th>
                                <th>Category Name</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $rm->fetch_assoc()) : ?>
                                <tr class="row-data-category"
                                    data-id="<?= $row['id']; ?>"
                                    data-nama="<?= htmlspecialchars($row['category_name'], ENT_QUOTES); ?>"
                                    data-deskripsi="<?= htmlspecialchars($row['description'], ENT_QUOTES); ?>">
                                    <td class="text-center"><?= $row['id']; ?></td>
                                    <td><strong><?= htmlspecialchars($row['category_name']); ?></strong></td>
                                    <td><?= htmlspecialchars($row['description']); ?></td>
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