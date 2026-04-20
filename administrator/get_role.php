<?php
require('../laporan/nyambung.php');

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "
    SELECT id, nama_role, deskripsi
    FROM rssh_new_app.user_master_role
    WHERE aktif = '1'
      AND nama_role IS NOT NULL
      AND TRIM(nama_role) <> ''
";

if ($search !== '') {
    $search = mysqli_real_escape_string($koneksi, $search);
    $sql .= " AND (nama_role LIKE '%$search%' OR deskripsi LIKE '%$search%')";
}

$sql .= " ORDER BY nama_role ASC LIMIT 20";

$result = mysqli_query($koneksi, $sql);

$data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [
            "id"   => $row['id'],
            "text" => $row['nama_role'],
            "desc" => $row['deskripsi']
        ];
    }
}

header('Content-Type: application/json');
echo json_encode([
    "results" => $data
]);