$(document).ready(function () {
    // Inisialisasi Select2 di dalam ready agar library dipastikan sudah load
    $('#pegawai_id').select2({
        placeholder: '-- Cari Pegawai --',
        width: '100%',
        minimumInputLength: 3,
        ajax: {
            url: 'get_pegawai.php',
            dataType: 'json',
            delay: 300,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data.results };
            }
        },
        language: {
            inputTooShort: function (args) {
                return 'masukkan minimal 3 karakter';
            }
        }
    });

    // Inisialisasi state tombol
    $('#btnUpdateUTG, #btnDeleteUTG').hide();

    // =========================
    // SIMPAN
    // =========================
    $(document).on('click', '#btnSimpanUTG', function (e) {
        e.preventDefault(); // Mencegah form reload

        let pegawai_id = $('#pegawai_id').val();
        let master_role_id = $('#master_role_id').val();

        // Validasi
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

        console.log("Mengirim data simpan:", data); // Debugging
        ajaxUTG(data);
    });

    // =========================
    // KLIK BARIS TABEL (Untuk Edit/Delete)
    // =========================
    $(document).on('click', '.row-data-utg', function () {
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
    $('#btnUpdateUTG').on('click', function () {
        let id = $('#id_role').val();
        let pegawai_id = $('#pegawai_id').val();
        let master_role_id = $('#master_role_id').val();

        if (!id) {
            Swal.fire('Warning', 'Data belum dipilih', 'warning');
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
    $(document).on('click', '#btnDeleteUTG', function () {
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
                ajaxUTG({ aksi: 'delete', id: id });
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
            success: function (res) {
                if (res.status) {
                    Swal.fire('Success', res.pesan, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error', res.pesan, 'error');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                Swal.fire('Error', 'Cek Console (F12) untuk detail error', 'error');
            }
        });
    }

    // RESET
    $('#btnResetUTG').on('click', function () {
        $('#id_role').val('');
        $('#pegawai_id').val(null).trigger('change');
        $('#btnSimpanUTG').show();
        $('#btnUpdateUTG, #btnDeleteUTG').hide();
        $('.row-data-utg').removeClass('table-active');
    });
    // =========================
    // LIVE SEARCH & FILTER ROLE
    // =========================
    $(document).ready(function () {
        var table = $('#mainTableUTG').DataTable({
            "dom": 'rtip', 
            "pageLength": -1, 
            "order": [[2, 'asc']], 
            "columnDefs": [
                { "targets": [2], "visible": false } 
            ],
            "language": {
                "emptyTable": "Tidak ada data tersedia",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "zeroRecords": "Data tidak ditemukan"
            },
            "drawCallback": function (settings) {
                var api = this.api();
                var rows = api.rows({ page: 'current' }).nodes();
                var last = null;

                api.column(2, { page: 'current' }).data().each(function (group, i) {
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

        
        $('#searchPegawai').on('keyup', function () {
            table.search(this.value).draw();
        });

        $('#filterRoleTable').on('change', function () {
            var val = $.fn.dataTable.util.escapeRegex($(this).val());
            table.column(2).search(val ? '^' + val + '$' : '', true, false).draw();
        });
    });
});