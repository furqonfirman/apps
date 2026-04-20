$(document).ready(function () {
    if (typeof $.fn.emojionearea === "undefined") {
        console.error("EmojioneArea TIDAK TERLOAD. Cek urutan script!");
        return;
    }
    var elEmoji = $("#message_content").emojionearea({
        pickerPosition: "bottom",
        saveEmojisAs: "unicode"
    });

    console.log("EmojioneArea BERHASIL DIMUAT");


    // 2. Tombol Trigger Emoji Manual
    $(document).on('click', '#btnShowEmoji', function (e) {
        e.preventDefault();
        if (elEmoji && elEmoji[0].emojionearea) {
            elEmoji[0].emojionearea.showPicker();
        }
    });

    let selectedId = null;

    // 3. KLIK TABEL (Load Data)
    $(document).on('click', '.row-data-template', function () {
        selectedId = $(this).data('id');
        $('#id_template').val(selectedId);
        $('#category_id').val($(this).data('category_id'));
        $('#title_msg').val($(this).data('title'));

        var isiPesan = $(this).data('message');

        // Update isi editor emoji
        if (elEmoji && elEmoji[0].emojionearea) {
            elEmoji[0].emojionearea.setText(isiPesan);
        } else {
            $('#message_content').val(isiPesan);
        }

        $('#is_active').prop('checked', $(this).data('aktif') == 1);
        $('#btnSimpanTemplate').hide();
        $('#btnUpdateTemplate').show();
        $('.row-data-template').removeClass('table-active');
        $(this).addClass('table-active');
    });

    // 4. SIMPAN DATA
    $(document).on('click', '#btnSimpanTemplate', function () {
        let cat = $('#category_id').val();
        let title = $('#title_msg').val().trim();
        // Ambil teks dari editor emoji
        let msg = (elEmoji && elEmoji[0].emojionearea) ? elEmoji[0].emojionearea.getText() : $('#message_content').val();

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

    // 5. UPDATE DATA
    $(document).on('click', '#btnUpdateTemplate', function () {
        let msg = (elEmoji && elEmoji[0].emojionearea) ? elEmoji[0].emojionearea.getText() : $('#message_content').val();

        ajaxTemplate({
            aksi: 'update',
            id: $('#id_template').val(),
            category_id: $('#category_id').val(),
            title: $('#title_msg').val(),
            message: msg,
            is_active: $('#is_active').is(':checked') ? 1 : 0
        });
    });

    // 6. DELETE DATA
    $(document).on('click', '#btnDeleteTemplate', function () {
        if (!selectedId) return Swal.fire('Warning', 'Pilih data dulu', 'warning');
        Swal.fire({
            title: 'Hapus?',
            text: "Data permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                ajaxTemplate({ aksi: 'delete', id: selectedId });
            }
        });
    });

    // 7. RESET FORM
    $(document).on('click', '#btnResetTemplate', function () {
        selectedId = null;
        $('#formTemplate')[0].reset();
        if (elEmoji && elEmoji[0].emojionearea) {
            elEmoji[0].emojionearea.setText('');
        }
        $('#btnSimpanTemplate').show();
        $('#btnUpdateTemplate').hide();
        $('.row-data-template').removeClass('table-active');
    });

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

    $('#btnUpdateTemplate').hide();
});