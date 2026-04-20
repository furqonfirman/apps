<?php
function getUserMenus($koneksi, int $pegawaiId): array {
    $query = "SELECT DISTINCT
        um.id AS module_id,
        um.nama_module,
        um.urutan AS module_urutan,
        ums.id AS sub_module_id,
        ums.nama_sub_module,
        ums.url,
        ums.urutan AS sub_urutan
    FROM user_role ur
    JOIN user_role_permission urp ON ur.id = urp.role_id
    JOIN user_permission up ON urp.permission_id = up.id
    JOIN user_module_sub ums ON urp.sub_module_id = ums.id
    JOIN user_module um ON ums.module_id = um.id
    WHERE ur.pegawai_id = $pegawaiId
      AND up.kode_permission = 'read'
      AND ur.aktif = 1
      AND um.aktif = 1
      AND ums.aktif = 1
    ORDER BY um.urutan, ums.urutan";

    // Tampilkan query untuk debug
    echo "<pre>Query yang dijalankan:\n$query\n</pre>";

    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($koneksi));
    }

    $menus = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $menus[$row['nama_module']][] = $row;
    }

    return $menus;
}
?>
