<?php
require('../laporan/nyambung.php');
$title = 'SETTING GROUP AKSES';
require_once '../laporan/title.php';
include("cek_akses.php");

$module = "SELECT id, nama_module
    FROM rssh_new_app.user_master_module
    WHERE aktif = 1
    ORDER BY nama_module ASC";
$rsmodule = mysqli_query($koneksi, $module);

$role = "SELECT id, nama_role
    FROM rssh_new_app.user_master_role
    WHERE aktif = 1
    ORDER BY nama_role ASC;";
$rsrole = mysqli_query($koneksi, $role);
?>
<!DOCTYPE html>
<html lang="en">
<?php include(__DIR__ . "/template/head.php"); ?>
<style>
    .tree-root {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #fff;
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 4px;
        color: #333;
    }

    ul.tree-list,
    ul.tree-group {
        list-style: none;
        margin: 0;
        padding: 0;
        position: relative;
    }

    ul.tree-group {
        margin-left: 18px;
        border-left: 1px dotted #888;
    }

    .tree-node.closed>.tree-group {
        display: none;
    }

    .tree-node.open>.tree-group {
        display: block;
    }

    .tree-node {
        margin: 0;
        padding: 0;
        position: relative;
    }

    .tree-node:before {
        content: "";
        display: block;
        width: 12px;
        height: 0;
        border-top: 1px dotted #888;
        position: absolute;
        top: 15px;
        left: 0;
    }

    .tree-node:last-child {
        border-left: 3px solid #fff;
        margin-left: -1px;
    }

    .node-content {
        display: flex;
        align-items: center;
        padding: 2px 0;
        position: relative;
        z-index: 2;
        margin-left: 12px;
    }

    .toggle-icon {
        width: 16px;
        height: 16px;
        line-height: 14px;
        text-align: center;
        cursor: pointer;
        margin-right: 5px;
        background: #fff;
        border: 1px solid #888;
        font-size: 10px;
        color: #555;
        z-index: 3;
    }

    .toggle-icon i {
        display: block;
        background: #fff;
    }

    .node-label {
        cursor: pointer;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        padding: 2px 5px;
        border-radius: 2px;
    }

    .node-label input[type="checkbox"] {
        margin: 0 8px 0 2px;
        width: 14px;
        height: 14px;
        cursor: pointer;
    }

    .menu-title {
        font-size: 13px;
        white-space: nowrap;
    }

    .node-perms {
        margin-bottom: 5px;
        background: #fdfdfd;
        border-radius: 3px;
    }

    .node-label:hover {
        background-color: #e8f4ff;
    }

    .root-node>.node-content {
        margin-left: 0;
    }

    .root-node:before {
        display: none;
    }

    .tree-node {
        margin: 0;
        padding: 0;
        position: relative;
    }

    .tree-node:before {
        content: "";
        display: block;
        width: 20px;
        height: 0;
        border-top: 1px dotted #888;
        position: absolute;
        top: 15px;
        left: 0;
        z-index: 1;
    }
    .node-content {
        display: flex;
        align-items: center;
        padding: 2px 0;
        position: relative;
        z-index: 2;
        background: transparent;
    }

    .toggle-icon {
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin-right: 5px;
        background: #fff;
        border: 1px solid #aaa;
        font-size: 10px;
        color: #333;
        position: relative;
        z-index: 3;
        border-radius: 2px;
    }

    .toggle-icon i {
        background: #fff;
        padding: 1px;
    }

    .root-node:before {
        display: none !important;
    }

    .toggle-icon {
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        background: #fff;
        z-index: 5;
    }

    .node-label {
        cursor: default;
    }
</style>

<body>
    <?php
    include(__DIR__ . "/template/sidebar.php");
    include(__DIR__ . "/template/navbar.php");
    ?>
    <div class="content-wrapper">
        <div id="dynamic-content">
            <div id="alert-wrapper" class="alert text-center mt-3" style="background:#40E0D0; color:#000; font-weight:bold;">
                Silahkan pilih modul dan grub untuk mengatur hak akses
            </div>

            <!-- FILTER MODUL & ROLE -->
            <form id="filterForm" class="mb-3">
                <div class="row align-items-center">

                    <div class="col-md-4 d-flex align-items-center">
                        <label class="mb-0 mr-2 font-weight-bold" style="min-width:70px;">
                            Modul
                        </label>
                        <select name="module_id" id="module_id" class="form-control">
                            <option value="">-- Pilih Modul --</option>
                            <?php while ($m = mysqli_fetch_assoc($rsmodule)) { ?>
                                <option value="<?= $m['id']; ?>">
                                    <?= htmlspecialchars($m['nama_module']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-4 d-flex align-items-center">
                        <label class="mb-0 mr-2 font-weight-bold" style="min-width:70px;">
                            Role
                        </label>
                        <select name="role_id" id="role_id" class="form-control">
                            <option value="">-- Pilih Role --</option>
                            <?php while ($r = mysqli_fetch_assoc($rsrole)) { ?>
                                <option value="<?= $r['id']; ?>">
                                    <?= htmlspecialchars($r['nama_role']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="button" class="btn btn-info btn-block" id="filterGrub">
                            Tampilkan
                        </button>
                    </div>

                </div>
            </form>
            <div id="resultData" class="mt-3"></div>
        </div>
    </div>
    <?php
    include(__DIR__ . "/template/footer.php");
    include("sekerip.php");
    ?>
</body>

</html>