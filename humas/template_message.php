<!DOCTYPE html>
<html lang="en">
<?php
require_once '../session.php';
include('template/head.php');
require('../laporan/nyambung.php');

$q_cat = "SELECT * FROM rssh_new_app.wa_category ORDER BY category_name ASC";
$res_cat = mysqli_query($koneksi, $q_cat);

$qm = "SELECT t.*, c.category_name 
       FROM rssh_new_app.wa_template t
       LEFT JOIN rssh_new_app.wa_category c ON t.category_id = c.id 
       ORDER BY t.id ASC";
$rm = mysqli_query($koneksi, $qm);
$title = 'TEMPLATE MESSAGE';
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

    #tableTemplate tbody tr:hover td {
        background-color: #23a811 !important;
        color: #ffffff !important;
        transition: 0.2s;
    }

    #tableTemplate tbody tr.selected-row td {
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
                            <h4 class="card-title text-info mb-0">Form Add Template WA</h4>
                        </div>
                        <form id="formTemplate">
                            <input type="hidden" id="id_template">
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="category_id">Kategori</label>
                                    <select id="category_id" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php
                                        if ($res_cat && mysqli_num_rows($res_cat) > 0) {
                                            while ($cat = mysqli_fetch_assoc($res_cat)) {
                                                echo '<option value="' . $cat['id'] . '">' . htmlspecialchars($cat['category_name']) . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="title_msg">Judul Template</label>
                                    <input type="text" id="title_msg" class="form-control" placeholder="Judul Template" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="message_content">Deskripsi Template</label>
                                    <textarea id="message_content" class="form-control" rows="3" placeholder="Ketik pesan..." style="resize: vertical;"></textarea>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input type="checkbox" class="form-check-input" id="is_active" checked> Aktif
                                    </label>
                                </div>
                            </div>
                            <br>
                            <?php
                            $current_url = 'template_message.php';
                            $q_akses = "SELECT GROUP_CONCAT(ump.kode_permission) as user_permissions
                                            FROM rssh_new_app.user_role upr
                                            JOIN rssh_new_app.user_role_permission urp ON urp.master_role_id = upr.master_role_id
                                            JOIN rssh_new_app.user_module_sub ums ON ums.id = urp.sub_module_id
                                            JOIN rssh_new_app.user_master_permission ump ON ump.id = urp.permission_id
                                            WHERE upr.pegawai_id = $pegawaiId AND ums.url LIKE '%$current_url%' AND ums.aktif=1";
                            $r_akses = mysqli_query($koneksi, $q_akses);
                            $row_akses = mysqli_fetch_assoc($r_akses);
                            $permisi = explode(',', $row_akses['user_permissions']);
                            ?>

                            <?php if (in_array('CREATE', $permisi)) : ?>
                                <button type="button" class="btn btn-success" id="btnSimpanTemplate">Simpan</button>
                            <?php endif; ?>
                            <?php if (in_array('UPDATE', $permisi)) : ?>
                                <button type="button" class="btn btn-warning" id="btnUpdateTemplate">Update</button>
                            <?php endif; ?>
                            <?php if (in_array('DELETE', $permisi)) : ?>
                                <button type="button" class="btn btn-danger" id="btnDeleteTemplate">Delete</button>
                            <?php endif; ?>
                            <button type="reset" class="btn btn-secondary" id="btnResetTemplate">Reset</button>
                        </form>

                        <hr class="mt-4 mb-0">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tableTemplate">
                                <thead class="thead-dark">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Category</th>
                                        <th>Title</th>
                                        <th>Message</th>
                                        <th width="100">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($rm) > 0) {
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($rm)) :
                                    ?>
                                            <tr class="row-data-template"
                                                data-id="<?= $row['id']; ?>"
                                                data-category_id="<?= $row['category_id']; ?>"
                                                data-title="<?= htmlspecialchars($row['title'], ENT_QUOTES); ?>"
                                                data-message="<?= htmlspecialchars($row['message'], ENT_QUOTES); ?>"
                                                data-aktif="<?= $row['is_active']; ?>">
                                                <td class="text-center"><?= $no++; ?></td>
                                                <td><span class="badge badge-info"><?= htmlspecialchars($row['category_name']); ?></span></td>
                                                <td><strong><?= htmlspecialchars($row['title']); ?></strong></td>
                                                <td>
                                                    <div class="resizable-message">
                                                        <?= nl2br(htmlspecialchars($row['message'])); ?>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <?= $row['is_active'] == 1 ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Non-Aktif</span>'; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile;
                                    } else { ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted" style="padding: 30px;">Data Kosong</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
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
    <script src="/apps/humas/template/js/template_message.js"></script>
</body>

</html>