$(document).ready(function () {

    let selectedId = null;

    // ==========================================
    // KLIK BARIS TABEL (Pilih Data)
    // ==========================================
    $(document).on('click', '.row-data-category', function () {
        selectedId = $(this).data('id');
        
        // Isi form dengan data dari row yang diklik
        $('#id_category').val(selectedId);
        $('#category_name').val($(this).data('nama'));
        $('#description').val($(this).data('deskripsi'));

        // UI Feedback
        $('#btnSimpanCategory').hide();
        $('#btnUpdateCategory').show();
        
        // Highlight baris
        $('.row-data-category').removeClass('selected-row');
        $(this).addClass('selected-row');
    });

    // ==========================================
    // PROSES SIMPAN
    // ==========================================
    $(document).on('click', '#btnSimpanCategory', function () {
        let nama = $('#category_name').val().trim();
        
        if (!nama) {
            Swal.fire('Warning', 'Nama kategori wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'simpan',
            category_name: nama,
            description: $('#description').val().trim()
        };

        ajaxCategory(data);
    });

    // ==========================================
    // PROSES UPDATE
    // ==========================================
    $(document).on('click', '#btnUpdateCategory', function () {
        let id = $('#id_category').val();
        let nama = $('#category_name').val().trim();

        if (!id) {
            Swal.fire('Warning', 'ID tidak valid, pilih data kembali', 'warning');
            return;
        }
        if (!nama) {
            Swal.fire('Warning', 'Nama kategori wajib diisi', 'warning');
            return;
        }

        let data = {
            aksi: 'update',
            id: id,
            category_name: nama,
            description: $('#description').val().trim()
        };

        ajaxCategory(data);
    });

    // ==========================================
    // PROSES DELETE
    // ==========================================
    $(document).on('click', '#btnDeleteCategory', function () {
        if (!selectedId) {
            Swal.fire('Warning', 'Pilih data terlebih dahulu', 'warning');
            return;
        }

        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ingin menghapus data!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                ajaxCategory({
                    aksi: 'delete',
                    id: selectedId
                });
            }
        });
    });

    // ==========================================
    // FUNGSI AJAX
    // ==========================================
    function ajaxCategory(data) {
        $.ajax({
            url: 'aksi_category_message.php',
            type: 'POST',
            dataType: 'json',
            data: data,
            success: function (res) {
                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: res.pesan,
                        showConfirmButton: false,
                        timer: 1000
                    }).then(() => location.reload());
                } else {
                    // Perbaikan pemanggilan: Swal.fire(Judul, Pesan, Icon)
                    Swal.fire('Error', res.pesan, 'error');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                Swal.fire('Error', 'Terjadi kesalahan server', 'error');
            }
        });
    }

    // ==========================================
    // RESET FORM
    // ==========================================
    $(document).on('click', '#btnResetCategory', function () {
        selectedId = null;
        $('#btnSimpanCategory').show();
        $('#btnUpdateCategory').hide();
        $('.row-data-category').removeClass('selected-row');
        $('#formCategory')[0].reset();
        $('#id_category').val('');
    });

    $('#btnUpdateCategory').hide();
});