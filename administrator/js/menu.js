$(document).ready(function () {

    let selectedId = null;

    // =========================
    // KLIK BARIS TABEL
    // =========================
    $(document).on('click', '.row-data-menu', function () {
        selectedId = $(this).data('id');

        $('#id_menu').val(selectedId);
        $('#master_module_id').val($(this).data('module'));
        $('#parent_id').val($(this).data('parent'));
        $('#nama_sub_module').val($(this).data('nama'));
        $('#url').val($(this).data('url'));
        $('#keterangan').val($(this).data('keterangan'));
        $('#urutan').val($(this).data('urutan'));
        $('#level').val($(this).data('level'));
        $('#aktif').prop('checked', $(this).data('aktif') == 1);

        $('#btnSimpanMenu').hide();
        $('#btnUpdateMenu').show();

        $('.row-data-menu').removeClass('table-active');
        $(this).addClass('table-active');
    });

    // =========================
    // SIMPAN
    // =========================
    $(document).on('click', '#btnSimpanMenu', function () {

        let nama_sub_module = $('#nama_sub_module').val().trim();
        let master_module_id = $('#master_module_id').val().trim();

        if (!master_module_id) {
            Swal.fire('Warning', 'Master Module ID wajib diisi', 'warning');
            return;
        }

        if (!nama_sub_module) {
            Swal.fire('Warning', 'Nama Menu wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'simpan',
            master_module_id: master_module_id,
            parent_id: $('#parent_id').val().trim() || 0,
            nama_sub_module: nama_sub_module,
            url: $('#url').val().trim() || '#',
            keterangan: $('#keterangan').val().trim(),
            urutan: $('#urutan').val().trim() || 0,
            level: $('#level').val().trim(),
            aktif: $('#aktif').is(':checked') ? 1 : 0
        };

        ajaxMenu(data);
    });

    // =========================
    // UPDATE
    // =========================
    $(document).on('click', '#btnUpdateMenu', function () {
        let id = $('#id_menu').val();
        if (!id) {
            Swal.fire('Warning', 'ID menu tidak valid', 'warning');
            return;
        }

        let nama_sub_module = $('#nama_sub_module').val().trim();
        let master_module_id = $('#master_module_id').val().trim();

        if (!master_module_id) {
            Swal.fire('Warning', 'Master Module ID wajib diisi', 'warning');
            return;
        }

        if (!nama_sub_module) {
            Swal.fire('Warning', 'Nama Menu wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'update',
            id: id,
            master_module_id: master_module_id,
            parent_id: $('#parent_id').val().trim() || 0,
            nama_sub_module: nama_sub_module,
            url: $('#url').val().trim() || '#',
            keterangan: $('#keterangan').val().trim(),
            urutan: $('#urutan').val().trim() || 0,
            level: $('#level').val().trim(),
            aktif: $('#aktif').is(':checked') ? 1 : 0
        };

        ajaxMenu(data);
    });

    // =========================
    // DELETE
    // =========================
    $(document).on('click', '#btnDeleteMenu', function () {
        if (!selectedId) {
            Swal.fire('Warning', 'Pilih data terlebih dahulu', 'warning');
            return;
        }

        let id = $('#id_menu').val();

        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Ingin menghapus data!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                ajaxMenu({
                    aksi: 'delete',
                    id: id
                });
            }
        });
    });

    // =========================
    // AJAX MENU
    // =========================
    function ajaxMenu(data) {
        $.ajax({
            url: 'aksi_menu.php',
            type: 'POST',
            dataType: 'json',
            data: data,
            success: function (res) {
                if (res.status) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: res.pesan,
                        showConfirmButton: false,
                        timer: 1000
                    }).then(() => {
                        window.location.reload(true);
                    });
                } else {
                    Swal.fire('Error', res.pesan, 'error');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                Swal.fire('Error', 'Terjadi kesalahan server, cek console', 'error');
            }
        });
    }

    // =========================
    // RESET FORM
    // =========================
    $(document).on('click', '#btnResetMenu', function () {
        selectedId = null;
        $('#btnSimpanMenu').show();
        $('#btnUpdateMenu').hide();
        $('.row-data-menu').removeClass('table-active');
        $('#formMenu')[0].reset();
    });

    // =========================
    // AWAL HALAMAN
    // =========================
    $('#btnUpdateMenu').hide();

});
