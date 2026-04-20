$(document).ready(function () {

    let selectedId = null;

    // =========================
    // KLIK BARIS TABEL
    // =========================
    $(document).on('click', '.row-data-role', function () {

        selectedId = $(this).data('id');

        $('#id_role').val(selectedId);
        $('#nama_role').val($(this).data('nama'));
        $('#deskripsi').val($(this).data('deskripsi'));

        let aktif = $(this).data('aktif');
        $('#aktif').prop('checked', aktif == 1);

        $('#btnSimpanRole').hide();
        $('#btnUpdateRole').show();

        $('.row-data-role').removeClass('table-active');
        $(this).addClass('table-active');
    });

    // =========================
    // SIMPAN
    // =========================
    $(document).on('click', '#btnSimpanRole', function () {

        let nama_role = $('#nama_role').val().trim();
        if (!nama_role) {
            Swal.fire('Warning', 'Nama Role wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'simpan',
            nama_role: nama_role,
            deskripsi: $('#deskripsi').val().trim(),
            aktif: $('#aktif').is(':checked') ? 1 : 0
        };

        ajaxRole(data);
    });

    // =========================
    // UPDATE
    // =========================
    $(document).on('click', '#btnUpdateRole', function () {

        let id = $('#id_role').val();
        if (!id) {
            Swal.fire('Warning', 'ID role tidak valid', 'warning');
            return;
        }

        let nama_role = $('#nama_role').val().trim();
        if (!nama_role) {
            Swal.fire('Warning', 'Nama Role wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'update',
            id: id,
            nama_role: nama_role,
            deskripsi: $('#deskripsi').val().trim(),
            aktif: $('#aktif').is(':checked') ? 1 : 0
        };

        ajaxRole(data);
    });

    // =========================
    // DELETE
    // =========================
    $(document).on('click', '#btnDeleteRole', function () {

        if (!selectedId) {
            Swal.fire('Warning', 'Pilih data terlebih dahulu', 'warning');
            return;
        }

        let id = $('#id_role').val();

        Swal.fire({
            title: 'Are you sure?',
            text: "Data role akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                ajaxRole({
                    aksi: 'delete',
                    id: id
                });
            }
        });
    });

    // =========================
    // AJAX FUNCTION
    // =========================
    function ajaxRole(data) {
        $.ajax({
            url: 'aksi_group_akses.php',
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
                        timer: 1500
                    }).then(() => location.reload());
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
    $(document).on('click', '#btnResetRole', function () {

        selectedId = null;

        $('#btnSimpanRole').show();
        $('#btnUpdateRole').hide();

        $('.row-data-role').removeClass('table-active');
        $('#formRole')[0].reset();
        $('#aktif').prop('checked', true);
    });

    // Awal halaman
    $('#btnUpdateRole').hide();

});
