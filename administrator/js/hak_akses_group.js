$(document).on('click', '#filterGrub', function (e) {
    e.preventDefault();
    const role_id = $('#role_id').val();
    const module_id = $('#module_id').val();
    const module_text = $('#module_id option:selected').text().trim();

    if (!role_id || !module_id) {
        Swal.fire('Warning', 'Silahkan pilih modul dan role nya...!!!', 'warning');
        return;
    }

    $('#resultData').html('<div class="text-center p-3"><i class="fa fa-spinner fa-spin"></i> Loading data...</div>');

    $.ajax({
        url: 'get_hak_akses_group.php',
        type: 'POST',
        dataType: 'json',
        data: { role_id, module_id },
        success: function (res) {
            console.log('DEBUG DATA:', JSON.stringify(res, null, 4));

            if (res.status !== 'ok') {
                $('#resultData').html('<div class="alert alert-danger">Gagal mengambil data: ' + (res.message) + '</div>');
                return;
            }

            // Validasi apakah data ada
            if (!res.data || res.data.length === 0) {
                $('#resultData').html('<div class="alert alert-info">Tidak ada menu yang ditemukan untuk modul ini.</div>');
                return;
            }

            // Render Root Container
            try {
                let treeHtml = renderRecursive(res.data, res.all_permissions || []);

                let html = `<div class="tree-root">
                                <ul class="tree-list">
                                    <li class="tree-node root-node open">
                                        <div class="node-content">
                                            <span class="toggle-icon"><i class="fa fa-minus-square"></i></span>
                                            <label class="node-label">
                                                <b>${module_text}</b>
                                            </label>
                                        </div>
                                        ${treeHtml}
                                    </li>
                                </ul>
                            </div>`;

                $('#resultData').html(html);
            } catch (err) {
                // console.error('Rendering Error:', err);
                $('#resultData').html('<div class="alert alert-danger">Terjadi kesalahan saat menampilkan menu. Cek Console.</div>');
            }
        },
        error: function (xhr, status, error) {
            // console.error('AJAX Error:', xhr.responseText);
            $('#resultData').html('<div class="alert alert-danger">Server Error: ' + error + '</div>');
        }
    });
});

/* ==========================================
   Fungsi Rekursif (Dengan Pengecekan Null)
   ========================================== */
function renderRecursive(nodes, allPerms) {
    if (!Array.isArray(nodes) || nodes.length === 0) return '';

    let html = '<ul class="tree-group">';

    nodes.forEach(node => {
        if (!node) return;

        const children = node.children || [];
        const hasChildren = children.length > 0;
        const myPerms = Array.isArray(node.my_permissions) ? node.my_permissions : [];

        const checkDeepAccess = (n) => {
            if (Array.isArray(n.my_permissions) && n.my_permissions.length > 0) return true;
            if (n.children && n.children.length > 0) {
                return n.children.some(child => checkDeepAccess(child));
            }
            return false;
        };

        const hasAccess = checkDeepAccess(node);
        const isLevelZero = node.level === "0";
        let toggleIcon = '<i class="fa fa-plus-square"></i>';
        let displayUl = 'display:none;';
        let toggleClass = 'has-child closed';

        if (isLevelZero && hasChildren) {
            toggleIcon = '<i class="fa fa-minus-square"></i>';
            displayUl = 'display:block;';
            toggleClass = 'has-child open';
        }

        let checkboxHtml = '';
        if (node.level !== "0") {
            checkboxHtml = `
            <div class="chk-all-container" style="display: flex; align-items: center; margin-right: 10px;">
                <input type="checkbox" class="chk-menu" id="chk_${node.id}" value="${node.id}" ${hasAccess ? 'checked' : ''}>
                <label for="chk_${node.id}" style="font-size: 11px; margin-left: 4px; cursor: pointer; font-weight: bold; color: #d9534f; margin-bottom:0;"></label>
            </div>`;
        }

        // PERUBAHAN DI SINI: Tambahkan data-id="${node.id}"
        html += `
        <li class="tree-node ${toggleClass}" data-level="${node.level}" data-id="${node.id}">
            <div class="node-content" style="display: flex; align-items: center;">
                <span class="toggle-icon">${toggleIcon}</span>
                ${checkboxHtml} 
                <span class="menu-title" style="${isLevelZero ? 'font-weight:bold; font-size: 14px;' : 'font-size: 13px;'} cursor: default;">
                    ${node.nama_sub_module}
                </span>
            </div>
            ${(!hasChildren && node.level !== "0") ? `
            <div class="node-perms" style="margin-left: 45px; padding: 5px; border-left: 2px solid #ddd; display:none;">
                ${renderPermissionCheckboxes(myPerms, allPerms, node.id)}
            </div>` : ''}
            <div class="tree-child-container" style="${displayUl}">
                ${hasChildren ? renderRecursive(children, allPerms) : ''}
            </div>
        </li>`;
    });

    html += '</ul>';
    return html;
}
function renderPermissionCheckboxes(myPerms, allPerms, nodeId) {
    if (!allPerms || allPerms.length === 0) return '<small>No Permissions Configured</small>';

    let html = '<div class="d-flex flex-wrap">';

    allPerms.forEach(p => {
        if (!p) return; // Skip jika permission master null

        const isChecked = myPerms.includes(p.kode_permission) ? 'checked' : '';

        html += `
        <div class="mr-3 mb-1">
            <label style="font-weight:normal; font-size:12px; cursor:pointer;">
                <input type="checkbox" class="chk-perm" 
                       name="perm[${nodeId}][${p.id}]" 
                       value="${p.id}" ${isChecked}> 
                ${p.kode_permission}
            </label>
        </div>`;
    });

    html += '</div>';
    return html;
}

// 1. Expand/Collapse & Toggle Icon (+/-)
$(document).on('click', '.toggle-icon', function (e) {
    e.preventDefault();
    const $li = $(this).closest('li');
    const $childContainer = $li.find('> .tree-child-container');
    const $permDiv = $li.children('.node-perms');
    const $icon = $(this).find('i');

    // LOGIKA SUB-MENU (Jika ada anak)
    if ($childContainer.length > 0) {
        if ($childContainer.is(':visible')) {
            $childContainer.slideUp(200);
            $li.removeClass('open').addClass('closed');
            $icon.removeClass('fa-minus-square').addClass('fa-plus-square');
        } else {
            $childContainer.slideDown(200);
            $li.removeClass('closed').addClass('open');
            $icon.removeClass('fa-plus-square').addClass('fa-minus-square');
        }
    }

    // LOGIKA PERMISSION (Buka/Tutup hanya dari klik ikon ini)
    if ($permDiv.length > 0) {
        if ($permDiv.is(':visible')) {
            $permDiv.slideUp(200);
            if ($childContainer.length === 0) {
                $icon.removeClass('fa-minus-square').addClass('fa-plus-square');
            }
        } else {
            $permDiv.slideDown(200);
            if ($childContainer.length === 0) {
                $icon.removeClass('fa-plus-square').addClass('fa-minus-square');
            }
        }
    }
});


// 1. Trigger saat Checkbox MENU (induk) berubah
$(document).on('change', '.chk-menu', function () {
    const isChecked = $(this).is(':checked');
    const $parentLi = $(this).closest('.tree-node');

    // Centang/Uncentang semua anak permission-nya
    $parentLi.find('.node-perms .chk-perm').prop('checked', isChecked);

    // Jalankan Auto Save
    executeAutoSave($(this));
});

// 2. Trigger saat Checkbox PERMISSION (CRUD) berubah
$(document).on('change', '.chk-perm', function () {
    const $parentLi = $(this).closest('.tree-node');
    const $menuCheckbox = $parentLi.find('.chk-menu').first();

    // Update status checkbox menu induk berdasarkan ada/tidaknya permission yang aktif
    const anyChecked = $parentLi.find('.node-perms .chk-perm:checked').length > 0;
    $menuCheckbox.prop('checked', anyChecked);

    // Jalankan Auto Save
    executeAutoSave($(this));
});

function executeAutoSave($element) {
    const role_id = $('#role_id').val();
    const module_id = $('#module_id').val();
    const $parentLi = $element.closest('.tree-node');

    // Ambil ID dari data-id milik li terdekat
    const sub_module_id = $parentLi.attr('data-id');
    const nama_menu = $parentLi.find('.menu-title').first().text().trim();

    if (!role_id || !sub_module_id) {
        console.warn("⚠️ Data tidak lengkap.");
        return;
    }

    // Ambil semua Parent ID (Level 1, Level 0) melalui atribut data-id li pembungkusnya
    let parentIds = [];
    $element.parents('.tree-node').each(function () {
        let pId = $(this).attr('data-id');
        if (pId && pId !== sub_module_id) {
            parentIds.push(pId);
        }
    });

    let permissions = [];
    $parentLi.find('.node-perms .chk-perm:checked').each(function () {
        permissions.push({
            sub_module_id: sub_module_id,
            permission_id: $(this).val()
        });
    });

    $.ajax({
        url: 'aksi_save_hak_akses.php',
        type: 'POST',
        dataType: 'json',
        data: {
            aksi: 'simpan',
            role_id: role_id,
            module_id: module_id,
            sub_module_id: sub_module_id,
            parent_ids: JSON.stringify(parentIds),
            permissions: JSON.stringify(permissions)
        },
        success: function (res) {
            if (res.status === true) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.pesan,
                    timer: 1000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
            } else {
                Swal.fire('Error', res.pesan, 'error');
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire('Error', 'Server Error', 'error');
        }
    });
}
// function executeAutoSave($element) {
//     const role_id = $('#role_id').val();
//     const module_id = $('#module_id').val();
//     const $parentLi = $element.closest('.tree-node');

//     // Ambil sub_module_id dan nama menu untuk keperluan debug
//     const sub_module_id = $parentLi.find('.chk-menu').first().val();
//     const nama_menu = $parentLi.find('.menu-title').first().text().trim();

//     if (!role_id || !sub_module_id) {
//         console.warn("⚠️ Data tidak lengkap: role_id atau sub_module_id kosong.");
//         return;
//     }

//     /* ============================================================
//        LOGIKA TAMBAHAN: MENGAMBIL SILSILAH INDUK (LEVEL 0, LEVEL 1)
//        ============================================================ */
//     let parentIds = [];
//     // Cari semua .tree-node di atas elemen yang diklik (parents)
//     $element.parents('.tree-node').each(function () {
//         // Ambil ID dari chk-menu di level induknya
//         let pId = $(this).find('.chk-menu').first().val();
        
//         // Pastikan pId ada dan bukan merupakan ID menu yang sedang diklik saat ini
//         if (pId && pId !== sub_module_id) {
//             parentIds.push(pId);
//         }
//     });

//     // Ambil semua permission yang aktif khusus untuk sub_module ini
//     let permissions = [];
//     $parentLi.find('.node-perms .chk-perm:checked').each(function () {
//         permissions.push({
//             sub_module_id: sub_module_id,
//             permission_id: $(this).val(),
//             kode_perm: $(this).closest('label').text().trim() // hanya untuk debug log
//         });
//     });

//     /* ==========================================
//         DEBUG (Sesuai Aslinya)
//        ========================================== */
//     // console.group(`🚀 Memulai Auto-Save: ${nama_menu}`);
//     // console.log(`🆔 Role ID    : ${role_id}`);
//     // console.log(`📦 Module ID  : ${module_id}`);
//     // console.log(`📂 Sub Mod ID : ${sub_module_id}`);
//     // console.log(`🌳 Parent IDs : ${JSON.stringify(parentIds)}`); // Log tambahan untuk trace parent
//     // console.log(`✅ Status     : ${$parentLi.find('.chk-menu').is(':checked') ? 'Dicentang' : 'Dihapus'}`);
//     // console.log(`📑 Permissions yang dipilih:`);

//     // if (permissions.length > 0) {
//     //     console.table(permissions);
//     // } else {
//     //     console.log("%c (Tidak ada permission yang dipilih - Akses akan dicabut)", "color: orange; font-style: italic;");
//     // }
//     // console.groupEnd();

//     // Kirim AJAX ke server
//     $.ajax({
//         url: 'aksi_save_hak_akses.php',
//         type: 'POST',
//         dataType: 'json',
//         data: {
//             aksi: 'simpan',
//             role_id: role_id,
//             module_id: module_id,
//             sub_module_id: sub_module_id,
//             parent_ids: JSON.stringify(parentIds), // MENGIRIM DATA INDUK KE PHP
//             permissions: JSON.stringify(permissions)
//         },
//         success: function (res) {
//             if (res.status !== true) {
//                 // console.error(`❌ Gagal Simpan [ID:${sub_module_id}]:`, res.pesan);
//                 Swal.fire({
//                     icon: 'error',
//                     title: 'Gagal Simpan',
//                     text: res.pesan + (res.error ? ' : ' + res.error : ''),
//                     confirmButtonColor: '#8B0000'
//                 });
//             } else {
//                 Swal.fire({
//                     icon: 'success',
//                     title: 'success!',
//                     text: res.pesan,
//                     showConfirmButton: false,
//                     timer: 1500,
//                     timerProgressBar: true
//                 }).then(() => {
//                     // location.reload(); 
//                 });
//                 // console.log(`%c ✔ Berhasil Tersimpan: ${nama_menu} (ID:${sub_module_id})`, "color: green; font-weight: bold;");
//             }
//         },
//         error: function (xhr) {
//             console.error(`🔥 Server Error [ID:${sub_module_id}]:`, xhr.responseText);
//             Swal.fire({
//                 icon: 'error',
//                 title: 'Server Error',
//                 text: 'Silakan coba lagi nanti.',
//                 confirmButtonColor: '#8B0000'
//             });
//         }
//     });
// }