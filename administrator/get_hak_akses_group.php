<?php
require('../laporan/nyambung.php');

$role_id   = intval($_POST['role_id']);
$module_id = intval($_POST['module_id']);

// 1. Ambil Daftar Semua Permission yang Tersedia di Sistem (misal: Create, Read, Update, Delete, Print)
$all_perms = [];
$q_perm = mysqli_query($koneksi, "SELECT id, kode_permission, deskripsi FROM rssh_new_app.user_master_permission ORDER BY id");
while($p = mysqli_fetch_assoc($q_perm)){
    $all_perms[] = $p;
}

// 2. Query Utama: Ambil SEMUA menu (LEFT JOIN ke permission role)
// Kita gunakan LEFT JOIN agar menu yang tidak punya akses tetap terambil datanya
$query = "
SELECT 
    ums.id,
    ums.parent_id,
    ums.nama_sub_module,
    ums.level,
    ums.urutan,
    -- Gabungkan permission yang dimiliki role ini, kosong jika tidak ada
    IFNULL(GROUP_CONCAT(ump.kode_permission ORDER BY ump.kode_permission SEPARATOR ','), '') AS my_permissions
FROM rssh_new_app.user_module_sub ums
LEFT JOIN rssh_new_app.user_role_permission urp 
    ON ums.id = urp.sub_module_id 
    AND urp.master_role_id = $role_id
LEFT JOIN rssh_new_app.user_master_permission ump 
    ON urp.permission_id = ump.id
WHERE ums.master_module_id = $module_id
AND ums.aktif = 1
GROUP BY ums.id, ums.parent_id, ums.nama_sub_module, ums.level, ums.urutan
ORDER BY ums.urutan ASC;

";

$result = mysqli_query($koneksi, $query);

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Ubah string permission menjadi array
    $row['my_permissions'] = $row['my_permissions'] ? explode(',', $row['my_permissions']) : [];
    $items[] = $row;
}

// 3. Fungsi Rekursif untuk Membangun Tree
function buildTree(array $elements, $parentId = 0) {
    $branch = array();
    foreach ($elements as $element) {
        // Jika parent_id elemen ini sama dengan parentId yang dicari
        // Catatan: Pastikan di DB root menu parent_id nya 0 atau NULL. Sesuaikan logika ini.
        if ($element['parent_id'] == $parentId) {
            $children = buildTree($elements, $element['id']);
            if ($children) {
                $element['children'] = $children;
            }
            $branch[] = $element;
        }
    }
    return $branch;
}

// Asumsi: Level 0 atau Root memiliki parent_id = 0
$tree = buildTree($items, 0);

header('Content-Type: application/json');
echo json_encode([
    'status' => 'ok',
    'all_permissions' => $all_perms, // Kirim daftar master permission untuk header/looping checkbox
    'data' => $tree
]);
?>