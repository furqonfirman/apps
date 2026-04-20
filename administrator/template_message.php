<?php
require('../laporan/nyambung.php');
$title = 'TEMPLATE MESSAGE';
require_once '../laporan/title.php';
include("cek_akses.php");

$q_cat = "SELECT * FROM rssh_new_app.wa_category ORDER BY category_name ASC";
$res_cat = mysqli_query($koneksi, $q_cat);

$qm = "SELECT t.*, c.category_name 
       FROM rssh_new_app.wa_template t
       LEFT JOIN rssh_new_app.wa_category c ON t.category_id = c.id 
       ORDER BY t.id ASC";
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
        cursor: pointer;
    }

    .table tbody tr:hover:not(.table-active) {
        background-color: #00FFBF;
    }

    .table-active {
        background-color: #55DD33 !important;
    }

    .emojionearea.form-control {
        height: auto !important;
        border-radius: 8px;
        border: 1px solid #ced4da;
        box-shadow: none;
    }

    .emojionearea .emojionearea-button {
        top: 5px;
    }

    .emojionearea .emojionearea-editor {
        min-height: 80px !important;
        max-height: 150px !important;
    }

    .emojionearea {
        display: block !important;
    }

    .emojionearea .emojionearea-button {
        opacity: 1 !important;
        z-index: 999;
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
                    <strong>FORM ADD TEMPLATE MESSAGE</strong>
                </div>

                <div class="card-body">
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
                                <label for="title">Judul Template</label>
                                <input type="text" id="title_msg" class="form-control" placeholder="Judul Template" required>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="message_content" class="mb-0">Deskripsi Template</label>
                                    <button type="button" id="btnShowEmoji" class="btn btn-sm btn-outline-success">
                                        <i class="far fa-smile"></i> Pilih Emoji
                                    </button>
                                </div>
                                <textarea id="message_content" class="form-control" placeholder="Ketik pesan..."></textarea>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label>
                                <input type="checkbox" id="is_active" checked> Aktif
                            </label>
                        </div>

                        <hr>

                        <button type="button" class="btn btn-success" id="btnSimpanTemplate">Simpan</button>
                        <button type="button" class="btn btn-warning" id="btnUpdateTemplate">Update</button>
                        <button type="button" class="btn btn-danger" id="btnDeleteTemplate">Delete</button>
                        <button type="reset" class="btn btn-secondary" id="btnResetTemplate">Reset</button>
                    </form>

                    <hr>

                    <table class="table table-bordered table-striped table-hover" id="tableTemplate">
                        <thead>
                            <tr>
                                <th width="50">ID</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Message</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($rm) > 0) {
                                while ($row = mysqli_fetch_assoc($rm)) :
                                    // print_r($row);
                            ?>
                                    <tr class="row-data-template"
                                        data-id="<?= $row['id']; ?>"
                                        data-category_id="<?= $row['category_id']; ?>"
                                        data-title="<?= htmlspecialchars($row['title'], ENT_QUOTES); ?>"
                                        data-message="<?= htmlspecialchars($row['message'], ENT_QUOTES); ?>"
                                        data-aktif="<?= $row['is_active']; ?>">

                                        <td class="text-center"><?= $row['id']; ?></td>
                                        <td><span class="badge badge-info"><?= $row['category_name']; ?></span></td>
                                        <td><strong><?= htmlspecialchars($row['title']); ?></strong></td>
                                        <td><?= nl2br(htmlspecialchars($row['message'])); ?></td>
                                        <td class="text-center">
                                            <?= $row['is_active'] == 1 ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Non-Aktif</span>'; ?>
                                        </td>
                                    </tr>
                                <?php
                                endwhile;
                            } else {
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted" style="padding: 20px;">
                                        Belum ada data
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include(__DIR__ . "/template/footer.php"); ?>
    <?php include("sekerip.php"); ?>
</body>

</html>