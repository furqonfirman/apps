    $(document).ready(function() {

    let selectedId = null;

    // =========================
    // KLIK BARIS TABEL
    // =========================
    $(document).on('click', '.row-data-permission', function() {
        selectedId = $(this).data('id');
        $('#id_permission').val(selectedId);
        $('#kode_permission').val($(this).data('kode_permission'));
        $('#deskripsi').val($(this).data('deskripsi'));

        $('#btnSimpanPerm').hide();
        $('#btnUpdatePerm').show();

        $('.row-data-permission').removeClass('table-active');
        $(this).addClass('table-active');
    });

    // =========================
    // SIMPAN
    // =========================
    $(document).on('click', '#btnSimpanPerm', function() {
        let kode_permission = $('#kode_permission').val().trim();
        if (!kode_permission) {
            Swal.fire('Warning', 'Kode Permission wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'simpan',
            kode_permission: kode_permission,
            deskripsi: $('#deskripsi').val().trim()
        };

        ajaxModulPerm(data);
    });

    // =========================
    // UPDATE
    // =========================
    $(document).on('click', '#btnUpdatePerm', function() {
        let id = $('#id_permission').val();
        if (!id) {
            Swal.fire('Warning', 'ID permission tidak valid', 'warning');
            return;
        }

        let kode_permission = $('#kode_permission').val().trim();
        if (!kode_permission) {
            Swal.fire('Warning', 'Kode Permission wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'update',
            id: id,
            kode_permission: kode_permission,
            deskripsi: $('#deskripsi').val().trim()
        };

        ajaxModulPerm(data);
    });

    // =========================
    // DELETE
    // =========================
    $(document).on('click', '#btnDeletePerm', function() {
        if (!selectedId) {
            Swal.fire('Warning', 'Pilih data terlebih dahulu', 'warning');
            return;
        }
        let id = $('#id_permission').val();

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                ajaxModulPerm({
                    aksi: 'delete',
                    id: id
                });
            }
        });
    });

    function ajaxModulPerm(data) {
        $.ajax({
            url: 'aksi_permission.php',
            type: 'POST',
            dataType: 'json',
            data: data,
            success: function(res) {
                if (res.status) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: res.pesan,
                        showConfirmButton: false,
                        timer: 1000
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Error', res.pesan, 'error');
                }
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                Swal.fire('Error', 'Terjadi kesalahan server, cek console', 'error');
            }
        });
    }

    // =========================
    // RESET FORM
    // =========================
    $(document).on('click', '#btnResetPerm', function() {
        selectedId = null;
        $('#btnSimpanPerm').show();
        $('#btnUpdatePerm').hide();
        $('.row-data-permission').removeClass('table-active');
        $('#formPermission')[0].reset();
    });

    // Awal halaman, sembunyikan tombol Update
    $('#btnUpdatePerm').hide();

});
