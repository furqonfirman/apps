<?php
require('../laporan/nyambung.php');

$title = 'MASTER MENU';
require_once '../laporan/title.php';
include("cek_akses.php");

$query = "
  SELECT 
    m.nama_module, 
    s.*
FROM rssh_new_app.user_module_sub s
JOIN rssh_new_app.user_master_module m ON s.master_module_id = m.id
ORDER BY s.master_module_id, s.parent_id, s.urutan ASC;
";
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

    /* STATUS */
    .badge-success {
        background-color: #28a745;
    }

    .badge-danger {
        background-color: #dc3545;
    }

    .table td:last-child {
        text-align: center;
    }

    .table .btn-sm {
        padding: 4px 10px;
        font-size: 13px;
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
                    <strong>FORM ADD MENU / SUB MENU</strong>
                </div>

                <div class="card-body">

                    <!-- FORM MASTER MENU -->
                    <form id="formMenu">
                        <input type="hidden" id="id_menu">

                        <div class="row">

                            <div class="col-md-3">
                                <select id="master_module_id" class="form-control" required>
                                    <option value="">-- Pilih Module --</option>
                                    <?php
                                    $selectmodule = "SELECT id, nama_module FROM rssh_new_app.user_master_module ORDER BY id ASC";
                                    $resultModule1 = mysqli_query($koneksi, $selectmodule);
                                    while ($mod = $resultModule1->fetch_assoc()):
                                    ?>
                                        <option value="<?= $mod['id'] ?>"><?= htmlspecialchars($mod['nama_module']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>


                            <div class="col-md-3">
                                <input type="number" id="parent_id"
                                    class="form-control" placeholder="Parent ID (0 = root)">
                            </div>

                            <div class="col-md-3">
                                <input type="text" id="nama_sub_module"
                                    class="form-control" placeholder="Nama Menu / Sub Menu" required>
                            </div>

                            <div class="col-md-3">
                                <input type="text" id="url"
                                    class="form-control" placeholder="URL (# jika parent)">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <input type="text" id="keterangan"
                                    class="form-control" placeholder="Keterangan">
                            </div>

                            <div class="col-md-2">
                                <input type="text" id="urutan"
                                    class="form-control" placeholder="Urutan">
                            </div>
                            <div class="col-md-2">
                                <input type="text" id="level"
                                    class="form-control" placeholder="Level">
                            </div>
                            <div class="col-md-2 d-flex align-items-center">
                                <label>
                                    <input type="checkbox" id="aktif" checked> Aktif
                                </label>
                            </div>
                        </div>

                        <br>

                        <button type="button" class="btn btn-success" id="btnSimpanMenu">Simpan</button>
                        <button type="button" class="btn btn-warning" id="btnUpdateMenu">Update</button>
                        <button type="button" class="btn btn-danger" id="btnDeleteMenu">Delete</button>
                        <button type="reset" class="btn btn-secondary" id="btnResetMenu">Reset</button>
                    </form>

                    <hr>
                    <?php
                    $menus = [];
                    while ($row = $result->fetch_assoc()) {
                        $parent = $row['parent_id'] ?: 0;
                        $menus[$parent][] = $row;
                    }

                    function renderMenuTable($parent_id, $menus, $level = 0)
                    {
                        if (!isset($menus[$parent_id])) return;

                        foreach ($menus[$parent_id] as $row) {
                            $indent = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $level);
                    ?>
                            <tr class="row-data-menu"
                                data-id="<?= $row['id']; ?>"
                                data-module="<?= $row['master_module_id']; ?>"
                                data-parent="<?= $row['parent_id']; ?>"
                                data-nama="<?= htmlspecialchars($row['nama_sub_module'], ENT_QUOTES); ?>"
                                data-url="<?= htmlspecialchars($row['url'], ENT_QUOTES); ?>"
                                data-keterangan="<?= htmlspecialchars($row['keterangan'], ENT_QUOTES); ?>"
                                data-urutan="<?= $row['urutan']; ?>"
                                data-level="<?= $row['level']; ?>"
                                data-aktif="<?= $row['aktif']; ?>">

                                <td><?= $row['id']; ?></td>
                                <td><?= $row['nama_module']; ?></td>
                                <td><?= $row['parent_id'] ?: '-'; ?></td>
                                <td>
                                    <?= $indent ?>
                                    <?= $level == 0 ? '<strong>' : '↳ ' ?>
                                    <?= htmlspecialchars($row['nama_sub_module']); ?>
                                    <?= $level == 0 ? '</strong>' : '' ?>
                                </td>
                                <td><?= htmlspecialchars($row['url']); ?></td>
                                <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                <td><?= $row['urutan']; ?></td>
                                <td><?= $row['level']; ?></td>
                                <td>
                                    <span class="badge <?= $row['aktif'] ? 'badge-success' : 'badge-danger'; ?>">
                                        <?= $row['aktif'] ? 'Aktif' : 'Nonaktif'; ?>
                                    </span>
                                </td>
                            </tr>
                    <?php
                            renderMenuTable($row['id'], $menus, $level + 1);
                        }
                    }
                    ?>

                    <!-- TABLE DATA -->
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th width="50">ID</th>
                                <th>Module</th>
                                <th>Parent</th>
                                <th>Nama Menu</th>
                                <th>URL</th>
                                <th>Keterangan</th>
                                <th width="70">Urutan</th>
                                <th width="70">Level</th>
                                <th width="80">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php renderMenuTable(0, $menus); ?>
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