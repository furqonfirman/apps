<?php
require('../laporan/nyambung.php');
$title = 'USER TO GROUP';
require_once '../laporan/title.php';
include("cek_akses.php");
$qutg = "
SELECT 
    ur.id,
    ur.pegawai_id,
    p.NAMA AS nama_pegawai,
    r.nama_role,
    ur.master_role_id
FROM rssh_new_app.user_role ur
JOIN rssh_hcr.pegawai p ON p.PEGAWAI_ID = ur.pegawai_id
JOIN rssh_new_app.user_master_role r ON r.id = ur.master_role_id
ORDER BY ur.master_role_id ASC, p.NAMA ASC;
";
$resultutg = mysqli_query($koneksi, $qutg);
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
                    <strong>FORM TAMBAH USER KE GROUP</strong>
                </div>

                <div class="card-body">

                    <!-- FORM MASTER MENU -->
                    <form id="formUTG">
                        <input type="hidden" id="id_role">

                        <div class="row">
                            <div class="col-md-3">
                                <select id="pegawai_id" class="form-control select2-pegawai" required>
                                    <option value="">-- Cari Pegawai --</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <select id="master_role_id" class="form-control selectrole" required>
                                    <option value="">-- Pilih Grup / Role --</option>
                                    <?php
                                    $selectrole = "
                                        SELECT id, nama_role 
                                        FROM rssh_new_app.user_master_role 
                                        WHERE aktif = 1 
                                        ORDER BY nama_role ASC
                                    ";
                                    $resultRole = mysqli_query($koneksi, $selectrole);
                                    while ($mod = $resultRole->fetch_assoc()):
                                    ?>
                                        <option value="<?= $mod['id']; ?>">
                                            <?= htmlspecialchars($mod['nama_role']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <br>

                        <button type="button" class="btn btn-success" id="btnSimpanUTG">Simpan</button>
                        <button type="button" class="btn btn-warning" id="btnUpdateUTG">Update</button>
                        <button type="button" class="btn btn-danger" id="btnDeleteUTG">Delete</button>
                        <button type="reset" class="btn btn-secondary" id="btnResetUTG">Reset</button>
                    </form>
                    <hr>

                    <?php
                    $roles = [];

                    while ($row = $resultutg->fetch_assoc()) {
                        $role_id = $row['master_role_id'];
                        $roles[$role_id]['role_name'] = $row['nama_role'];
                        $roles[$role_id]['users'][] = $row;
                    }
                    function renderUserRoleTable($roles)
                    {
                        foreach ($roles as $role_id => $data) {
                    ?>
                            <?php foreach ($data['users'] as $row): ?>
                                <tr class="row-data-utg"
                                    data-id="<?= $row['id']; ?>"
                                    data-pegawai="<?= $row['pegawai_id']; ?>"
                                    data-nama="<?= htmlspecialchars($row['nama_pegawai'], ENT_QUOTES); ?>"
                                    data-role="<?= $row['master_role_id']; ?>">
                                    <td><?= $row['id']; ?></td>
                                    <td><?= htmlspecialchars($row['nama_pegawai']); ?></td>
                                    <td><?= htmlspecialchars($data['role_name']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                    <?php
                        }
                    }


                    ?>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-success text-white"><i class="fas fa-search"></i></span>
                                </div>
                                <input type="text" id="searchPegawai" class="form-control" placeholder="Cari Nama Pegawai...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-success text-white"><i class="fas fa-search"></i></span>
                                </div>
                                <input type="text" id="searchRole" class="form-control" placeholder="Cari Group/Role...">
                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered table-striped table-hover" id="mainTableUTG">
                        <thead>
                            <tr>
                                <th width="10">ID</th>
                                <th>Nama Pegawai</th>
                                <th>Group / Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php renderUserRoleTable($roles); ?>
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
    <script>
        $(document).ready(function() {
            $('#pegawai_id').select2({
                placeholder: '-- Cari Pegawai --',
                width: '100%',
                minimumInputLength: 3,
                ajax: {
                    url: 'get_pegawai.php',
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.results
                        };
                    }
                },
                language: {
                    inputTooShort: function(args) {
                        return 'masukkan minimal 3 karakter';
                    }
                }
            });
            $('#master_role_id').select2({
                placeholder: '-- Cari Group/Role --',
                width: '100%',
                minimumInputLength: 3,
                ajax: {
                    url: 'get_role.php',
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.results
                        };
                    }
                },
                language: {
                    inputTooShort: function(args) {
                        return 'masukkan minimal 3 karakter';
                    }
                }
            });

            $('#btnUpdateUTG, #btnDeleteUTG').hide();

            // =========================
            // SIMPAN
            // =========================
            $(document).on('click', '#btnSimpanUTG', function(e) {
                e.preventDefault();

                let pegawai_id = $('#pegawai_id').val();
                let master_role_id = $('#master_role_id').val();

                if (!pegawai_id) {
                    Swal.fire('Warning', 'Data pegawai wajib diisi', 'warning');
                    return;
                }
                if (!master_role_id) {
                    Swal.fire('Warning', 'Group wajib diisi', 'warning');
                    return;
                }

                let data = {
                    aksi: 'simpan',
                    pegawai_id: pegawai_id,
                    master_role_id: master_role_id
                };

                // console.log("data:", data);
                ajaxUTG(data);
            });

            // =========================
            // KLIK BARIS TABEL (Untuk Edit/Delete)
            // =========================
            $(document).on('click', '.row-data-utg', function() {
                let id = $(this).data('id');
                let pegawai_id = $(this).data('pegawai');
                let nama = $(this).data('nama');
                let role_id = $(this).data('role');

                $('#id_role').val(id);

                // Set Select2
                let newOption = new Option(nama, pegawai_id, true, true);
                $('#pegawai_id').empty().append(newOption).trigger('change');

                // Set Role
                $('#master_role_id').val(role_id).trigger('change');

                // Toggle Button
                $('#btnSimpanUTG').hide();
                $('#btnUpdateUTG, #btnDeleteUTG').show();

                $('.row-data-utg').removeClass('table-active');
                $(this).addClass('table-active');
            });

            // =========================
            // UPDATE
            // =========================
            $('#btnUpdateUTG').on('click', function() {
                let id = $('#id_role').val();
                let pegawai_id = $('#pegawai_id').val();
                let master_role_id = $('#master_role_id').val();

                if (!id) {
                    Swal.fire('Warning', 'Pilih data terlebih dahulu', 'warning');
                    return;
                }

                ajaxUTG({
                    aksi: 'update',
                    id: id,
                    pegawai_id: pegawai_id,
                    master_role_id: master_role_id
                });
            });

            // =========================
            // DELETE
            // =========================
            $(document).on('click', '#btnDeleteUTG', function() {
                let id = $('#id_role').val(); // Gunakan id_role, bukan selectedId

                if (!id) {
                    Swal.fire('Warning', 'Pilih data terlebih dahulu', 'warning');
                    return;
                }

                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: "Ingin menghapus data!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        ajaxUTG({
                            aksi: 'delete',
                            id: id
                        });
                    }
                });
            });

            // =========================
            // AJAX FUNCTION
            // =========================
            function ajaxUTG(dataToSend) {
                $.ajax({
                    url: 'aksi_user_to_group.php',
                    type: 'POST',
                    dataType: 'json',
                    data: dataToSend,
                    success: function(res) {
                        if (res.status) {
                            Swal.fire('Success', res.pesan, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error', res.pesan, 'error');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        Swal.fire('Error', 'Cek Console (F12) untuk detail error', 'error');
                    }
                });
            }

            // RESET
            $('#btnResetUTG').on('click', function() {
                $('#id_role').val('');
                $('#pegawai_id').val(null).trigger('change');
                $('#master_role_id').val(null).trigger('change');
                $('#btnSimpanUTG').show();
                $('#btnUpdateUTG, #btnDeleteUTG').hide();
                $('.row-data-utg').removeClass('table-active');
            });
            // =========================
            // LIVE SEARCH & FILTER ROLE
            // =========================
            $(document).ready(function() {
                var table = $('#mainTableUTG').DataTable({
                    "dom": 'rtip',
                    "pageLength": -1,
                    "order": [
                        [2, 'asc']
                    ],
                    "columnDefs": [{
                        "targets": [2],
                        "visible": false
                    }],
                    "language": {
                        "emptyTable": "Tidak ada data tersedia",
                        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                        "zeroRecords": "Data tidak ditemukan"
                    },
                    "drawCallback": function(settings) {
                        var api = this.api();
                        var rows = api.rows({
                            page: 'current'
                        }).nodes();
                        var last = null;

                        api.column(2, {
                            page: 'current'
                        }).data().each(function(group, i) {
                            if (last !== group) {
                                $(rows).eq(i).before(
                                    '<tr class="table-active group-header" style="background-color: #f2f2f2 !important;">' +
                                    '<td colspan="3"><strong>GROUP : ' + group + '</strong></td>' +
                                    '</tr>'
                                );
                                last = group;
                            }
                        });
                    }
                });


                $('#searchPegawai, #searchRole').on('keyup', function() {
                    table.search(this.value).draw();
                });

                $('#filterRoleTable').on('change', function() {
                    var val = $.fn.dataTable.util.escapeRegex($(this).val());
                    table.column(2).search(val ? '^' + val + '$' : '', true, false).draw();
                });
            });
        });
    </script>
</body>

</html>