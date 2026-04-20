$(document).ready(function () {

    let selectedId = null;

    // 1. KLIK BARIS TABEL (MENGISI FORM)
    $(document).on('click', '.row-data-template', function () {
        // Efek visual seleksi baris
        $('.row-data-template').removeClass('selected-row');
        $(this).addClass('selected-row');

        // Ambil data dari atribut data- HTML
        selectedId = $(this).data('id');
        var categoryId = $(this).data('category_id');
        var title = $(this).data('title');
        var isiPesan = $(this).data('message');
        var aktif = $(this).data('aktif');

        // Isi ke input form
        $('#id_template').val(selectedId);
        $('#category_id').val(categoryId);
        $('#title_msg').val(title);

        // Langsung isi ke textarea standar
        $('#message_content').val(isiPesan);

        // Set checkbox status
        $('#is_active').prop('checked', aktif == 1);

        // Atur tampilan tombol
        $('#btnSimpanTemplate').hide();
        $('#btnUpdateTemplate').show();
    });

    // 2. SIMPAN DATA
    $(document).on('click', '#btnSimpanTemplate', function () {
        let cat = $('#category_id').val();
        let title = $('#title_msg').val().trim();
        let msg = $('#message_content').val(); // Ambil langsung dari textarea

        if (!cat || !title || !msg) {
            Swal.fire('Warning', 'Semua field wajib diisi!', 'warning');
            return;
        }

        ajaxTemplate({
            aksi: 'simpan',
            category_id: cat,
            title: title,
            message: msg,
            is_active: $('#is_active').is(':checked') ? 1 : 0
        });
    });

    // 3. UPDATE DATA
    $(document).on('click', '#btnUpdateTemplate', function () {
        let msg = $('#message_content').val(); // Ambil langsung dari textarea

        ajaxTemplate({
            aksi: 'update',
            id: $('#id_template').val(),
            category_id: $('#category_id').val(),
            title: $('#title_msg').val(),
            message: msg,
            is_active: $('#is_active').is(':checked') ? 1 : 0
        });
    });

    // 4. DELETE DATA
    $(document).on('click', '#btnDeleteTemplate', function () {
        if (!selectedId) return Swal.fire('Warning', 'Pilih data dulu', 'warning');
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
                ajaxTemplate({ aksi: 'delete', id: selectedId });
            }
        });
    });

    // 5. RESET FORM
    $(document).on('click', '#btnResetTemplate', function () {
        selectedId = null;
        $('#formTemplate')[0].reset();
        $('#message_content').val(''); // Kosongkan textarea manual
        
        $('#btnSimpanTemplate').show();
        $('#btnUpdateTemplate').hide();
        $('.row-data-template').removeClass('selected-row');
    });

    // 6. FUNGSI AJAX
    function ajaxTemplate(data) {
        $.ajax({
            url: 'aksi_template_message.php',
            type: 'POST',
            dataType: 'json',
            data: data,
            success: function (res) {
                if (res.status) {
                    Swal.fire('Berhasil', res.pesan, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error', res.pesan, 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Kesalahan Server', 'error');
            }
        });
    }

    // Default state saat load awal
    $('#btnUpdateTemplate').hide();
});