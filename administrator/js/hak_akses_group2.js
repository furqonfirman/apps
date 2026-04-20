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
                $('#resultData').html('<div class="alert alert-danger">Gagal mengambil data: ' + (res.message || 'Unknown error') + '</div>');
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
                console.error('Rendering Error:', err);
                $('#resultData').html('<div class="alert alert-danger">Terjadi kesalahan saat menampilkan menu. Cek Console.</div>');
            }
        },
        error: function (xhr, status, error) {
            console.error('AJAX Error:', xhr.responseText);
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

        // Pengaturan Ikon Awal
        let toggleIcon = '<i class="fa fa-plus-square"></i>';

        // Jika level 0 dan punya anak, kita buka secara default (sesuai foto Anda sebelumnya)
        let displayUl = 'display:none;';
        let toggleClass = 'has-child closed';

        if (isLevelZero && hasChildren) {
            toggleIcon = '<i class="fa fa-minus-square"></i>';
            displayUl = 'display:block;';
            toggleClass = 'has-child open';
        }

        // --- PERUBAHAN DI SINI: Pisah Checkbox dan Judul ---
        let checkboxHtml = '';
        if (node.level !== "0") {
            checkboxHtml = `
        <div class="chk-all-container" style="display: flex; align-items: center; margin-right: 10px;">
            <input type="checkbox" class="chk-menu" id="chk_${node.id}" value="${node.id}" ${hasAccess ? 'checked' : ''}>
            <label for="chk_${node.id}" style="font-size: 11px; margin-left: 4px; cursor: pointer; font-weight: bold; color: #d9534f; margin-bottom:0;"></label>
        </div>`;
        }

        html += `
        <li class="tree-node ${toggleClass}" data-level="${node.level}">
            <div class="node-content" style="display: flex; align-items: center;">
                <span class="toggle-icon">${toggleIcon}</span>
                
                ${checkboxHtml} 

                <span class="menu-title" style="${isLevelZero ? 'font-weight:bold; font-size: 14px;' : 'font-size: 13px;'} cursor: default;">
                    ${node.nama_sub_module || 'Tanpa Nama'}
                </span>
            </div>

            ${node.level !== "0" ? `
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

/* ==========================================
   Event Handlers
   ========================================== */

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
            // Jika menu akhir (tidak punya sub-menu), ikon ikut berubah ke +
            if ($childContainer.length === 0) {
                $icon.removeClass('fa-minus-square').addClass('fa-plus-square');
            }
        } else {
            $permDiv.slideDown(200);
            // Jika menu akhir, ikon berubah ke -
            if ($childContainer.length === 0) {
                $icon.removeClass('fa-plus-square').addClass('fa-minus-square');
            }
        }
    }
});

// 2. Klik Label -> Hanya buka/tutup (Toggle) tanpa mengubah centang
// $(document).on('click', '.node-label', function(e) {
//     // Pastikan yang diklik bukan checkbox-nya langsung
//     if(e.target.type !== 'checkbox') {
//         const $permDiv = $(this).closest('.tree-node').children('.node-perms');
//         $permDiv.slideToggle();
//     }
// });

// 3. Checkbox Menu -> HANYA buka panel, TIDAK otomatis centang semua permission
// 3. Checkbox Menu -> Hanya centang, TIDAK buka panel
// 3. Checkbox Menu (All) -> Otomatis centang/hilang semua permission
$(document).on('change', '.chk-menu', function () {
    // Ambil status centang dari checkbox menu yang baru saja diklik
    const isChecked = $(this).is(':checked');

    // Cari elemen <li> induk terdekat
    const $parentLi = $(this).closest('.tree-node');

    // Cari semua checkbox permission (.chk-perm) yang ada di dalam panel permission menu ini
    const $targetPermissions = $parentLi.find('.node-perms .chk-perm');

    // Setel status centang semua permission tersebut sesuai dengan status checkbox menu
    $targetPermissions.prop('checked', isChecked);

    // Opsional: Jika ingin otomatis membuka panel saat dicentang (tapi Anda meminta hanya lewat tombol +)
    // if(isChecked) { $parentLi.children('.node-perms').slideDown(); }
});

// 4. Checkbox Permission -> Update Checkbox Menu
$(document).on('change', '.chk-perm', function () {
    const parentLi = $(this).closest('.tree-node');
    const menuCheckbox = parentLi.find('.chk-menu').first();
    const anyChecked = parentLi.find('.node-perms .chk-perm:checked').length > 0;
    menuCheckbox.prop('checked', anyChecked);
});