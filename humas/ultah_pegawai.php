<!DOCTYPE html>
<html lang="en">
<?php
require_once '../session.php';
include('template/head.php');
require('../laporan/nyambung.php');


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
        <?php include('template/sidebar.php'); ?>

        <div class="container-fluid page-body-wrapper">
            <?php include('template/navbar.php'); ?>

            <div class="main-panel">
                <div class="content-wrapper">
                    <?php
                    $query_count = "SELECT COUNT(PEGAWAI_ID) AS total_ultah 
                FROM rssh_hcr.pegawai 
                WHERE MONTH(TGLAHIR) = MONTH(CURDATE()) 
                AND DAY(TGLAHIR) = DAY(CURDATE()) 
                AND AKTIF = 1";

                    $result_count = mysqli_query($koneksi, $query_count);
                    $row_count = mysqli_fetch_assoc($result_count);
                    $total_pegawai = $row_count['total_ultah'];

                    $result_detail = null;
                    if ($total_pegawai > 0) {
                        $query_detail = "SELECT 
                        CONCAT_WS(' ', GELAR_DPN, NAMA, GELAR_BLK) AS NAMA_LENGKAP,
                        TIMESTAMPDIFF(YEAR, TGLAHIR, CURDATE()) AS USIA,
                        HP
                     FROM rssh_hcr.pegawai 
                     WHERE MONTH(TGLAHIR) = MONTH(CURDATE()) 
                     AND DAY(TGLAHIR) = DAY(CURDATE()) 
                     AND AKTIF = 1";
                        $result_detail = mysqli_query($koneksi, $query_detail);
                    }
                    ?>

                    <div class="row">
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card"
                                data-toggle="modal" data-target="#modalUltah"
                                data-bs-toggle="modal" data-bs-target="#modalUltah"
                                style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                <h3 class="mb-0"><?php echo ($total_pegawai > 0) ? $total_pegawai : '0'; ?></h3>
                                                <p class="text-success ms-2 mb-0 font-weight-medium">Pegawai</p>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="icon icon-box-info">
                                                <span class="mdi mdi-cake-variant icon-item"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <h6 class="text-muted font-weight-normal">Ultah Hari Ini</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- modal list ultah -->
                    <div class="modal fade" id="modalUltah" tabindex="-1" aria-labelledby="modalUltahLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content" style="background: #191c24; color: #e4e6eb; border: 1px solid #2c2e33; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">

                                <div class="modal-header" style="border-bottom: 1px solid #2c2e33; background: linear-gradient(180deg, #20232e 0%, #191c24 100%); border-top-left-radius: 12px; border-top-right-radius: 12px; padding: 1.5rem;">
                                    <h5 class="modal-title d-flex align-items-center" id="modalUltahLabel" style="font-weight: 600; letter-spacing: 0.5px;">
                                        <span style="font-size: 1.5rem; margin-right: 12px;">🎂</span>
                                        Pegawai yang Berulang Tahun Hari ini
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.8; outline: none;">
                                        <span aria-hidden="true" style="font-size: 1.8rem;">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body" style="padding: 0;">
                                    <div class="table-responsive">
                                        <table class="table table-dark table-hover mb-0" style="background: transparent;">
                                            <thead>
                                                <tr style="background: rgba(255,255,255,0.03);">
                                                    <th style="border-top: none; border-bottom: 2px solid #2c2e33; padding: 1.2rem; color: #00d25b; text-transform: uppercase; font-size: 0.75rem; font-weight: 700;">Nama Pegawai</th>
                                                    <th style="border-top: none; border-bottom: 2px solid #2c2e33; padding: 1.2rem; color: #00d25b; text-transform: uppercase; font-size: 0.75rem; font-weight: 700; text-align: center;">Usia</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if ($total_pegawai > 0 && $result_detail): ?>
                                                    <?php while ($p = mysqli_fetch_assoc($result_detail)): ?>
                                                        <tr style="border-bottom: 1px solid #2c2e33; transition: all 0.2s;">
                                                            <td class="py-3" style="padding-left: 1.5rem;">
                                                                <div class="d-flex align-items-center">
                                                                    <div style="width: 35px; height: 35px; background: #353945; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; font-weight: bold; color: #00d25b; border: 1px solid #444;">
                                                                        <?php echo substr($p['NAMA_LENGKAP'], 0, 1); ?>
                                                                    </div>
                                                                    <span style="font-weight: 500; color: #ffffff;"><?php echo $p['NAMA_LENGKAP']; ?></span>
                                                                </div>
                                                            </td>
                                                            <td class="text-center" style="vertical-align: middle;">
                                                                <span class="badge" style="background: rgba(0, 210, 91, 0.1); color: #00d25b; border: 1px solid rgba(0, 210, 91, 0.2); padding: 6px 12px; border-radius: 6px;">
                                                                    <?php echo $p['USIA']; ?> Thn
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="2" class="text-center py-5">
                                                            <div style="opacity: 0.5;">
                                                                <i class="mdi mdi-calendar-blank" style="font-size: 3rem; display: block; mb-2;"></i>
                                                                <p class="mb-0">Tidak ada pegawai yang berulang tahun hari ini.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="modal-footer" style="border-top: 1px solid #2c2e33; padding: 1.2rem; background: #191c24; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                                    <button type="button" class="btn btn-link" data-dismiss="modal" style="color: #abb2af; text-decoration: none; font-weight: 500;">Tutup</button>
                                    <button type="button" class="btn btn-primary" style="background: #0090e7; border: none; padding: 8px 20px; border-radius: 6px; font-weight: 600;" data-dismiss="modal">Oke, Sip!</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end modal list ultah -->

                    <div class="row">
                        <div class="col-12 grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                                        <h4 class="card-title mb-3 mb-md-0">Data Ultah</h4>
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                            <input type="date" id="minDate" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="width: 160px; background: #2a2d3a; color: white; border: 1px solid #444;">
                                            <span class="text-white">s/d</span>
                                            <input type="date" id="maxDate" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="width: 160px; background: #2a2d3a; color: white; border: 1px solid #444;">

                                            <select id="filterStatus" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="width: 150px; background: #2a2d3a; color: white; border: 1px solid #444;">
                                                <option value="">Semua Status</option>
                                                <option value="terkirim">Terkirim</option>
                                                <option value="gagal">Gagal</option>
                                            </select>

                                            <button id="resetFilter" class="btn btn-primary btn-sm">Reset</button>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="tableLogUltah">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th width="50">No</th>
                                                    <th width="200">Nama Pegawai</th>
                                                    <th>Isi Pesan</th>
                                                    <th width="100">No. HP</th>
                                                    <th width="110">Tgl</th>
                                                    <th width="100">Status</th>
                                                    <th width="100">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <?php include('template/footer.php'); ?>

            </div>
        </div>
    </div>

    <!-- modal edit hp -->
    <div class="modal fade" id="modalUpdateHP" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="background: #191c24; color: white; border: 1px solid #2c2e33;">
                <div class="modal-header">
                    <h5 class="modal-title">Update No HP</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formUpdateHP">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Pegawai</label>
                            <input type="text" id="displayNama" class="form-control" style="background: #2a2d3a; color: #888;" readonly>
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="hidden" name="id_pegawai" id="inputID">
                            <input type="text" name="nomor_hp" id="inputHP" class="form-control" style="background: #2a2d3a; color: white;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanHP">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end modal edit hp -->
    <!-- modal show detail -->
    <div class="modal fade" id="modalDetailLog" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="background: #191c24; color: white; border: 1px solid #2c2e33; border-radius: 10px;">
                <div class="modal-header" style="border-bottom: 1px solid #2c2e33;">
                    <h5 class="modal-title" id="detailModalLabel"><i class="mdi mdi-information-outline text-info"></i> Detail Pesan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div id="detailInisial" style="width: 60px; height: 60px; background: #0d6efd; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin-bottom: 10px; border: 3px solid #2c2e33;">-</div>
                        <h4 id="detailNama" class="mb-0">Nama Pegawai</h4>

                        <ul class="list-group list-group-flush" style="background: transparent;">
                            <li class="list-group-item d-flex justify-content-between align-items-center" style="background: transparent; color: white; border-color: #2c2e33; padding: 12px 0;">
                                <span class="text-muted"><i class="mdi mdi-whatsapp me-2"></i> Nomor HP</span>
                                <span id="detailHP" class="badge badge-outline-info">-</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center" style="background: transparent; color: white; border-color: #2c2e33; padding: 12px 0;">
                                <span class="text-muted"><i class="mdi mdi-clock-outline me-2"></i> Tgl</span>
                                <span id="detailWaktu">-</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center" style="background: transparent; color: white; border-color: #2c2e33; padding: 12px 0;">
                                <span class="text-muted"><i class="mdi mdi-check-circle-outline me-2"></i> Status</span>
                                <span id="detailStatus">-</span>
                            </li>
                            <li class="list-group-item" style="background: transparent; color: white; border-color: #2c2e33; padding: 12px 0;">
                                <p class="text-muted mb-2"><i class="mdi mdi-message-text-outline me-2"></i> Isi Pesan:</p>
                                <div id="detailPesan" style="background: #2a2d3a; padding: 15px; border-radius: 8px; font-size: 0.9rem; line-height: 1.5; white-space: pre-wrap; border: 1px solid #333;">-</div>
                            </li>
                        </ul>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #2c2e33;">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- end modal show detail -->
        <?php include('template/sekerip.php'); ?>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

        <script>
            function bukaModalHP(id, nama, hp) {
                $('#inputID').val(id);
                $('#displayNama').val(nama);
                $('#inputHP').val(hp);
                $('#modalUpdateHP').modal('show');
            }

            function showDetail(id) {
                var table = $('#tableLogUltah').DataTable();
                var rowData = table.rows().data().toArray().find(row => row.pegawai_id == id);

                if (rowData) {
                    $('#detailNama').text(rowData.nama_pegawai);
                    $('#detailID').text('ID: ' + rowData.pegawai_id);
                    $('#detailHP').text(rowData.HP || 'Tidak ada nomor');
                    $('#detailWaktu').text(rowData.created_at);
                    $('#detailPesan').text(rowData.message);

                    $('#detailInisial').text(rowData.nama_pegawai.charAt(0).toUpperCase());

                    var statusHtml = rowData.status === 'terkirim' ?
                        '<span class="badge badge-success">Terkirim</span>' :
                        '<span class="badge badge-danger">Gagal</span>';
                    $('#detailStatus').html(statusHtml);

                    $('#modalDetailLog').modal('show');
                } else {
                    Swal.fire('Error', 'Empty', 'error');
                }
            }

            function sendBack(id) {
                Swal.fire({
                    title: 'Kirim Ulang ta?',
                    text: "Pesan ini akan dikirim kembali.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yoi, Kirim!',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        return $.ajax({
                            url: 'sendback.php',
                            type: 'POST',
                            data: {
                                id: id
                            },
                            dataType: 'json'
                        }).done(function(response) {
                            return response;
                        }).fail(function(jqXHR) {
                            Swal.showValidationMessage(`Terjadi kesalahan: ${jqXHR.statusText}`);
                        });
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        const res = result.value;

                        /* DEBUG AREA (Komentar untuk Production)
                           let debugHtml = `<hr><pre style="font-size:10px text-align:left;">${JSON.stringify(res.debug_response, null, 2)}</pre>`;
                        */

                        if (res.status === 'success') {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: res.message,
                                icon: 'success'
                            });
                            $('#table-ticket').DataTable().ajax.reload(null, false);
                        } else {
                            Swal.fire({
                                title: 'Gagal Kirim!',
                                text: res.message,
                                icon: 'error'
                            });
                        }
                    }
                });
            }
            $(document).ready(function() {
                $(document).on('click', '[data-dismiss="modal"]', function() {
                    $('.modal').modal('hide');
                });
                $.fn.dataTable.ext.search.push(
                    function(settings, data, dataIndex) {
                        var min = $('#minDate').val();
                        var max = $('#maxDate').val();

                        var dateCol = data[4].split(' ')[0];

                        if (
                            (min === "" && max === "") ||
                            (min === "" && dateCol <= max) ||
                            (min <= dateCol && max === "") ||
                            (min <= dateCol && dateCol <= max)
                        ) {
                            return true;
                        }
                        return false;
                    }
                );

                var table = $('#tableLogUltah').DataTable({
                    "ajax": "get_data_ultah.php",
                    "columns": [{
                            "data": null,
                            "className": "text-center",
                            "render": function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            "data": "nama_pegawai"
                        },
                        {
                            "data": "message",
                            "render": function(data, type, row) {
                                if (data && data.length > 0) {
                                    var shortText = data.substring(0, 50) + ' . . . ';
                                    return '<div style="white-space: pre-wrap; font-size: 0.85rem; line-height: 1.4;" title="' + data + '">' + shortText + '</div>';
                                }
                                return '<div style="white-space: pre-wrap; font-size: 0.85rem; line-height: 1.4;">' + data + '</div>';
                            }
                        },
                        {
                            "data": "HP",
                            "className": "text-center",
                            "render": function(data, type, row) {
                                return `
                        <button type="button" 
                            class="btn btn-info btn-sm" 
                            onclick="bukaModalHP('${row.pegawai_id}', '${row.nama_pegawai}', '${data}')">
                            <i class="mdi mdi-cellphone-android"></i> ${data ? data : 'Kosong'}
                        </button>`;
                            }
                        },
                        {
                            "data": "created_at",
                            "className": "text-center"
                        },
                        {
                            "data": "status",
                            "className": "text-center",
                            "render": function(data) {
                                if (data === 'terkirim') {
                                    return '<span class="badge badge-success">Terkirim</span>';
                                } else {
                                    return '<span class="badge badge-danger">Gagal</span>';
                                }
                            }
                        },
                        {
                            "data": null,
                            "className": "text-center",
                            "render": function(data, type, row) {
                                let buttons = `
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-primary btn-sm" title="Show Detail" onclick="showDetail('${row.pegawai_id}')">
                                            <i class="mdi mdi-eye"></i>
                                        </button>`;

                                if (row.status === 'gagal') {
                                    buttons += `
                                    <button type="button" class="btn btn-success btn-sm" title="Kirim Ulang" onclick="sendBack('${row.id}')">
                                        <i class="mdi mdi-refresh"></i>
                                    </button>`;
                                }

                                buttons += `</div>`;
                                return buttons;
                            }
                        }
                    ],
                    "order": [
                        [4, "desc"]
                    ],
                    "language": {
                        "search": "Cari Nama/Pesan:",
                        "lengthMenu": "Tampilkan _MENU_ data",
                        "zeroRecords": "Empty",
                        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    }
                });

                $('#minDate, #maxDate').on('change', function() {
                    table.draw();
                });

                $('#filterStatus').on('change', function() {
                    table.column(5).search(this.value).draw();
                });

                $('#resetFilter').on('click', function() {
                    var today = "<?php echo date('Y-m-d'); ?>";

                    $('#minDate').val(today);
                    $('#maxDate').val(today);

                    $('#filterStatus').val('');

                    table.column(5).search('').draw();
                    table.draw();
                });

                $('#formUpdateHP').on('submit', function(e) {
                    e.preventDefault();

                    const btn = $('#btnSimpanHP');
                    btn.prop('disabled', true).text('Menyimpan...');

                    $.ajax({
                        url: 'update_hp_pegawai.php',
                        type: 'POST',
                        data: $(this).serialize(),
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'success!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#00d25b'
                                });

                                $('#modalUpdateHP').modal('hide');
                                $('#tableLogUltah').DataTable().ajax.reload(null, false);
                            } else {
                                Swal.fire({
                                    title: 'Warning',
                                    text: response.message,
                                    icon: 'warning',
                                    confirmButtonColor: '#ffab00'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Terjadi kesalahan sistem: ' + error,
                                icon: 'error',
                                confirmButtonColor: '#fc424a'
                            });
                        },
                        complete: function() {
                            btn.prop('disabled', false).text('Simpan');
                        }
                    });
                });
            });
        </script>
</body>

</html>