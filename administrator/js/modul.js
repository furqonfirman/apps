
$(document).ready(function () {

    let selectedId = null;

    // =========================
    // KLIK BARIS TABEL
    // =========================
    $(document).on('click', '.row-data', function () {
        selectedId = $(this).data('id');
        $('#id_modul').val(selectedId);
        $('#nama_module').val($(this).data('nama'));
        $('#deskripsi').val($(this).data('deskripsi'));
        $('#aktif').prop('checked', $(this).data('aktif') == 1);

        $('#btnSimpan').hide();
        $('#btnUpdate').show();

        $('.row-data').removeClass('table-active');
        $(this).addClass('table-active');
    });

    // =========================
    // SIMPAN
    // =========================
    $(document).on('click', '#btnSimpan', function () {
        let nama = $('#nama_module').val().trim();
        if (!nama) {
            Swal.fire('Warning', 'Nama modul wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'simpan',
            nama_module: nama,
            deskripsi: $('#deskripsi').val().trim(),
            aktif: $('#aktif').is(':checked') ? 1 : 0
        };

        ajaxModul(data);
    });
    // =========================
    // UPDATE
    // =========================
    $(document).on('click', '#btnUpdate', function () {
        let id = $('#id_modul').val();
        if (!id) {
            Swal.fire('Warning', 'ID modul tidak valid', 'warning');
            return;
        }

        let nama = $('#nama_module').val().trim();
        if (!nama) {
            Swal.fire('Warning', 'Nama modul wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'update',
            id: id,
            nama_module: nama,
            deskripsi: $('#deskripsi').val().trim(),
            aktif: $('#aktif').is(':checked') ? 1 : 0
        };

        ajaxModul(data);
    });

    // =========================
    // DELETE
    // =========================
    $(document).on('click', '#btnDelete', function () {
        if (!selectedId) {
            Swal.fire('Warning', 'Pilih data terlebih dahulu', 'warning');
            return;
        }
        let id = $('#id_modul').val();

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
                ajaxModul({
                    aksi: 'delete',
                    id: id
                });
            }
        });
    });

    function ajaxModul(data) {
        $.ajax({
            url: 'aksi_modul.php',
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
    $(document).on('click', '#btnReset', function () {
        selectedId = null;
        $('#btnSimpan').show();
        $('#btnUpdate').hide();
        $('.row-data').removeClass('table-active');
        $('#formModul')[0].reset();
    });

    // Awal halaman, sembunyikan tombol Update
    $('#btnUpdate').hide();

});