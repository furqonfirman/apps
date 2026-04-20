<!DOCTYPE html>
<html lang="en">
<?php
require_once '../session.php';
include('template/head.php');
require('../laporan/nyambung.php');

$qm = "SELECT * FROM rssh_new_app.wa_category ORDER BY id ASC";
$rm = mysqli_query($koneksi, $qm);
$title = 'CATEGORY MESSAGE';
$lottiePath = '/apps/laporan/assets/img/Female.json';
if (isset($_SESSION['LP'])) {
    if ($_SESSION['LP'] === 'L') {
        $lottiePath = '/apps/laporan/assets/img/Male.json';
    } else if ($_SESSION['LP'] === 'P') {
        $lottiePath = '/apps/laporan/assets/img/Female.json';
    }
}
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

    #tableCategory tbody tr:hover td {
        background-color: #23a811 !important;
        color: #ffffff !important;
        transition: 0.2s;
    }

    #tableCategory tbody tr.selected-row td {
        background-color: #23a811 !important;
        color: white !important;
    }

    .row-data-category {
        cursor: pointer;
    }

    .selected-row {
        background-color: #23a811 !important;
        color: white !important;
    }

    .selected-row td,
    .selected-row td strong {
        color: white !important;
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
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title text-info mb-0">Form Add Category WA</h4>
                        </div>
                        <form id="formCategory">
                            <input type="hidden" id="id_category">
                            <div class="row">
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
                            <?php
                            $current_url = 'category_message.php';

                            $q_akses = "SELECT 
                                GROUP_CONCAT(ump.kode_permission) as user_permissions
                            FROM rssh_new_app.user_role upr
                            JOIN rssh_new_app.user_role_permission urp ON urp.master_role_id = upr.master_role_id
                            JOIN rssh_new_app.user_module_sub ums ON ums.id = urp.sub_module_id
                            JOIN rssh_new_app.user_master_permission ump ON ump.id = urp.permission_id
                            WHERE upr.pegawai_id = $pegawaiId AND ums.url LIKE '%$current_url%' and ums.aktif=1";

                            $r_akses = mysqli_query($koneksi, $q_akses);
                            $row_akses = mysqli_fetch_assoc($r_akses);
                            // echo "<pre>";
                            // print_r($row_akses);
                            // echo "</pre>";

                            $permisi = explode(',', $row_akses['user_permissions']);

                            ?>
                            <?php if (in_array('CREATE', $permisi)) : ?>
                                <button type="button" class="btn btn-success" id="btnSimpanCategory">Simpan</button>
                            <?php endif; ?>

                            <?php if (in_array('UPDATE', $permisi)) : ?>
                                <button type="button" class="btn btn-warning" id="btnUpdateCategory">Update</button>
                            <?php endif; ?>

                            <?php if (in_array('DELETE', $permisi)) : ?>
                                <button type="button" class="btn btn-danger" id="btnDeleteCategory">Delete</button>
                            <?php endif; ?>
                            <!-- <button type="button" class="btn btn-success" id="btnSimpanCategory">Simpan</button>
                            <button type="button" class="btn btn-warning" id="btnUpdateCategory">Update</button>
                            <button type="button" class="btn btn-danger" id="btnDeleteCategory">Delete</button> -->
                            <button type="reset" class="btn btn-secondary" id="btnResetCategory">Reset</button>
                        </form>

                        <hr>

                        <table class="table table-bordered" id="tableCategory">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="50">ID</th>
                                    <th>Category Name</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = $rm->fetch_assoc()) :
                                ?>
                                    <tr class="row-data-category"
                                        data-id="<?= $row['id']; ?>"
                                        data-nama="<?= htmlspecialchars($row['category_name'], ENT_QUOTES); ?>"
                                        data-deskripsi="<?= htmlspecialchars($row['description'], ENT_QUOTES); ?>">
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><strong><?= htmlspecialchars($row['category_name']); ?></strong></td>
                                        <td><?= htmlspecialchars($row['description']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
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
    <script src="/apps/humas/template/js/category_message.js"></script>
</body>

</html>